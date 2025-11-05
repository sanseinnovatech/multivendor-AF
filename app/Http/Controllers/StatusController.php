<?php

namespace App\Http\Controllers;

use App\Interfaces\StatusRepositoryInterface;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class StatusController extends Controller
{
    protected $status;

    public function __construct(StatusRepositoryInterface $status)
    {
        $this->status = $status;
    }

    /** LIST */
    public function index()
    {
        $canCreate = PermissionHelper::hasPermission("status-checklist")->create;

        // Ambil 2 dataset: active & trash (kalau ada). Fallback ke active kalau trash belum diimplement.
        $dataActive = $this->status->datatable();
        $dataTrash  = method_exists($this->status, 'datatableTrash')
            ? $this->status->datatableTrash()
            : $this->status->datatable();

        if (request()->ajax()) {
            $isActive = request()->option === 'active';
            return $this->datatable($isActive ? $dataActive : $dataTrash);
        }

        return view("master-data.status.index", compact("canCreate"));
    }

    /** CREATE */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:20',
        ]);

        try {
            $this->status->create($validated);
            return response()->json([
                'status'  => 'success',
                'message' => 'Status berhasil ditambahkan.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menambahkan status: '.$e->getMessage()
            ], 500);
        }
    }

    /** UPDATE pakai ID mentah (sejalan dengan contohmu) */
    public function update(Request $request, string $vendor, string $id) // ⬅️
    {
        $validated = $request->validate([
            'name' => 'required|string|max:20',
        ]);

        $this->status->update($id, ['name' => $validated['name']]);
        return response()->json(['message' => 'Status berhasil diupdate.']);
    }


    /** DESTROY / RESTORE / FORCE-DELETE pakai opsi seperti LocationController */
    public function destroy(string $vendor, string $id)  // ⬅️
    {
        $option = request('option', 'delete'); // delete|restore|force-delete
        match ($option) {
            'delete'       => $this->status->delete($id),
            'restore'      => $this->status->restore($id),       // butuh SoftDeletes + repo method
            'force-delete' => $this->status->forceDelete($id),   // butuh SoftDeletes + repo method
            default        => throw new \InvalidArgumentException('Invalid option'),
        };

        return response()->json(['message' => 'Aksi status berhasil.']);
    }

    /** Helper untuk cek metode pada repository (mengembalikan bool) */
    private function ensureRepo(string $method): bool
    {
        if (!method_exists($this->status, $method)) {
            throw new \BadMethodCallException("Repository tidak mendukung {$method}().");
        }
        return true;
    }

    /** DATATABLE HELPER (aksi menyesuaikan tab) */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $isActiveTab = request()->option == "active";
                $canEdit     = PermissionHelper::hasPermission("status-checklist")->update && $isActiveTab;
                $canDelete   = PermissionHelper::hasPermission("status-checklist")->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $btn  = "<div class='d-flex gap-2'>";

                if ($canEdit) {
                    $btn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                                data-id="'.e($row->id).'"
                                data-name="'.e($row->name).'">
                                <i class="fa fa-pencil"></i></a>';
                }

                if ($canDelete && $isActiveTab) {
                    // soft delete
                    $btn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                                data-id="'.e($row->id).'" data-option="delete">
                                <i class="fa fa-trash"></i></a>';
                } elseif ($canDelete && !$isActiveTab) {
                    // restore
                    $btn .= '<a href="javascript:void(0)" class="delete btn btn-warning btn-sm"
                                data-id="'.e($row->id).'" data-option="restore">
                                <i class="fa fa-trash-arrow-up"></i></a>';

                    // (opsional) force delete permanen:
                    // $btn .= '<a href="javascript:void(0)" class="delete btn btn-outline-danger btn-sm"
                    //             data-id="'.e($row->id).'" data-option="force-delete">
                    //             <i class="fa fa-ban"></i></a>';
                }

                $btn .= "</div>";
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
