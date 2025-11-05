<?php

namespace App\Repositories;

use App\Interfaces\TypeunitRepositoryInterface;
use App\Models\TypeUnit; // ← perbaiki: gunakan TypeUnit (bukan UnitType)

class TypeunitRepository implements TypeunitRepositoryInterface
{
    public function all()
    {
        return TypeUnit::orderByDesc('id')->get();
    }

    public function datatable()
    {
        return TypeUnit::select(['id', 'name'])
            ->orderByDesc('id');
    }

    public function find($id)
    {
        return TypeUnit::findOrFail($id);
    }

    public function create(array $data)
    {
        return TypeUnit::create($data);
    }

    public function update($id, array $data)
    {
        $m = $this->find($id);
        $m->update($data);
        return $m;
    }

    public function delete($id)
    {
        $m = $this->find($id);
        return $m->delete();
    }
}
