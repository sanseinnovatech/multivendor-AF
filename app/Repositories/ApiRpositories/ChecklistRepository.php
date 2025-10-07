<?php

namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\ChecklistRepositoryInterface;
use App\Models\Daily;
use App\Models\DetailDaily;
use App\Models\Form;
use App\Models\Location;
use App\Models\Shift;
use App\Models\Status;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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

    public function getHistory()
    {
        // $data = Daily::
        // with(["unit","unit.unittype","forms","user","location","shift"])
        //     // ->join('units', 'dailies.unit_id', '=', 'units.id')
        //     // ->join('type_units', 'units.type_id', '=', 'type_units.id')
        //     // ->join('forms', 'dailies.form_id', '=', 'forms.id')
        //     // ->join('users', 'dailies.user_id', '=', 'users.id')
        //     // ->join('locations', 'dailies.location_id', '=', 'locations.id')
        //     // ->join('shifts', 'dailies.shift_id', '=', 'shifts.id')
        //     ->select([
        //         'dailies.id',
        //         'dailies.code_report',
        //         'units.unit_code',
        //         'type_units.name as unit_type_name',
        //         'forms.title as form_title',
        //         'users.name as user_name',
        //         'locations.name as location_name',

        //         DB::raw("CONCAT('Shift - ', shifts.name) as shift_name"),

        //         // Total item rusak
        //         DB::raw('(
        //             SELECT COUNT(*)
        //             FROM detail_dailies
        //             JOIN status ON status.id = detail_dailies.status_id
        //             WHERE detail_dailies.dailies_id = dailies.id
        //             AND status.name LIKE "%rusak%"
        //         ) as rusak_count'),

        //         // Status checklist
        //         DB::raw('(
        //             CASE
        //                 WHEN (
        //                     SELECT COUNT(*)
        //                     FROM detail_dailies
        //                     JOIN status ON status.id = detail_dailies.status_id
        //                     WHERE detail_dailies.dailies_id = dailies.id
        //                     AND status.name LIKE "%rusak%"
        //                 ) > 0
        //                 THEN "Ada Yang Rusak"
        //                 ELSE "Completed"
        //             END
        //         ) as status_checklist'),
        //     ])
        //     ->orderBy('dailies.id', 'desc')
        //     ->get();

        $data = Daily::with(['unit.unittype', 'forms', 'user', 'location', 'shift'])
            ->select([
                'dailies.id',
                'dailies.code_report',
                'units.unit_code',
                DB::raw('type_units.name AS unit_type_name'),
                DB::raw('forms.title AS form_title'),
                DB::raw('users.name AS user_name'),
                DB::raw('locations.name AS location_name'),
                DB::raw('CONCAT("Shift - ", shifts.name) AS shift_name'),

                // Hitung total item rusak dan status checklist sekaligus
                DB::raw('(
            SELECT
                CASE
                    WHEN COUNT(*) > 0 THEN "Ada Yang Rusak"
                    ELSE "Completed"
                END
            FROM detail_dailies
            JOIN status ON status.id = detail_dailies.status_id
            WHERE detail_dailies.dailies_id = dailies.id
            AND status.name LIKE "%rusak%"
        ) AS status_checklist'),

                DB::raw('(
            SELECT COUNT(*)
            FROM detail_dailies
            JOIN status ON status.id = detail_dailies.status_id
            WHERE detail_dailies.dailies_id = dailies.id
            AND status.name LIKE "%rusak%"
        ) AS rusak_count')
            ])
            ->orderByDesc('dailies.id')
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
        // Jalankan transaksi database
        $daily = DB::transaction(function () use ($data) {

            $unit = Unit::findOrFail($data["unit_id"]);
            $location = Location::findOrFail(auth()->user()->location_id);
            $shift = Shift::findOrFail($data["shift_id"]);

            $code_report = 'do_' . now()->format('Ymd') . '_' .
                str_replace(' ', '_', $location->name) . '_' .
                $unit->unit_code . '_' .
                $shift->name . '_' .
                str_replace(' ', '_', auth()->user()->name);

            // Simpan data utama
            $daily = Daily::create([
                'form_id' => $data['form_id'],
                'user_id' => $data['user_id'],
                'shift_id' => $data['shift_id'],
                'location_id' => $data['location_id'],
                'unit_id' => $data['unit_id'],
                'code_report' => $code_report,
                'date' => now(),
                'status_daily' => $data['status_daily'] ?? 'pending',
            ]);

            // Simpan detail
            foreach ($data['details'] as $detail) {
                DetailDaily::create([
                    'dailies_id' => $daily->id,
                    'unit_id' => $detail['unit_id'],
                    'form_item_id' => $detail['form_item_id'],
                    'status_id' => $detail['status_id'],
                    'note' => $detail['note'] ?? null,
                ]);
            }

            // Jalankan setelah commit sukses (bukan saat rollback)
            DB::afterCommit(function () use ($daily, $location, $shift, $unit) {
                try {
                    $this->generatePdf($daily, $location, $shift, $unit);

                    // Update status jadi "completed" hanya jika PDF sukses dibuat
                    $daily->update(["status_daily" => "completed"]);

                    Log::info("✅ PDF dan status berhasil dibuat untuk daily_id={$daily->id}");
                } catch (\Exception $e) {
                    Log::error("❌ Gagal generate PDF untuk daily_id={$daily->id}: " . $e->getMessage());
                }
            });

            return $daily;
        });

        // Return data lengkap setelah transaksi selesai
        return $daily->load('detail');
    }



    private function generatePdf($daily, $location, $shift, $unit)
    {
        try {
            $daily_item = DetailDaily::where('dailies_id', $daily->id)->latest()->get();
            $status = Status::all();

            $year = now()->format('Y');
            $month = now()->format('m');

            $folderPath = public_path("PDF_PMM/{$year}/{$month}/{$location->name}/{$shift->name}");

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0777, true, true);
            }

            $status = Status::all();
            $fileName = "{$daily->code_report}.pdf";
            $filePath = "{$folderPath}/{$fileName}";

            $pdf = Pdf::loadView('checklist.pdf.index', [
                'daily' => $daily,
                'unit' => $unit,
                'location' => $location,
                'shift' => $shift,
                'daily_item' => $daily_item,
                'status' => $status,
                'user' => auth()->user(),
            ]);

            $pdf->save($filePath);
            $publicUrl = asset("storage/{$filePath}");

            return $publicUrl;
        } catch (\Exception $e) {
            Log::error("❌ Error generate PDF untuk daily_id={$daily->id}: " . $e->getMessage());
            throw $e;
        }
    }

    public function deleteDailyWithDetails($id)
    {
        $daily = Daily::where('id', $id)->first();

        DetailDaily::where('dailies_id', $daily->id)->delete();

        $daily->delete();

        return true;
    }

}
