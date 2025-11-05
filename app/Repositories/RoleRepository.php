<?php

namespace App\Repositories;

use App\Interfaces\RoleRepositoryInterface;
use App\Models\Role;

class RoleRepository implements RoleRepositoryInterface
{
    public function __construct(private Role $role) {}

    public function all()
    {
        // urutkan terbaru di atas supaya stabil di datatable
        return $this->role->orderByDesc('id');
    }

    public function trashed()
    {
        return $this->role->onlyTrashed()->orderByDesc('id');
    }

    public function find($id)
    {
        // kembalikan role + access (pivot) untuk modal edit
        return $this->role->with('access')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->role->create($data);
    }

    public function update($id, array $data)
    {
        $role = $this->role->findOrFail($id);
        $role->update($data);
        return $role;
    }

    public function delete($id)
    {
        $role   = $this->role->withTrashed()->findOrFail($id);
        $option = request('option', 'delete'); // delete|restore|force-delete

        return match ($option) {
            'delete'       => $role->delete(),
            'restore'      => $role->restore(),
            'force-delete' => $role->forceDelete(),
            default        => $role->delete(),
        };
    }
}
