<?php
namespace App\Repositories;

use App\Interfaces\ActionRepositoryInterface;
use App\Models\Action;

class ActionRepository implements ActionRepositoryInterface
{
    private $action;

    public function __construct(Action $action)
    {
        $this->action = $action;
    }

    /** Untuk dropdown, export, dll */
    public function all()
    {
        return $this->action->orderByDesc('actions.id')->get();
    }

    /** Khusus DataTables -> kembalikan Query Builder/Eloquent Builder */
    public function datatable()
    {
        return $this->action
            ->select(['actions.id','actions.name','actions.base_url','actions.parent_menu'])
            ->orderByDesc('actions.id');
    }

    public function find($id)
    {
        return $this->action->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->action->create($data);
    }

    public function update($id, array $data)
    {
        $action = $this->find($id);
        $action->update($data);
        return $action;
    }

    public function delete($id)
    {
        $action = $this->find($id);
        return $action->delete();
    }
}
