<?php
namespace App\Repositories;

use App\Interfaces\FormRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Models\Form;
use App\Models\Role;
use App\Models\Status;
use PermissionHelper;

class FormRepository implements FormRepositoryInterface
{
    private $form;

    public function __construct(Form $form)
    {
        $this->form = $form;
    }

    public function all()
    {
        $isAdmin = PermissionHelper::hasAllAccess();

        $query = $this->form->orderBy("id", "desc");
        if (!$isAdmin) {
            $query->where("site_id", auth()->user()->location_id);
        }
        return $query;
    }

    public function datatable()
    {
        $isAdmin = PermissionHelper::hasAllAccess();

        $query = $this->form->orderBy("id", "desc");
        if (!$isAdmin) {
            $query->where("site_id", auth()->user()->location_id);
        }
        return $query;
    }

    public function find($id)
    {
        return $this->form->findOrFail($id);
    }

    public function findByUnit($id)
    {
        return $this->form->where('type_unit_id', $id)->get();
    }

    public function create(array $data)
    {
        return $this->form->create($data);
    }

    public function update($id, array $data)
    {
        $location = $this->find($id);
        $location->update($data);
        return $location;
    }

    public function delete($id)
    {
        $form = $this->form->find($id);
        return $form->delete();

    }
}
