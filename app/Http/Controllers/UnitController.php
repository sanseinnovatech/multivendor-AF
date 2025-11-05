<?php

namespace App\Http\Controllers;

use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\ManufactureRepositoryInterface;
use App\Interfaces\TypeunitRepositoryInterface;
use App\Interfaces\UnitRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Yajra\DataTables\Facades\DataTables;
use PermissionHelper;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    protected UnitRepositoryInterface        $unitrepository;
    protected TypeunitRepositoryInterface    $unittypee;
    protected ManufactureRepositoryInterface $manufacture;
    protected LocationRepositoryInterface    $locationrepository;

    public function __construct(
        UnitRepositoryInterface        $unitrepository,
        TypeunitRepositoryInterface    $unittype,
        ManufactureRepositoryInterface $manufacture,
        LocationRepositoryInterface    $locationrepository
    ) {
        $this->unitrepository     = $unitrepository;
        $this->unittypee          = $unittype;
        $this->manufacture        = $manufacture;
        $this->locationrepository = $locationrepository;
    }

    /**
     * List page + datatable ajax.
     */
    public function index()
    {
        $query        = $this->unitrepository->datatable();   // <-- return Eloquent\Builder
        $unittype     = $this->unittypee->all();
        $manufacture  = $this->manufacture->all();
        $locations    = $this->locationrepository->all();
        $canCreate    = PermissionHelper::hasPermission('units')->create;

        if (request()->ajax()) {
            return $this->datatable($query);
        }

        return view('parts.unit.index', [
            'canCreate'   => $canCreate,
            'unittype'    => $unittype,
            'manufacture' => $manufacture,
            'locations'   => $locations,
        ]);
    }

    public function create() { /* not used */ }

    /**
     * Store new unit.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_code'             => 'required|string|max:50|unique:units,unit_code',
            'unit_type_id'          => 'required|exists:type_units,id',   // UI kirim ini
            'manufacture_id'        => 'required|exists:manufactures,id',
            'location_id'           => 'required|exists:locations,id',
            'type_unit'             => 'required|string|max:50',          // UI kirim ini
            'production_year'       => 'required|string|size:4|regex:/^[0-9]{4}$/',
            'serial_number_unit'    => 'required|string|max:50',
            'serial_number_chassis' => 'required|string|max:50',
            'hours_meter'           => 'nullable|numeric',
        ]);

        try {
            // Map ke nama kolom sebenarnya di tabel units
            $payload               = $validated;
            $payload['type_id']    = $validated['unit_type_id'];
            $payload['unit_type']  = $validated['type_unit'];
            unset($payload['unit_type_id'], $payload['type_unit']);

            $this->unitrepository->create($payload);

            return response()->json([
                'status'  => 'success',
                'message' => 'Unit berhasil ditambahkan.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menambahkan unit: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(string $id) { /* not used */ }
    public function edit(string $id)  { /* not used */ }

    /**
     * Update unit.
     */
public function update(Request $request, string $vendor, string $id)
{
    $request->validate([
        'unit_code'             => ['required','string','max:50', Rule::unique('units','unit_code')->ignore($id)],
        'unit_type_id'          => ['required','exists:type_units,id'],
        'manufacture_id'        => ['required','exists:manufactures,id'],
        'location_id'           => ['required','exists:locations,id'],
        'type_unit'             => ['required','string','max:50'],
        'production_year'       => ['required','string','size:4','regex:/^[0-9]{4}$/'],
        'serial_number_unit'    => ['required','string','max:50'],
        'serial_number_chassis' => ['required','string','max:50'],
        'hours_meter'           => ['nullable','numeric'],
    ]);

    try {
        $data = $request->only([
            'unit_code','manufacture_id','location_id',
            'production_year','serial_number_unit','serial_number_chassis','hours_meter'
        ]);
        $data['type_id']   = $request->unit_type_id;
        $data['unit_type'] = $request->type_unit;

        $this->unitrepository->update($id, $data);

        return response()->json(['status'=>'success','message'=>'Unit berhasil diperbarui.']);
    } catch (\Throwable $e) {
        return response()->json(['status'=>'error','message'=>$e->getMessage()], 500);
    }
}

    /**
     * Delete unit.
     */
   public function destroy(string $vendor, string $id)
{
    try {
        $this->unitrepository->delete($id);
        return response()->json(['success' => true, 'message' => 'Unit berhasil dihapus!']);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['success' => false, 'message' => 'Unit tidak ditemukan.'], 404);
    } catch (\Illuminate\Database\QueryException $e) {
        if ((string)$e->getCode() === '23000') {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus Unit karena masih digunakan di data lain.'], 400);
        }
        return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus unit.'], 500);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'message' => 'Gagal menghapus unit: ' . $e->getMessage()], 500);
    }
}

    /**
     * Datatable response builder.
     */
    public function datatable($builder)
    {
        return DataTables::of($builder)
            ->addIndexColumn()

            // Kolom action (edit/delete) + payload untuk modal
            ->addColumn('action', function ($row) {
                $canEdit   = PermissionHelper::hasPermission('units')->update;
                $canDelete = PermissionHelper::hasPermission('units')->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $btn  = "<div class='d-flex gap-2'>";
                if ($canEdit) {
                    $btn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                        data-id="' . e($row->id) . '"
                        data-unit_code="' . e($row->unit_code) . '"
                        data-unit_type_id="' . e($row->type_id) . '"
                        data-manufacture_id="' . e($row->manufacture_id) . '"
                        data-location_id="' . e($row->location_id) . '"
                        data-type_unit="' . e($row->unit_type) . '"
                        data-production_year="' . e($row->production_year) . '"
                        data-serial_number_unit="' . e($row->serial_number_unit) . '"
                        data-serial_number_chassis="' . e($row->serial_number_chassis) . '"
                        data-hours_meter="' . e($row->hours_meter) . '">
                        <i class="fa fa-pencil"></i></a>';
                }
                if ($canDelete) {
                    $btn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                        data-id="' . e($row->id) . '"><i class="fa fa-trash"></i></a>';
                }
                $btn .= '</div>';
                return $btn;
            })

            // Kolom relasi tampil
            ->addColumn('unit_type',   fn($r) => $r->unittype->name     ?? '-')
            ->addColumn('manufacture', fn($r) => $r->manufacture->name  ?? '-')
            ->addColumn('location',    fn($r) => $r->location->name     ?? '-')

            // Filter & order kolom relasi
            ->filterColumn('location', function ($q, $kw) {
                $q->whereHas('location', fn($qq) => $qq->where('name', 'like', "%{$kw}%"));
            })
            ->orderColumn('location', function ($q, $order) {
                $q->join('locations', 'locations.id', '=', 'units.location_id')
                  ->orderBy('locations.name', $order);
            })

            ->filterColumn('unit_type', function ($q, $kw) {
                $q->whereHas('unittype', fn($qq) => $qq->where('name', 'like', "%{$kw}%"));
            })
            ->orderColumn('unit_type', function ($q, $order) {
                $q->join('type_units', 'type_units.id', '=', 'units.type_id')
                  ->orderBy('type_units.name', $order);
            })

            ->rawColumns(['action'])
            ->make(true);
    }
}
