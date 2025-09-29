<?php

namespace App\Http\Controllers;


use App\Models\FormItem;
use Illuminate\Http\Request;
use PermissionHelper;
use App\Interfaces\StatusRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ChecklistItemController extends Controller
{

    private $status;

    public function __construct(
        StatusRepositoryInterface $StatusRepositoryInterface,
    )
    {
        $this->status = $StatusRepositoryInterface;
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'form_section_id' => 'required',
        ]);

        $formItem = FormItem::create([
            "name" => $request->name,
            "form_section_id" => $request->form_section_id,
        ]);

        
        if ($request->has('status')) {
            foreach ($request->status as $statusId) {
                DB::table('form_item_statuses')->insert([
                    'form_item_id' => $formItem->id,
                    'status_id' => $statusId,
                    'created_at' => now(),
                ]);
            }
        }

        return response()->json(['message' => 'Checklist item berhasil ditambahkan.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $form = FormItem::find($id);
        $canCreate = PermissionHelper::hasPermission("checklist-sections")->create;
        $canUpdate = PermissionHelper::hasPermission("checklist-sections")->update;
        $canDelete = PermissionHelper::hasPermission("checklist-sections")->delete;
        $status = $this->status->all();
        
        return view("checklist.detail", compact("form", "canCreate", "canDelete", "canUpdate", "status"));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'form_section_id' => 'required',
        ]);

        FormItem::findOrFail($id)->update([
            "name" => $request->name,
            "form_section_id" => $request->form_section_id,
        ]);

        return response()->json(['message' => 'Checklist item berhasil diupdate.']);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        FormItem::find($id)->delete();
        return response()->json(data: ['message' => 'Checklist item berhasil dihapus.']);
    }


}