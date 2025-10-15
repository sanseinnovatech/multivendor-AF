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
            ->get();
    }

    public function datatable()
    {
        $isAdmin = PermissionHelper::hasAllAccess();

        $query = $this->model->where('approve', 1)->orderBy("id", "Desc")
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
        ;

        return $query;
    }

    public function datatableApprove()
    {
        $isAdmin = strtolower(auth()->user()->role->role) == "admin";
        return $this->model
            ->where(function ($query) {
                $query->where('approve', 0)
                    ->orWhereNull('approve');
            })
            ->when(!$isAdmin, function ($row) {
                $row->where("location_id", auth()->user()->location_id);
            })
            ->orderByRaw('approve IS NOT NULL')
            ->orderBy('id', 'desc');
    }

    public function datatableTrash()
    {
        $user = auth()->user();

        $query = $this->model
            ->onlyTrashed()
            ->orderBy("id", "desc");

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
