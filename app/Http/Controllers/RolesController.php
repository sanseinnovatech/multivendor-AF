<?php

namespace App\Http\Controllers;

use App\Interfaces\ActionRoleRepositoryInterface;
use App\Interfaces\RoleRepositoryInterface;
use App\Models\Action;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class RolesController extends Controller
{
    protected RoleRepositoryInterface $role;
    protected ActionRoleRepositoryInterface $actionrole;

    public function __construct(RoleRepositoryInterface $role, ActionRoleRepositoryInterface $actionrole)
    {
        $this->role       = $role;
        $this->actionrole = $actionrole;
    }

    /** LIST */
    public function index(string $vendor)
    {
        $option  = request('option', 'active');
        $actions = Action::all();

        if (request()->ajax()) {
            // repo harus sediakan: all() untuk active, trashed() untuk soft-deleted
            $data = $option === 'active'
                ? $this->role->all()
                : (method_exists($this->role, 'trashed') ? $this->role->trashed() : collect());

            return $this->datatable($data);
        }

        return view('master-data.role.index', compact('actions'));
    }

    /** CREATE */
    public function store(Request $request, string $vendor)
    {
        $request->validate([
            'role'    => 'required|string|max:100',
            'reads'   => 'array',
            'updates' => 'array',
            'creates' => 'array',
            'deletes' => 'array',
        ]);

        $data = [
            'role'          => $request->role,
            'isAllLocation' => $request->boolean('all_site') ? 1 : 0,
            'isOperator'    => $request->boolean('is_operator') ? 1 : 0,
        ];

        // create() harus mengembalikan Eloquent Model
        $roleModel = $this->role->create($data);

        // Kumpulkan semua action yang disentuh
        $allActions = collect($request->input('reads', []))
            ->merge($request->input('creates', []))
            ->merge($request->input('updates', []))
            ->merge($request->input('deletes', []))
            ->unique()
            ->values();

        $pivotData = [];
        foreach ($allActions as $actionId) {
            $pivotData[$actionId] = [
                'read'   => in_array($actionId, $request->input('reads', [])),
                'create' => in_array($actionId, $request->input('creates', [])),
                'update' => in_array($actionId, $request->input('updates', [])),
                'delete' => in_array($actionId, $request->input('deletes', [])),
            ];
        }

        // attach pivot
        $roleModel->actions()->attach($pivotData);

        return response()->json(['message' => 'Role berhasil ditambahkan.']);
    }

    /** UPDATE */
    public function update(Request $request, string $vendor, $id)
    {
        $request->validate([
            'role'    => 'required|string|max:100',
            'reads'   => 'array',
            'updates' => 'array',
            'creates' => 'array',
            'deletes' => 'array',
        ]);

        try {
            // Ambil model untuk sync pivot (jangan bergantung pada return update())
            $roleModel = $this->role->find($id); // harus return Eloquent model

            // update kolom role
            $this->role->update($id, [
                'role'          => $request->role,
                'isAllLocation' => $request->boolean('all_site') ? 1 : 0,
                'isOperator'    => $request->boolean('is_operator') ? 1 : 0,
            ]);

            $allActions = collect($request->input('reads', []))
                ->merge($request->input('creates', []))
                ->merge($request->input('updates', []))
                ->merge($request->input('deletes', []))
                ->unique()
                ->values();

            $pivotData = [];
            foreach ($allActions as $actionId) {
                $pivotData[$actionId] = [
                    'read'   => in_array($actionId, $request->input('reads', [])),
                    'create' => in_array($actionId, $request->input('creates', [])),
                    'update' => in_array($actionId, $request->input('updates', [])),
                    'delete' => in_array($actionId, $request->input('deletes', [])),
                ];
            }

            // sync pivot (kosongkan kalau tidak ada apa-apa)
            $roleModel->actions()->sync($pivotData);

            return response()->json(['message' => 'Role berhasil diupdate.']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Role tidak ditemukan.'], 404);
        } catch (\Throwable $e) {
            Log::error('Roles update error: '.$e->getMessage(), ['id'=>$id]);
            return response()->json(['message' => 'Gagal mengupdate role.'], 500);
        }
    }

    /** DETAIL AKSES (untuk modal edit) */
    public function getRoleAkses(string $vendor, $id)
    {
        try {
            $role = $this->role->find($id); // harapannya memuat relasi access/ actions
            // kembalikan struktur yang dipakai JS (lihat script kamu)
            // pastikan repo ->find() memuat relasi 'access' atau sediakan accessor yang kompatibel
            return response()->json($role);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Role tidak ditemukan.'], 404);
        }
    }

    /** DELETE | RESTORE | FORCE-DELETE */
    public function destroy(string $vendor, string $id)
    {
        $option = request('option', 'delete'); // delete|restore|force-delete

        try {
            switch ($option) {
                case 'restore':
                    // repo harus sediakan restore($id)
                    if (!method_exists($this->role, 'restore')) {
                        return response()->json(['message' => 'Restore tidak didukung.'], 422);
                    }
                    $this->role->restore($id);
                    return response()->json(['message' => 'Role berhasil dipulihkan.']);

                case 'force-delete':
                    // bersihkan pivot dulu, lalu force delete
                    $this->actionrole->deleteByRoleId($id);
                    if (!method_exists($this->role, 'forceDelete')) {
                        return response()->json(['message' => 'Force delete tidak didukung.'], 422);
                    }
                    $this->role->forceDelete($id);
                    return response()->json(['message' => 'Role berhasil dihapus permanen.']);

                case 'delete':
                default:
                    // hapus pivot dulu, lalu soft delete
                    $this->actionrole->deleteByRoleId($id);
                    $this->role->delete($id); // soft-delete
                    return response()->json(['message' => 'Role berhasil dihapus.']);
            }
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Role tidak ditemukan.'], 404);
        } catch (\Throwable $e) {
            Log::error('Roles destroy error: '.$e->getMessage(), ['id'=>$id, 'option'=>$option]);
            return response()->json(['message' => 'Tidak dapat memproses data.'], 500);
        }
    }

    /** DATATABLE */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('all_site', fn ($row) =>
                $row->isAllLocation ? '<i class="fa fa-check text-success"></i>' : '-'
            )
            ->addColumn('is_Operator', fn ($row) =>
                $row->isOperator ? '<i class="fa fa-check text-success"></i>' : '-'
            )
            ->addColumn('action', function ($row) {
                $isActive = request('option') === 'active';
                $btn  = "<div class='d-flex gap-2'>";

                if ($isActive) {
                    $btn .= '<a href="javascript:void(0)"
                        data-id="'.$row->id.'"
                        data-role="'.e($row->role).'"
                        data-all-site="'.$row->isAllLocation.'"
                        data-is-operator="'.$row->isOperator.'"
                        class="edit btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>';
                }

                if ($row->id != 1) {
                    if ($isActive) {
                        $btn .= '<a href="javascript:void(0)"
                            data-id="'.$row->id.'"
                            data-option="delete"
                            class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>';
                    } else {
                        $btn .= '<a href="javascript:void(0)"
                            data-id="'.$row->id.'"
                            data-option="restore"
                            class="delete btn btn-warning btn-sm" title="Restore"><i class="fa fa-trash-arrow-up"></i></a>';

                        // Optional: tombol force-delete di tab trash
                        $btn .= ' <a href="javascript:void(0)"
                            data-id="'.$row->id.'"
                            data-option="force-delete"
                            class="delete btn btn-outline-danger btn-sm" title="Hapus Permanen"><i class="fa fa-times"></i></a>';
                    }
                }

                return $btn.'</div>';
            })
            ->rawColumns(['action','all_site','is_Operator'])
            ->make(true);
    }
}
