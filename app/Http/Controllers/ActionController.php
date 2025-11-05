<?php

namespace App\Http\Controllers;

use App\Interfaces\ActionRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ActionController extends Controller
{
    private $action;

    public function __construct(ActionRepositoryInterface $action)
    {
        $this->action = $action;
    }

    public function index()
    {
        if (request()->ajax()) {
            // gunakan query builder supaya Yajra bisa server-side paginate
            return $this->datatable($this->action->datatable());
        }
        return view('master-data.action.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'base_url'    => 'required|string|max:100',
            'parent_menu' => 'required|string|max:100',
        ]);

        $this->action->create([
            'name'        => $request->name,
            'base_url'    => $request->base_url,
            'parent_menu' => $request->parent_menu,
        ]);

        return response()->json(['message' => 'Action berhasil ditambahkan.']);
    }

     public function update(Request $request, string $vendor, string $action_id)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'base_url'    => 'required|string|max:100',
            'parent_menu' => 'required|string|max:100',
        ]);

        $this->action->update($action_id, [
            'name'        => $request->name,
            'base_url'    => $request->base_url,
            'parent_menu' => $request->parent_menu,
        ]);

        return response()->json(['message' => 'Action berhasil diupdate.']);
    }

    public function destroy(string $vendor, string $action_id)
    {
        $this->action->delete($action_id);
        return response()->json(['message' => 'Action berhasil dihapus.']);
    }

    private function datatable($query)
    {
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn  = "<div class='d-flex gap-2'>";
                $btn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                           data-id="'.$row->id.'"
                           data-name="'.e($row->name).'"
                           data-base_url="'.e($row->base_url).'"
                           data-parent_name="'.e($row->parent_menu).'">
                           <i class="fa fa-pencil"></i></a>';
                $btn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                           data-id="'.$row->id.'">
                           <i class="fa fa-trash"></i></a>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
