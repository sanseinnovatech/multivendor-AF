<?php

namespace App\Http\Controllers;

use App\Interfaces\TypeunitRepositoryInterface;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\DataTables;

/* ==== tambahan untuk perbaikan hapus ==== */
use App\Models\Unit;
use App\Models\Form;
use Illuminate\Database\QueryException;

class UnitTypeController extends Controller
{
    protected $type_unit;

    public function __construct(TypeunitRepositoryInterface $typeunitRepositoryInterface)
    {
        $this->type_unit = $typeunitRepositoryInterface;
    }

    public function index()
    {
        $canCreate = PermissionHelper::hasPermission('unit-type')->create;

        // DataTables server-side
        if (request()->ajax()) {
            // kalau punya query builder khusus datatable pakai itu; kalau tidak, pakai all()
            $query = method_exists($this->type_unit, 'datatable')
                ? $this->type_unit->datatable()
                : $this->type_unit->all();

            return $this->datatable($query);
        }

        return view('parts.unit_type.index', compact('canCreate'));
    }

    public function create() {}

    public function store(Request $request, string $vendor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->type_unit->create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tipe Unit berhasil ditambahkan.',
        ], 201);
    }

    // PENTING: terima $vendor LALU $id
    public function update(Request $request, string $vendor, string $unit_type) // ✅ param ke-3 = id
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->type_unit->update($unit_type, $validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tipe Unit berhasil diperbarui.',
        ]);
    }

    /** DELETE (diperbaiki) */
    public function destroy(string $vendor, string $unit_type) // ✅
    {
        // Pastikan model Unit & Form pakai koneksi tenant (set $connection='tenant' di model jika perlu)
        $inUseByUnits = Unit::where('type_id', $unit_type)->exists();
        $inUseByForms = Form::where('type_unit_id', $unit_type)->exists();

        if ($inUseByUnits || $inUseByForms) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tidak bisa menghapus: tipe unit masih dipakai pada '
                           . ($inUseByUnits ? 'Unit' : '')
                           . ($inUseByUnits && $inUseByForms ? ' & ' : '')
                           . ($inUseByForms ? 'Form Checklist' : '') . '.',
            ], 409);
        }

        try {
            $this->type_unit->delete($unit_type);

            return response()->json([
                'status'  => 'success',
                'message' => 'Tipe Unit berhasil dihapus.',
            ]);
        } catch (QueryException $e) {
            // fallback kalau masih ada FK tersembunyi
            return response()->json([
                'status'  => 'error',
                'message' => 'Data gagal dihapus karena masih direferensikan (foreign key).',
            ], 409);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menghapus.',
            ], 500);
        }
    }

    private function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $canEdit   = PermissionHelper::hasPermission('unit-type')->update;
                $canDelete = PermissionHelper::hasPermission('unit-type')->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $btn  = "<div class='d-flex gap-2'>";
                if ($canEdit) {
                    $btn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                                data-id="'.$row->id.'"
                                data-name="'.e($row->name).'">
                                <i class="fa fa-pencil"></i>
                             </a>';
                }
                if ($canDelete) {
                    $btn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                                data-id="'.$row->id.'">
                                <i class="fa fa-trash"></i>
                             </a>';
                }
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
