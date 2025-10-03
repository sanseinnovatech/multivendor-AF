<?php
namespace App\Repositories;

use App\Interfaces\FormRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Models\Form;
use App\Models\Role;
use App\Models\Status;

class FormRepository implements FormRepositoryInterface
{
    private $form;

    public function __construct(Form $form)
    {
        $this->form = $form;
    }

    public function all()
    {
        return $this->form->orderBy("id", "desc")->get();
    }
    
    public function datatable()
    {
        return $this->form->orderBy("id", "desc");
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