<?php

namespace App\Http\Controllers;

use App\Interfaces\ActionRoleRepositoryInterface;
use App\Interfaces\FormRepositoryInterface;
use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Interfaces\TypeunitRepositoryInterface;
use App\Models\Action;
use App\Models\Status;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Form;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class ChecklistController extends Controller
{
    protected $form;
    protected $typeUnit;
    protected $status;

    public function __construct(
        FormRepositoryInterface $form,
        TypeunitRepositoryInterface $typeUnit,
        StatusRepositoryInterface $StatusRepositoryInterface,
    ) {
        $this->form = $form;
        $this->typeUnit = $typeUnit;
        $this->status = $StatusRepositoryInterface;
    }

    public function index()
    {
        $canCreate = PermissionHelper::hasPermission("checklist")->create;
        $typeUnit = $this->typeUnit->all();
        $form = $this->form->datatable();
        if (request()->ajax()) {
            return $this->datatable($form);
        }
        return view("checklist.index", compact("typeUnit", "canCreate"));
    }

    // api
    public function getByType($id)
    {
        $data = $this->form->findByUnit($id);
        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // kompatibel: kalau form lama kirim location_id, map ke site_id
    if ($request->filled('location_id') && !$request->filled('site_id')) {
        $request->merge(['site_id' => $request->input('location_id')]);
    }

    $request->validate([
        'title'     => 'required|string|max:20',
        'type_unit' => 'required|integer|exists:type_units,id',
        'note'      => 'nullable|string',
        'site_id'   => ['nullable','integer', Rule::exists('tenant.locations','id')],
    ]);

    // fallback berlapis biar site_id pasti ada
    $siteId = $request->input('site_id')
        ?? (auth()->user()->site_id ?? auth()->user()->location_id ?? null)
        ?? DB::connection('tenant')->table('locations')->value('id');

    if (!$siteId) {
        return response()->json([
            'message' => 'Lokasi/Site tidak ditemukan. Set site pada user atau pilih site di form.',
            'errors'  => ['site_id' => ['Site harus diisi.']]
        ], 422);
    }

    $this->form->create([
        'title'        => $request->input('title'),
        'type_unit_id' => (int) $request->input('type_unit'),
        'note'         => $request->input('note'),
        'site_id'      => (int) $siteId,       // ⬅️ PENTING: pakai site_id
        'user_id'      => auth()->id(),
    ]);

    return response()->json(['message' => 'Data checklist berhasil ditambahkan.']);
}

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $vendor, $checklist) // param kedua = {vendor}, ketiga = {checklist}
{
    Log::info('[CHECKLIST_UPDATE_IN]', [
        'vendor'    => $vendor,
        'checklist' => $checklist,
        'tenant_db' => config('database.connections.tenant.database'),
    ]);

    $request->validate([
        'title'     => 'required|string|max:20',
        'type_unit' => 'required|integer|exists:type_units,id',
        'note'      => 'nullable|string',
        'site_id'   => ['nullable','integer', Rule::exists('tenant.locations','id')], // kalau pakai site_id
        // atau pakai location_id kalau kolommu location_id
    ]);

    // Ambil record di koneksi tenant
    $form = Form::on('tenant')->find($checklist); // aman: tidak melempar exception
    if (!$form) {
        Log::warning('[CHECKLIST_UPDATE_404]', ['id' => $checklist]);
        return response()->json(['message' => 'Checklist tidak ditemukan.'], 404);
    }

    // isi kolom site/location sesuai skema mu
    $payload = [
        'title'        => $request->input('title'),
        'type_unit_id' => (int) $request->input('type_unit'),
        'note'         => $request->input('note'),
    ];
    if ($request->filled('site_id'))      $payload['site_id']      = (int) $request->input('site_id');
    if ($request->filled('location_id'))  $payload['location_id']  = (int) $request->input('location_id');

    $form->update($payload);

    Log::info('[CHECKLIST_UPDATE_OK]', ['id' => $form->id]);
    return response()->json(['message' => 'Data checklist berhasil diupdate.']);
}
    /**
     * Remove the specified resource from storage.
     */
   // ChecklistController.php
public function destroy(string $vendor, $checklist)
{
    $form = \App\Models\Form::on('tenant')->find($checklist);
    if (!$form) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    try {
        DB::connection('tenant')->transaction(function () use ($form) {
            // ====== HAPUS ANAK SECTIONS -> ITEMS (kalau ada) ======
            if (DB::connection('tenant')->getSchemaBuilder()->hasTable('checklist_sections')) {
                $sectionIds = DB::connection('tenant')
                    ->table('checklist_sections')
                    ->where('form_id', $form->id)
                    ->pluck('id');

                if ($sectionIds->count() && DB::connection('tenant')->getSchemaBuilder()->hasTable('checklist_items')) {
                    DB::connection('tenant')->table('checklist_items')
                        ->whereIn('section_id', $sectionIds)->delete();
                }

                DB::connection('tenant')->table('checklist_sections')
                    ->where('form_id', $form->id)->delete();
            }

            // ====== HAPUS DAILIES (jika memang ada tabelnya) ======
            if (DB::connection('tenant')->getSchemaBuilder()->hasTable('dailies')) {
                // kalau ada tabel detailnya, hapus dulu
                if (DB::connection('tenant')->getSchemaBuilder()->hasTable('daily_details')) {
                    $dailyIds = DB::connection('tenant')->table('dailies')
                        ->where('form_id', $form->id)->pluck('id');

                    if ($dailyIds->count()) {
                        DB::connection('tenant')->table('daily_details')
                          ->whereIn('daily_id', $dailyIds)->delete();
                    }
                }

                DB::connection('tenant')->table('dailies')
                    ->where('form_id', $form->id)->delete();
            }

            // ====== HAPUS MONTHLY (jika ada) ======
            if (DB::connection('tenant')->getSchemaBuilder()->hasTable('monthly_reports')) {
                DB::connection('tenant')->table('monthly_reports')
                    ->where('form_id', $form->id)->delete();
            }

            // TERAKHIR: hapus induk
            $form->delete();
        });

        return response()->json(['message' => 'Checklist berhasil dihapus.'], 200);

    } catch (\Throwable $e) {
        // 1451/1452 FK constraint
        if (str_contains($e->getMessage(), '1451') || str_contains($e->getMessage(), '1452')) {
            return response()->json(['message' => 'Gagal menghapus data (masih direferensikan).'], 409);
        }
        return response()->json(['message' => 'Terjadi kesalahan.'], 500);
    }
}
public function show(string $vendor, $checklist) {            // ⬅️ penting
    $form = \App\Models\Form::on('tenant')->findOrFail($checklist);
    $canCreate = PermissionHelper::hasPermission("checklist-sections")->create;
    $canUpdate = PermissionHelper::hasPermission("checklist-sections")->update;
    $canDelete = PermissionHelper::hasPermission("checklist-sections")->delete;
    $status = $this->status->all();
    return view("checklist.detail", compact("form","canCreate","canDelete","canUpdate","status"));
}

public function datatable($data)
{
    return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('title', function ($row) {
            $canEdit = PermissionHelper::hasPermission("checklist")->update;

            // ✅ SERTAKAN vendor di URL
            $url = route('checklist.show', [
                'vendor'    => request()->route('vendor'),
                'checklist' => $row->id,
            ]);

            if ($canEdit) {
                return '<a href="'.$url.'" class="text-primary fw-semibold">'.e($row->title).'</a>';
            }

            return '<span>'.e($row->title).'</span>';
        })
        ->addColumn('action', function ($row) {
            $canEdit   = PermissionHelper::hasPermission("checklist")->update;
            $canDelete = PermissionHelper::hasPermission("checklist")->delete;

            if (!$canEdit && !$canDelete) {
                return "<span class='text-muted fst-italic'>Only View</span>";
            }

            $detailUrl = route('checklist.show', [
                'vendor'    => request()->route('vendor'),
                'checklist' => $row->id,
            ]);

            $actionBtn  = "<div class='d-flex gap-2'>";
            $actionBtn .= '<a href="'.$detailUrl.'" data-id="'.$row->id.'" class="detail btn btn-primary btn-sm">
                             <i class="fa fa-eye"></i>
                           </a>';

            if (request()->option == "active") {
                $actionBtn .= '<a href="javascript:void(0)" data-id="'.$row->id.'"
                                  data-title="'.e($row->title).'"
                                  data-note="'.e($row->note).'"
                                  data-type_unit="'.e($row->type_unit_id).'"
                                  class="edit btn btn-warning btn-sm">
                                  <i class="fa fa-pencil"></i>
                               </a>';
            }

            $actionBtn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm">
                             <i class="fa fa-trash"></i>
                           </a>';

            $actionBtn .= "</div>";
            return $actionBtn;
        })
        ->addColumn("type_unit", fn($qr) => $qr->typeUnit->name)
        ->filterColumn('type_unit', fn($q,$kw)=>$q->whereHas('typeUnit', fn($qq)=>$qq->where('name','like',"%{$kw}%")))
        ->orderColumn('type_unit', function ($query, $order) {
            $query->join('type_units', 'type_units.id', '=', 'forms.type_unit_id')
                  ->orderBy('type_units.name', $order);
        })
        ->rawColumns(['action', 'title'])
        ->make(true);
}
}
