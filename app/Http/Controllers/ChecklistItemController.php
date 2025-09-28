<?php

namespace App\Http\Controllers;


use App\Models\FormItem;
use Illuminate\Http\Request;
use PermissionHelper;

class ChecklistItemController extends Controller
{


    public function __construct()
    {
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'form_section_id' => 'required',
        ]);

        FormItem::create([
            "name" => $request->name,
            "form_section_id" => $request->form_section_id,
        ]);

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
        return view("checklist.detail", compact("form", "canCreate", "canDelete", "canUpdate"));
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
