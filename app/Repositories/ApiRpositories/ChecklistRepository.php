<?php

namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\ChecklistRepositoryInterface;
use App\Models\Daily;
use App\Models\DetailDaily;
use App\Models\Form;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChecklistRepository implements ChecklistRepositoryInterface
{
    public function getFormsWithUncheckedUnits()
    {
        $today = Carbon::today();

        $forms = Form::with(['user', 'location'])
            ->get()
            ->map(function ($form) use ($today) {

                $units = DB::table('units')
                    ->join('type_units', 'units.type_id', '=', 'type_units.id')
                    ->where('type_units.id', '=', $form->type_unit_id ?? $form->id)
                    ->pluck('units.id');

                $dailiesToday = DB::table('dailies')
                    ->where('form_id', $form->id)
                    ->whereDate('date', $today)
                    ->pluck('id');

                $checkedUnits = DB::table('detail_dailies')
                    ->whereIn('dailies_id', $dailiesToday)
                    ->whereIn('unit_id', $units)
                    ->pluck('unit_id')
                    ->unique();

                $uncheckedUnits = $units->diff($checkedUnits)->values();

                return [
                    'id' => $form->id,
                    'title' => $form->title,
                    'catatan' => $form->catatan,
                    'unit_belum_checklist' => $uncheckedUnits->count(),
                ];
            });

        return $forms;
    }

    public function getFormDetail($formId, $unitId, $shiftId)
    {
        $form = Form::findOrFail($formId);
        $today = Carbon::today();

        $sections = DB::table('form_section')
            ->where('form_id', $formId)
            ->select('id', 'name')
            ->get();

        $sectionIds = $sections->pluck('id');

        $items = DB::table('form_items')
            ->whereIn('form_section_id', $sectionIds)
            ->select('id', 'form_section_id', 'name')
            ->get();

        $itemIds = $items->pluck('id');

        $dailies = DB::table('dailies')
            ->where('form_id', $formId)
            ->where('unit_id', $unitId)
            ->where('shift_id', $shiftId)
            ->whereDate('date', $today)
            ->pluck('id');

        $answers = DB::table('detail_dailies')
            ->whereIn('dailies_id', $dailies)
            ->select('dailies_id', 'form_item_id', 'status_id', 'note')
            ->get()
            ->groupBy('form_item_id');

        $statuses = DB::table('form_item_statuses')
            ->join('status', 'status.id', '=', 'form_item_statuses.status_id')
            ->whereIn('form_item_id', $itemIds)
            ->select('form_item_statuses.form_item_id', 'status.id as status_id', 'status.name as status_name')
            ->get()
            ->groupBy('form_item_id');

        $sectionsData = $sections->map(function ($section) use ($items, $answers, $statuses) {
            $sectionItems = $items->where('form_section_id', $section->id)->map(function ($item) use ($answers, $statuses) {
                $answer = $answers->get($item->id)?->first();
                $availableStatuses = $statuses->get($item->id)?->map(function ($status) {
                    return [
                        'id' => $status->status_id,
                        'name' => $status->status_name,
                    ];
                }) ?? collect();

                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'answered' => $answer ? true : false,
                    'status_id' => $answer->status_id ?? null,
                    'note' => $answer->note ?? null,
                    'available_statuses' => $availableStatuses->values(),
                ];
            });

            return [
                'id' => $section->id,
                'name' => $section->name,
                'questions' => $sectionItems->values(),
            ];
        });

        return $sectionsData;
    }

    public function getShift()
    {
        $shifts = DB::table('shifts')
        ->select('id', 'name')
        ->get();

        return $shifts;
    }

    public function getHistory(){
       $data = DB::table('dailies')
            ->join('units', 'dailies.unit_id', '=', 'units.id')
            ->join('unit_types', 'units.unittype_id', '=', 'unit_types.id')
            ->join('forms', 'dailies.form_id', '=', 'forms.id')
            ->join('users', 'dailies.user_id', '=', 'users.id')
            ->join('locations', 'dailies.location_id', '=', 'locations.id')
            ->join('shifts', 'dailies.shift_id', '=', 'shifts.id')
            ->select([
                'dailies.id',
                'dailies.code_report',
                'units.unit_code',
                'unit_types.name as unit_type_name',
                'forms.title as form_title',
                'users.name as user_name',
                'locations.name as location_name',

                DB::raw("CONCAT('Shift - ', shifts.name) as shift_name"),

                // Total item rusak
                DB::raw('(
                    SELECT COUNT(*)
                    FROM details 
                    JOIN statuses ON statuses.id = details.status_id
                    WHERE details.dailies_id = dailies.id
                    AND statuses.name LIKE "%rusak%"
                ) as rusak_count'),

                // Status checklist
                DB::raw('(
                    CASE
                        WHEN (
                            SELECT COUNT(*)
                            FROM details 
                            JOIN statuses ON statuses.id = details.status_id
                            WHERE details.dailies_id = dailies.id
                            AND statuses.name LIKE "%rusak%"
                        ) > 0
                        THEN "Item Rusak"
                        ELSE "Tidak Ada Yang Rusak"
                    END
                ) as status_checklist'),
            ])
            ->orderBy('dailies.id', 'desc')
            ->get();

        return $data;
    }

    public function getUnit($id)
    {
        $unitypeId = Form::select('type_unit_id')->where('id', $id);

        $unit = Unit::where('type_id', $unitypeId)->get();

        return $unit;
    }

    public function createDailyWithDetails($data)
    {
        return DB::transaction(function () use ($data) {
            $daily = Daily::create([
                'form_id'       => $data['form_id'],
                'user_id'       => $data['user_id'],
                'shift_id'      => $data['shift_id'],
                'location_id'   => $data['location_id'],
                'unit_id'       => $data['unit_id'],
                'code_report'   => $data['code_report'],
                'date'          => $data['date'],
                'status_daily'  => $data['status_daily'] ?? 'pending',
            ]);

            // 2️⃣ Simpan data detail_dailies (loop)
            foreach ($data['details'] as $detail) {
                DetailDaily::create([
                    'dailies_id'    => $daily->id,
                    'unit_id'       => $detail['unit_id'],
                    'form_item_id'  => $detail['form_item_id'],
                    'status_id'     => $detail['status_id'], // foreign ke tabel status
                    'note'          => $detail['note'] ?? null,
                ]);
            }

            // Return hasil akhir
            return $daily->load(['detail']);
        });
    }

}