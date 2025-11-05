<?php

namespace App\Http\Controllers;

use App\Interfaces\SwpRepositoryInterface;
use Illuminate\Http\Request;
use PermissionHelper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class SwpController extends Controller
{
    protected $swp;
    public function __construct(SwpRepositoryInterface $swp) { $this->swp = $swp; }

    public function index(string $vendor) // ✅ terima $vendor
    {
        $canCreate = PermissionHelper::hasPermission("swp")->create;
        $swp = $this->swp->datatable();

        if (request()->ajax()) {
            return $this->datatable($swp);
        }
        return view("swp.index", compact("swp", "canCreate"));
    }

    public function store(Request $request, string $vendor) // ✅
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|mimes:pdf|max:2048',
        ]);

        $swp = $this->swp->create(['title' => $validated['title'], 'file' => '']);

        if ($request->hasFile('file')) {
            $safeTitle = Str::slug($validated['title']);
            $filePath  = $request->file('file')->storeAs("SWP/{$swp->id}", "{$safeTitle}.pdf", 'public');
            $swp->update(['file' => $filePath]);
        }

        return response()->json(['message' => 'SWP berhasil ditambahkan.']);
    }

    public function show(string $vendor, string $id) // ✅
    {
        $swp = $this->swp->find($id);
        if (!$swp->file || !Storage::disk('public')->exists($swp->file)) {
            abort(404, 'File tidak ditemukan');
        }
        return response()->file(Storage::disk('public')->path($swp->file));
    }

    public function update(Request $request, string $vendor, string $id) // ✅
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'nullable|mimes:pdf|max:2048',
        ]);

        $swp = $this->swp->find($id);

        $updateData = ['title' => $validated['title']];

        if ($request->hasFile('file')) {
            if ($swp->file && Storage::disk('public')->exists($swp->file)) {
                Storage::disk('public')->delete($swp->file);
            }
            $safeTitle = Str::slug($validated['title']);
            $filePath  = $request->file('file')->storeAs("SWP/{$swp->id}", "{$safeTitle}.pdf", 'public');
            $updateData['file'] = $filePath;
        }

        $swp->update($updateData);

        return response()->json(['message' => 'SWP berhasil diperbarui.']);
    }

    public function destroy(string $vendor, string $id) // ✅
    {
        $swp = $this->swp->find($id);
        if (!empty($swp->file) && Storage::disk('public')->exists($swp->file)) {
            Storage::disk('public')->delete($swp->file);
        }
        $this->swp->delete($id);
        return response()->json(['message' => 'SWP berhasil dihapus.']);
    }

    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $canEdit   = PermissionHelper::hasPermission("swp")->update;
                $canDelete = PermissionHelper::hasPermission("swp")->delete;
                $vendor    = request()->route('vendor');

                $btn  = "<div class='d-flex gap-2'>";
                $btn .= '<a href="'.route('swp.show', ['vendor'=>$vendor, 'swp'=>$row->id]).'"
                           target="_blank" class="btn btn-info btn-sm">
                           <i class="fa fa-print"></i></a>';

                if ($canEdit && request()->option == "active") {
                    $btn .= '<a href="javascript:void(0)" class="edit btn btn-warning btn-sm"
                               data-id="'.e($row->id).'"
                               data-title="'.e($row->title).'">
                               <i class="fa fa-pencil"></i></a>';
                }
                if ($canDelete) {
                    $btn .= '<a href="javascript:void(0)" class="delete btn btn-danger btn-sm"
                               data-id="'.e($row->id).'">
                               <i class="fa fa-trash"></i></a>';
                }
                $btn .= "</div>";
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
