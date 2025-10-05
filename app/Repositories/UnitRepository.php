<?php
namespace App\Repositories;

use App\Interfaces\UnitRepositoryInterface;
use App\Models\Unit;

class UnitRepository implements UnitRepositoryInterface
{
    protected $model;

    public function __construct(Unit $unit)
    {
        $this->model = $unit;
    }

    public function all()
    {
        $user = auth()->user();

        if ($user->role->role !== 'Admin') {
            return $this->model->where('location_id', $user->location_id)->orderBy('id', 'desc')->get();
        }

        return $this->model->orderBy('id', 'desc')->get();
    }
    public function datatableMonthly()
    {
        $user = auth()->user();

        if ($user->role->role !== 'Admin') {
            return $this->model->where('location_id', $user->location_id)->orderBy('id', 'desc')->get();
        }

        return $this->model->orderBy('id', 'desc');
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
        $unit = $this->find($id);
        $unit->update($data);
        return $unit;
    }

    public function delete($id)
    {
        $unit = $this->find($id);
        return $unit->delete();
    }

    public function datatable()
    {
        $user = auth()->user();

        if ($user->role->role !== 'Admin') {
            return $this->model->where('location_id', $user->location_id)->orderBy('id', 'desc');
        }

        return $this->model->orderBy('id', 'desc');
    }
}
