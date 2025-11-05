<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use PermissionHelper;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserRepository implements UserRepositoryInterface
{
    protected User $model;

    public function __construct(User $user)
    {
        $this->model = $user;
    }

    public function all()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role    = auth()->user()->role;

        return $this->model->where('approve', 1)
            ->whereHas("role", fn($q) => $q->whereNull("deleted_at"))
            ->whereHas("location", fn($q) => $q->whereNull("deleted_at"))
            ->when(!$isAdmin, fn($q) => $q->where("location_id", auth()->user()->location_id))
            ->when(auth()->user()->role_id != 1, fn($q) => $q->where("role_id", "<>", 1))
            ->when(($role->isAllLocation ?? 0) != 1, function ($q) {
                $q->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0)->orWhereNull("isAllLocation");
                });
            })
            ->orderBy("id", "desc")
            ->get();
    }

    public function datatable()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role    = auth()->user()->role;

        return $this->model->where('approve', 1)
            ->whereHas("role", fn($q) => $q->whereNull("deleted_at"))
            ->whereHas("location", fn($q) => $q->whereNull("deleted_at"))
            ->when(!$isAdmin, fn($q) => $q->where("location_id", auth()->user()->location_id))
            ->when(auth()->user()->role_id != 1, fn($q) => $q->where("role_id", "<>", 1))
            ->when(($role->isAllLocation ?? 0) != 1, function ($q) {
                $q->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0)->orWhereNull("isAllLocation");
                });
            })
            ->when(
                empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex',
                fn($q) => $q->orderBy('users.id', 'desc')
            );
    }

    public function datatableApprove()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role    = auth()->user()->role;

        return $this->model
            ->where(function ($q) {
                $q->where('approve', 0)->orWhereNull('approve');
            })
            ->when(!$isAdmin, fn($q) => $q->where("location_id", auth()->user()->location_id))
            ->when(auth()->user()->role_id != 1, fn($q) => $q->where("role_id", "<>", 1))
            ->when(($role->isAllLocation ?? 0) != 1, function ($q) {
                $q->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0)->orWhereNull("isAllLocation");
                });
            })
            ->orderByRaw('approve IS NOT NULL')
            ->when(
                empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex',
                fn($q) => $q->orderBy('users.id', 'desc')
            );
    }

    public function datatableTrash()
    {
        $isAdmin = PermissionHelper::hasAllAccess();
        $role    = auth()->user()->role;

        $query = $this->model->onlyTrashed()
            ->when(
                empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex',
                fn($q) => $q->orderBy('users.id', 'desc')
            )
            ->when(auth()->user()->role_id != 1, fn($q) => $q->where("role_id", "<>", 1))
            ->when(($role->isAllLocation ?? 0) != 1, function ($q) {
                $q->whereHas("role", function ($rw) {
                    $rw->where("isAllLocation", 0)->orWhereNull("isAllLocation");
                });
            });

        if (!$isAdmin) {
            $query->where("location_id", auth()->user()->location_id);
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
        if (!$user) {
            throw new ModelNotFoundException("User id={$id} tidak ditemukan");
        }
        $user->update($data);
        return $user;
    }

    public function delete($id)
    {
        $user   = $this->model->withTrashed()->find($id);
        $option = request()->option; // delete | restore | force-delete

        if (!$user) {
            throw new ModelNotFoundException("User id={$id} tidak ditemukan");
        }

        return match ($option) {
            'delete'       => $user->delete(),
            'force-delete' => $user->forceDelete(),
            'restore'      => $user->restore(),
            default        => $user->delete(), // default soft delete
        };
    }
}
