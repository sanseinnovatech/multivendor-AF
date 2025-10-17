<?php
namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\UserRoles;
use App\Models\User;
use PermissionHelper;

class UserRepository implements UserRepositoryInterface
{
    protected $model;

    public function __construct(User $user)
    {
        $this->model = $user;
    }

    public function all()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role = auth()->user()->role;
        return $this->model->where('approve', 1)->orderBy("id", "Desc")
            ->whereHas("role", function ($q) {
                $q->whereNull("deleted_at"); // hanya user yang role-nya aktif
            })
            ->whereHas("location", function ($q) {
                $q->whereNull("deleted_at"); // hanya user yang location-nya aktif
            })->when(!$isAdmin, function ($row) {
                $row->where("location_id", auth()->user()->location_id);
            })
            ->when(auth()->user()->role_id != 1, function ($row) {
                $row->where("role_id", "<>", 1);
            })
            ->when($role->isAllLocation != "1" || $role->isAllLocation != 1 || $role->isAllLocation != true, function ($row) {
                $row->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0);
                    $rw->orWhereNull("isAllLocation");
                });
            })
            ->get();
    }

    public function datatable()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role = auth()->user()->role;

        $query = $this->model->where('approve', 1)
            ->when(empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex', fn($q) => $q->orderBy('users.id', 'desc'))
            ->whereHas("role", function ($q) {
                $q->whereNull("deleted_at"); // hanya user yang role-nya aktif
            })
            ->whereHas("location", function ($q) {
                $q->whereNull("deleted_at"); // hanya user yang location-nya aktif
            })
            ->when(!$isAdmin, function ($row) {
                $row->where("location_id", auth()->user()->location_id);
            })
            ->when(auth()->user()->role_id != 1, function ($row) {
                $row->where("role_id", "<>", 1);
            })
            ->when($role->isAllLocation != "1" || $role->isAllLocation != 1 || $role->isAllLocation != true, function ($row) {
                $row->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0);
                    $rw->orWhereNull("isAllLocation");
                });
            })
        ;

        return $query;
    }

    public function datatableApprove()
    {
        $role = auth()->user()->role;

        $isAdmin = PermissionHelper::hasAllAccess();
        return $this->model
            ->where(function ($query) {
                $query->where('approve', 0)
                    ->orWhereNull('approve');
            })
            ->when(!$isAdmin, function ($row) {
                $row->where("location_id", auth()->user()->location_id);
            })
            ->when(auth()->user()->role_id != 1, function ($row) {
                $row->where("role_id", "<>", 1);
            })
            ->when($role->isAllLocation != "1" || $role->isAllLocation != 1 || $role->isAllLocation != true, function ($row) {
                $row->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0);
                    $rw->orWhereNull("isAllLocation");
                });
            })
            ->orderByRaw('approve IS NOT NULL')
            ->when(empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex', fn($q) => $q->orderBy('users.id', 'desc'))
            // ->orderBy('id', 'desc')
        ;
    }

    public function datatableTrash()
    {
        $user = auth()->user();
        $role = auth()->user()->role;

        $query = $this->model
            ->onlyTrashed()
            ->when(empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex', fn($q) => $q->orderBy('users.id', 'desc'))
            // ->orderBy("id", "desc")
            ->when(auth()->user()->role_id != 1, function ($row) {
                $row->where("role_id", "<>", 1);
            })
            ->when($role->isAllLocation != "1" || $role->isAllLocation != 1 || $role->isAllLocation != true, function ($row) {
                $row->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0);
                    $rw->orWhereNull("isAllLocation");
                });
            });

        if (!PermissionHelper::hasAllAccess()) {
            $query->where("location_id", $user->location_id);
        }

        return $query;
    }


    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }


    public function update($id, array $data)
    {
        $user = $this->model->find($id);
        $user->update($data);
        return $user;
    }



    public function delete($id)
    {
        $user = $this->model->withTrashed()->find($id);
        $option = request()->option;
        if ($option == "delete") {
            return $user->delete();
        } else if ($option == "force-delete") {
            return $user->forceDelete();
        } else if ($option == "restore") {
            return $user->restore();
        }
    }
}
