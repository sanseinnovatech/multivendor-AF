<?php

namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\ChecklistRepositoryInterface;
use App\Models\Form;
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

    public function getFormDetail($formId)
    {
        // Ambil form utama + relasi
        $form = Form::with(['location', 'user'])->findOrFail($formId);

        // Ambil semua section yang terkait
        $sections = DB::table('form_section')
            ->where('form_id', $formId)
            ->select('id', 'name')
            ->get();

        // Ambil semua item sekaligus, lalu kelompokkan berdasarkan section ID
        $items = DB::table('form_items')
            ->whereIn('form_section_id', $sections->pluck('id'))
            ->select('id', 'form_section_id', 'name')
            ->get()
            ->groupBy('form_section_id');

        // Gabungkan sections + items tanpa looping query
        $sectionsData = $sections->map(function ($section) use ($items) {
            return [
                'id' => $section->id,
                'name' => $section->name,
                'questions' => $items->get($section->id, collect())->values()
            ];
        });

        $units = DB::table('units')
            ->where('type_id', $form->type_unit_id)
            ->select('id', 'unit_code', 'unit_type')
            ->get();

        $shifts = DB::table('shifts')->select('id', 'name')->get();

        return [
            'id' => $form->id,
            'title' => $form->title,
            'jenis' => $form->jenis,
            'sections' => $sectionsData,
            'units' => $units,
            'shifts' => $shifts
        ];
    }

}