<?php

namespace App\Http\Controllers;

use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\DataTables;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
     protected UserRepositoryInterface $userRepository;
    protected RoleRepositoryInterface $rolesRepository;
    protected LocationRepositoryInterface $locationRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        RoleRepositoryInterface $rolesRepository,
        LocationRepositoryInterface $locationRepository
    ) {
        $this->userRepository     = $userRepository;
        $this->rolesRepository    = $rolesRepository;
        $this->locationRepository = $locationRepository;
    }

    /** LIST */
    public function index(string $vendor)
    {
        $users      = $this->userRepository->datatable();
        $usersTrash = $this->userRepository->datatableTrash();

        // ⛏️ FIX PENTING: pastikan ambil dari koneksi TENANT biar tidak kosong
        // (bypass repository yg kemungkinan besar pakai koneksi/guard lain)
        $roles    = \App\Models\Role::on('tenant')->orderBy('role')->get();
        $location = $this->locationRepository->all();

        $canCreate  = PermissionHelper::hasPermission("users")->create;

        if (request()->ajax()) {
            return $this->datatable(request()->option === "active" ? $users : $usersTrash);
        }

        return view("master-data.users.index", compact('roles', 'location', 'canCreate'));
    }

    /** CREATE */
    public function store(Request $request, string $vendor)
    {
        $validated = $request->validate([
            "name"        => "required|string|max:255",
            "tgl_lahir"   => "required|date",
            "nik"         => "required|string|max:50",
            "no_hp"       => "required|string|max:50",
            "email"       => "required|email|unique:users,email",
            "username"    => "required|string|unique:users,username",
            "password"    => "required|string|min:8",
            "role_id"     => "required|integer",
            "location_id" => "required|integer",
        ]);

        // Enkripsi password & default approve
        $validated['password'] = bcrypt($validated['password']);
        $validated['approve']  = 1;

        $this->userRepository->create($validated);

        return response()->json(['message' => 'User berhasil ditambahkan']);
    }

    /** UPDATE (tanpa binding; param route = {user}) */
    public function update(Request $request, string $vendor, int $user)
    {
        // pastikan user ada (akan throw 404 jika tidak)
        $this->userRepository->find($user);

        $validated = $request->validate([
            "name"        => "required|string|max:255",
            "tgl_lahir"   => "required|date",
            "nik"         => "required|string|max:50",
            "no_hp"       => "required|string|max:50",
            "email"       => "required|email|unique:users,email," . $user,
            "username"    => "required|string|unique:users,username," . $user,
            "password"    => "nullable|string|min:8",
            "role_id"     => "required|integer",
            "location_id" => "required|integer",
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $this->userRepository->update($user, $validated);

        return response()->json(['message' => 'User berhasil diupdate']);
    }

    /** DELETE / RESTORE / FORCE-DELETE (tanpa binding; param route = {user}) */
    public function destroy(string $vendor, string $user)
    {
        try {
            // Repo handle: delete / restore / force-delete via ?option=
            $this->userRepository->delete($user);

            return response()->json([
                'message' => request()->option == "restore"
                    ? "User berhasil dipulihkan"
                    : (request()->option == "force-delete" ? "User dihapus permanen" : "User berhasil dihapus.")
            ]);

        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json(['message' => 'Data tidak bisa dihapus karena sedang digunakan.'], 500);
            }
            return response()->json(['message' => 'Terjadi kesalahan saat menghapus data.'], 500);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User tidak ditemukan.'], 404);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    /** DATATABLE HELPER */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $isActiveTab = request()->option == "active";
                $canEdit     = PermissionHelper::hasPermission("users")->update && $isActiveTab;
                $canDelete   = PermissionHelper::hasPermission("users")->delete;

                if (!$canEdit && !$canDelete) {
                    return "<span class='text-muted fst-italic'>Only View</span>";
                }

                $actionBtn = "<div class='d-flex gap-1'>";

                if ($canEdit) {
                    $actionBtn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                        data-id="'.$row->id.'"
                        data-name="'.e($row->name ?? '').'"
                        data-tgl_lahir="'.e($row->tgl_lahir ?? '').'"
                        data-nik="'.e($row->nik ?? '').'"
                        data-no_hp="'.e($row->no_hp ?? '').'"
                        data-email="'.e($row->email ?? '').'"
                        data-location="'.e($row->location_id ?? '').'"
                        data-roles="'.e($row->role->id ?? '').'"
                        data-username="'.e($row->username ?? '').'">
                        <i class="fa fa-pencil"></i></a>';
                }

                if ($canDelete && $isActiveTab) {
                    $actionBtn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                        data-id="'.$row->id.'" data-option="delete">
                        <i class="fa fa-trash"></i></a>';
                } elseif ($canDelete && !$isActiveTab) {
                    $actionBtn .= '<a href="javascript:void(0)" class="delete btn btn-warning btn-sm"
                        data-id="'.$row->id.'" data-option="restore">
                        <i class="fa fa-trash-arrow-up"></i></a>';
                }

                $actionBtn .= "</div>";
                return $actionBtn;
            })
            ->addColumn("role",  fn($row) => $row->role->role ?? '-')
            ->addColumn("sites", fn($row) => $row->location->name ?? '-')
            ->filterColumn('role',  fn($query, $kw) => $query->whereHas('role', fn($q) => $q->where('role', 'like', "%{$kw}%")))
            ->filterColumn('sites', fn($query, $kw) => $query->whereHas('location', fn($q) => $q->where('name', 'like', "%{$kw}%")))
            ->orderColumn('role', function ($query, $order) {
                $query->join('roles', 'roles.id', '=', 'users.role_id')
                      ->orderBy('roles.role', $order);
            })
            ->orderColumn('sites', function ($query, $order) {
                $query->join('locations', 'locations.id', '=', 'users.location_id')
                      ->orderBy('locations.name', $order);
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
