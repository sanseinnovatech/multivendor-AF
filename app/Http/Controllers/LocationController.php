<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\LocationRepositoryInterface;
use Yajra\DataTables\DataTables;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use PermissionHelper;
use App\Models\Location;

class LocationController extends Controller
{
    protected $locationRepository;

    public function __construct(LocationRepositoryInterface $locationRepository)
    {
        $this->locationRepository = $locationRepository;
    }

    /** LIST */
    public function index(string $vendor)
    {
        $data      = $this->locationRepository->datatable();
        $dataTrash = $this->locationRepository->datatableTrash();
        $canCreate = PermissionHelper::hasPermission("locations")->read;

        if (request()->ajax()) {
            return $this->datatable(request()->option === "active" ? $data : $dataTrash);
        }

        return view('master-data.location.index', ['canCreate' => $canCreate]);
    }

    /** CREATE */
    public function store(Request $request, string $vendor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $this->locationRepository->create($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Lokasi berhasil ditambahkan.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menambahkan lokasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /** UPDATE (implicit binding) */
   // UPDATE pakai ID mentah
public function update(Request $request, string $vendor, string $id)
{
    $validated = $request->validate(['name' => 'required|string|max:255']);

    try {
        $this->locationRepository->update($id, $validated);
        return response()->json(['status'=>'success','message'=>'Lokasi berhasil diupdate.']);
    } catch (\Exception $e) {
        return response()->json(['status'=>'error','message'=>'Gagal mengupdate lokasi: '.$e->getMessage()], 500);
    }
}

// DESTROY / RESTORE / FORCE-DELETE pakai ID mentah
public function destroy(string $vendor, string $id)
{
    try {
        $option = request('option', 'delete'); // delete|restore|force-delete
        match ($option) {
            'delete'       => $this->locationRepository->delete($id),
            'restore'      => $this->locationRepository->restore($id),
            'force-delete' => $this->locationRepository->forceDelete($id),
            default        => throw new \InvalidArgumentException('Invalid option'),
        };

        return response()->json(['success'=>true,'message'=>'Aksi lokasi berhasil.']);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['success'=>false,'message'=>$e->getMessage() ?: 'Lokasi tidak ditemukan.'], 404);
    } catch (\InvalidArgumentException $e) {
        return response()->json(['success'=>false,'message'=>$e->getMessage()], 422);
    } catch (\Illuminate\Database\QueryException $e) {
        if ($e->getCode() == '23000') {
            return response()->json(['success'=>false,'message'=>'Gagal menghapus lokasi karena masih digunakan di data lain.'], 400);
        }
        return response()->json(['success'=>false,'message'=>'Terjadi kesalahan saat menghapus lokasi.'], 500);
    }
}


    /** DATATABLE HELPER */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $isActiveTab = request()->option == "active";
                $canEdit     = PermissionHelper::hasPermission("locations")->update && $isActiveTab;
                $canDelete   = PermissionHelper::hasPermission("locations")->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $actionBtn = "<div class='gap-2 d-flex'>";
                if ($canEdit) {
                    $actionBtn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                        data-id="'.$row->id.'" data-name="'.e($row->name).'"><i class="fa fa-pencil"></i></a> ';
                }

                if ($canDelete && $isActiveTab) {
                    $actionBtn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                        data-id="'.$row->id.'" data-option="delete"><i class="fa fa-trash"></i></a>';
                } elseif ($canDelete && !$isActiveTab) {
                    $actionBtn .= '<a href="javascript:void(0)" class="delete btn btn-warning btn-sm"
                        data-id="'.$row->id.'" data-option="restore"><i class="fa fa-trash-arrow-up"></i></a>';
                }

                $actionBtn .= "</div>";
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
