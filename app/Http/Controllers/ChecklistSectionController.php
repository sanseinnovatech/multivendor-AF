<?php

namespace App\Http\Controllers;

use App\Models\FormSection;
use App\Models\FormItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use App\Interfaces\StatusRepositoryInterface;

class ChecklistSectionController extends Controller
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
            'name'    => ['required', 'string', function ($attr, $val, $fail) {
                if (str_word_count($val) > 25) $fail('Kolom '.$attr.' maksimal 25 kata.');
            }],
            'form_id' => ['required', 'integer', 'exists:forms,id'],
        ]);

        // koneksi tenant sudah di-set oleh middleware; tetap eksplisit on('tenant') bila perlu
        FormSection::on('tenant')->create([
            'name'    => $validated['name'],
            'form_id' => $validated['form_id'],
        ]);

        return response()->json(['message' => 'Checklist section berhasil ditambahkan.']);
    }

    /* =========================================================
     * UPDATE
     * ========================================================= */
    public function update(Request $request, string $vendor, $checklist_section)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', function ($attr, $val, $fail) {
                if (str_word_count($val) > 25) $fail('Kolom '.$attr.' maksimal 25 kata.');
            }],
            'form_id' => ['required', 'integer', 'exists:forms,id'],
        ]);

        // pastikan id numerik
        if (!ctype_digit((string)$checklist_section)) {
            return response()->json(['message' => 'ID tidak valid.'], 422);
        }

        FormSection::on('tenant')
            ->findOrFail((int)$checklist_section)
            ->update([
                'name'    => $validated['name'],
                'form_id' => $validated['form_id'],
            ]);

        return response()->json(['message' => 'Checklist section berhasil diupdate.']);
    }

    /* =========================================================
     * DESTROY — aman dari constraint:
     * - detach pivot status pada setiap item
     * - hapus semua item di section
     * - hapus section
     * ========================================================= */
    public function destroy(string $vendor, $checklist_section)
    {
        // pastikan id numerik biar tidak “siltest” dsb.
        if (!ctype_digit((string)$checklist_section)) {
            return response()->json(['message' => 'ID tidak valid.'], 422);
        }

        try {
            DB::connection('tenant')->transaction(function () use ($checklist_section) {
                /** @var \App\Models\FormSection $section */
                $section = FormSection::on('tenant')
                    ->with('items.status')   // preload relasi untuk efisiensi
                    ->findOrFail((int)$checklist_section);

                // putuskan relasi pivot & hapus item anak
                foreach ($section->items as $item) {
                    // detach pivot status jika ada
                    if ($item->relationLoaded('status')) {
                        $item->status()->detach();
                    } else {
                        $item->status()->detach();
                    }
                    $item->delete();
                }

                // akhirnya hapus section
                $section->delete();
            });

            return response()->json(['message' => 'Checklist section berhasil dihapus.']);
        } catch (QueryException $e) {
            // 1451: masih direferensikan FK lain
            if ((int)($e->errorInfo[1] ?? 0) === 1451) {
                return response()->json([
                    'message' => 'Data tidak bisa dihapus karena masih direferensikan oleh data lain.'
                ], 409);
            }

            return response()->json(['message' => 'Gagal menghapus data.'], 500);
        }
    }
}
