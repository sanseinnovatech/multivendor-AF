<?php
namespace App\Repositories;

use App\Models\Location;
use App\Interfaces\LocationRepositoryInterface;
use PermissionHelper;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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

    /** Soft delete (hanya record aktif) */
    public function delete($id)
    {
        $location = $this->model->find($id);
        if (!$location) {
            throw new ModelNotFoundException("Location id={$id} not found");
        }
        return $location->delete();
    }

    /** Restore (hanya record di-trash) */
    public function restore($id)
    {
        $location = $this->model->onlyTrashed()->find($id);
        if (!$location) {
            throw new ModelNotFoundException("Trashed location id={$id} not found");
        }
        return $location->restore();
    }

    /** Hard delete (aktif/trashed) */
    public function forceDelete($id)
    {
        $location = $this->model->withTrashed()->find($id);
        if (!$location) {
            throw new ModelNotFoundException("Location id={$id} not found");
        }
        return $location->forceDelete();
    }

    public function datatable()
    {
        $user = auth()->user();
        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->orderBy('id', 'desc');
        }
        return $this->model->query();
    }

    public function datatableTrash()
    {
        $user = auth()->user();
        if (!PermissionHelper::hasAllAccess()) {
            return $this->model->where('id', $user->location_id)->orderBy('id', 'desc');
        }
        return $this->model->onlyTrashed();
    }
}
