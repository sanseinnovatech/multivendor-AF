<?php

namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\ChecklistRepositoryInterface;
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

        return [
            'id' => $form->id,
            'title' => $form->title,
            'note' => $form->note,
            'sections' => $sectionsData,
        ];
    }

    public function getShift()
    {
        $shifts = DB::table('shifts')
        ->select('id', 'name')
        ->get();

        return $shifts;
    }

    public function getUnit($id)
    {
        $unitypeId = Form::select('type_unit_id')->where('id', $id);

        $unit = Unit::where('type_id', $unitypeId)->get();

        return $unit;
    }

}