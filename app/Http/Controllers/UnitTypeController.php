<?php

namespace App\Http\Controllers;

use App\Interfaces\TypeunitRepositoryInterface;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\DataTables;

class UnitTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    protected $type_unit;

    public function __construct(TypeunitRepositoryInterface $typeunitRepositoryInterface)
    {
        $this->type_unit = $typeunitRepositoryInterface;
    }
    public function index()
    {
        $data = $this->type_unit->all();
        $canCreate = PermissionHelper::hasPermission("unit-type")->create;

        if (request()->ajax()) {
            return $this->datatable($data);
        }

        return view('parts.unit_type.index', ['canCreate' => $canCreate]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $this->type_unit->create($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Tipe Unit berhasil ditambahkan!'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menambahkan Tipe Unit: ' . $e->getMessage()
            ], 500);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $this->type_unit->update($id, $validated);
            return redirect()->back()->with('success', 'Data oli berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui oli: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->type_unit->delete($id);
            return redirect()->back()->with('success', 'Data oli berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->back()->with('error', 'Data tidak bisa dihapus karena sedang digunakan.');
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $canEdit = PermissionHelper::hasPermission(routePath: "unit-type")->update;
                $canDelete = PermissionHelper::hasPermission("unit-type")->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $actionBtn = "<div class='d-flex gap-2'>";
                $actionBtn .= $canEdit ? '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                              data-id="' . $row->id . '"
                              data-name="' . $row->name . '"
                              ><i class="fa fa-pencil"></i></a> ' : "";
                $actionBtn .= $canDelete ? '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm" data-id="' . $row->id . '"><i class="fa fa-trash"></i></a>' : "";
                $actionBtn .= "</div>";
                return $actionBtn;
            })
            // ->addColumn("location", function ($row) {
            //     return $row->location->name;
            // })

            ->rawColumns(['action'])
            ->make(true);
    }
}