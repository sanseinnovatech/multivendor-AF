<?php
namespace App\Repositories;

use App\Models\Location;
use App\Interfaces\LocationRepositoryInterface;
use PermissionHelper;

class LocationRepository implements LocationRepositoryInterface
{
    protected $model;

    public function __construct(Location $location)
    {
        $this->model = $location;
    }

    public function forAll()
    {
        $user = auth()->user();

        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->get();
        }

        return $this->model->orderBy('id')->get();
    }

    public function all()
    {
        $user = auth()->user();

        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->get();
        }

        return $this->model->orderBy('id')->get();
    }

    public function locationForTranferPart()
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
        $location = $this->model->withTrashed()->find($id);
        $option = request()->option;
        if ($option == "delete") {
            return $location->delete();
        } else if ($option == "force-delete") {
            return $location->forceDelete();
        } else if ($option == "restore") {
            return $location->restore();
        }
    }

    public function datatable()
    {
        $user = auth()->user();

        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->orderBy('id', 'desc');
        }

        return $this->model->query()
            // ->orderBy('id', 'asc')
        ;
    }
    public function datatableTrash()
    {
        $user = auth()->user();

        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->orderBy('id', 'desc');
        }

        return $this->model->onlyTrashed()
            // ->orderBy('id', 'asc')
        ;
    }
}
