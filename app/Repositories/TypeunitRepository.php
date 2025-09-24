<?php
namespace App\Repositories;

use App\Interfaces\TypeunitRepositoryInterface;
use App\Models\Oil;
use App\Models\UnitType;
class TypeunitRepository implements TypeunitRepositoryInterface

{
    protected $model;

    public function __construct(UnitType $unit_type)
    {
        $this->model = $unit_type;
    }

    public function all()
    {
        return $this->model->orderBy('id', 'desc')->get();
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
        $location = $this->find($id);
        $location->update($data);
        return $location;
    }

    public function delete($id)
    {
        $location = $this->find($id);
        return $location->delete();
    }
}
