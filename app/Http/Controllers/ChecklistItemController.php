<?php

namespace App\Http\Controllers;

use App\Models\FormItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use App\Interfaces\StatusRepositoryInterface;

class ChecklistItemController extends Controller
{
    private $status;

    public function __construct(StatusRepositoryInterface $StatusRepositoryInterface)
    {
        $this->status = $StatusRepositoryInterface;
    }

    /* =========================================================
     * STORE
     * ========================================================= */
    public function store(Request $request, string $vendor)
    {
        $validated = $request->validate([
            'name' => [
                'required','string',
                function ($attr, $val, $fail) {
                    if (str_word_count($val) > 25) $fail('Kolom '.$attr.' maksimal 25 kata.');
                }
            ],
            'form_section_id' => ['required','integer','exists:form_section,id'],
            'status' => ['nullable','array'],
            'status.*' => ['integer'] // opsional: tambahkan exists:statuses,id jika tabelnya 'statuses'
        ]);

        $item = null;

        DB::connection('tenant')->transaction(function () use (&$item, $validated) {
            $item = FormItem::on('tenant')->create([
                'name'            => $validated['name'],
                'form_section_id' => $validated['form_section_id'],
            ]);

            if (!empty($validated['status'])) {
                $item->status()->sync($validated['status']);
            }
        });

        return response()->json(['message' => 'Checklist item berhasil ditambahkan.', 'id' => $item->id]);
    }

    /* =========================================================
     * UPDATE
     * ========================================================= */
    public function update(Request $request, string $vendor, $checklist_item)
    {
        $validated = $request->validate([
            'name' => [
                'required','string',
                function ($attr, $val, $fail) {
                    if (str_word_count($val) > 25) $fail('Kolom '.$attr.' maksimal 25 kata.');
                }
            ],
            'form_section_id' => ['required','integer','exists:form_section,id'],
            'status' => ['nullable','array'],
            'status.*' => ['integer'],
        ]);

        // validasi id numerik agar tidak “siltest” dsb.
        if (!ctype_digit((string)$checklist_item)) {
            return response()->json(['message' => 'ID item tidak valid.'], 422);
        }

        DB::connection('tenant')->transaction(function () use ($checklist_item, $validated) {
            /** @var \App\Models\FormItem $item */
            $item = FormItem::on('tenant')->findOrFail((int) $checklist_item);

            $item->update([
                'name'            => $validated['name'],
                'form_section_id' => $validated['form_section_id'],
            ]);

            // kosongkan => sync([]) supaya pivot ikut ter-update
            if (array_key_exists('status', $validated)) {
                $item->status()->sync($validated['status'] ?? []);
            }
        });

        return response()->json(['message' => 'Checklist item berhasil diupdate.']);
    }

    /* =========================================================
     * DESTROY — aman dari constraint:
     * - detach pivot status terlebih dahulu
     * - delete item
     * ========================================================= */
    public function destroy(string $vendor, $checklist_item)
    {
        if (!ctype_digit((string)$checklist_item)) {
            return response()->json(['message' => 'ID item tidak valid.'], 422);
        }

        try {
            DB::connection('tenant')->transaction(function () use ($checklist_item) {
                /** @var \App\Models\FormItem $item */
                $item = FormItem::on('tenant')->findOrFail((int) $checklist_item);

                // putuskan relasi pivot status (kalau ada)
                $item->status()->detach();

                // hapus item
                $item->delete();
            });

            return response()->json(['message' => 'Checklist item berhasil dihapus.']);
        } catch (QueryException $e) {
            // 1451: masih direferensikan FK lain
            if ((int)($e->errorInfo[1] ?? 0) === 1451) {
                return response()->json([
                    'message' => 'Gagal menghapus data (masih direferensikan).'
                ], 409);
            }
            return response()->json(['message' => 'Gagal menghapus data.'], 500);
        }
    }
}
