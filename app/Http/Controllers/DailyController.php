<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Interfaces\DailyRepositoryInterface;
use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\ShiftRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Interfaces\UnitRepositoryInterface;
use App\Models\Daily;
use App\Models\DetailDaily;
use App\Models\Location;
use App\Models\Shift;
use App\Models\Unit;
use App\Models\Form;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;

class DailyController extends Controller
{
    protected $shift;
    protected $unit;
    protected $status;
    protected $location;
    protected $daily;

    public function __construct(
        ShiftRepositoryInterface    $shift,
        StatusRepositoryInterface   $status,
        UnitRepositoryInterface     $unit,
        LocationRepositoryInterface $location,
        DailyRepositoryInterface    $daily
    ) {
        $this->shift    = $shift;
        $this->unit     = $unit;
        $this->status   = $status;
        $this->location = $location;
        $this->daily    = $daily;
    }

    /* =========================
     * Helper: samakan nama folder
     * ========================= */
    private function folderize(string $name): string
    {
        // Ubah semua non-alfanumerik menjadi underscore, rapikan, trim
        $slug = preg_replace('/[^\pL\pN]+/u', '_', $name);
        $slug = preg_replace('/_+/', '_', $slug);
        return trim($slug, '_');
    }

    /* =========================
     * INDEX + datatable serverSide
     * ========================= */
    public function index()
    {
        $canCreate = \PermissionHelper::hasPermission("daily-report")->create ?? false;

        $shift    = $this->shift->all();
        $location = $this->location->all();
        $unit     = $this->unit->all();

        $sitesId = request('location_id');
        $shiftId = request('shift_id');
        $date    = request('tanggal');

        $dailyQ = $this->daily->datatable($sitesId, $shiftId, $date);

        if (request()->ajax()) {
            return $this->datatable($dailyQ);
        }

        return view('daily.index', compact('shift','unit','location','canCreate'));
    }

    /* =========================
     * AJAX: daftar form by unit
     * route: {vendor}/daily-report/forms-by-unit/{unit}
     * ========================= */
    public function formsByUnit(string $vendor, int $unit)
    {
        $u = Unit::with('unittype')->find($unit);
        if (!$u) {
            return response()->json(['message' => 'Unit tidak ditemukan'], 404);
        }

        $forms = Form::where('type_unit_id', $u->type_id)
            ->orderBy('title')
            ->get(['id','title']);

        return response()->json([
            'unit_id'      => $u->id,
            'type_unit_id' => $u->type_id,
            'forms'        => $forms,
        ]);
    }

    /* =========================
     * STORE
     * ========================= */
   public function store(Request $request)
{
    $request->validate([
        'shift_id' => 'required',
        'unit_id'  => 'required',
        'form_id'  => 'required',
    ]);

    try {
        $u = $this->unit->find($request->unit_id);
        if (!$u) {
            return response()->json([
                'status'  => 2,
                'message' => 'Unit tidak ditemukan.'
            ], 404);
        }

        $loc = $this->location->find($u->location_id);
        $sh  = $this->shift->find($request->shift_id);

        $exists = Daily::with('shift','unit')
            ->where('form_id',     $request->form_id)
            ->where('shift_id',    $request->shift_id)
            ->where('location_id', $u->location_id)
            ->where('unit_id',     $u->id)
            ->whereDay('date',  now()->day)
            ->whereMonth('date', now()->month)
            ->whereYear('date',  now()->year)
            ->first();

        if ($exists) {
            return response()->json([
                'status'  => 2,
                'message' => "Mohon maaf, Shift-{$exists->shift->name}, Unit {$exists->unit->unit_code} sudah melakukan Checklist Harian."
            ]);
        }

        $code_report = 'do_'.now()->format('Ymd')
            .'_'.$loc->name
            .'_'.$u->unit_code
            .'_'.$sh->name
            .'_'.str_replace(' ','_', auth()->user()->name);

        $daily = $this->daily->create([
            'form_id'      => $request->form_id,
            'user_id'      => auth()->id(),
            'shift_id'     => $request->shift_id,
            'location_id'  => $u->location_id,
            'unit_id'      => $request->unit_id,
            'code_report'  => $code_report,
            'date'         => now(),
            'status_daily' => 'pending',
            'created_at'   => now(),
        ]);

        $vendor = request()->route('vendor');

        return response()->json([
            'status'   => 1,
            'message'  => 'Data daily berhasil ditambahkan.',
            'redirect' => route('daily-report.edit', [
                'vendor'       => $vendor,
                'daily_report' => $daily->id,
            ]),
        ]); // <-- penting: titik koma

    } catch (\Throwable $th) {
        return response()->json([
            'status'  => 2,
            'message' => 'Data daily gagal ditambahkan. '.$th->getMessage()
        ], 500);
    }
}


    /* =========================
     * SHOW → download/preview satu PDF
     * route: {vendor}/daily-report/{daily_report}
     * ========================= */
  public function show(string $vendor, int $daily_report)
{
    \Log::info('daily-report.show', [
        'vendor' => $vendor,
        'id'     => $daily_report,
        'conn'   => \DB::connection()->getName(),
        'db'     => \DB::connection()->getDatabaseName(),
    ]);

    try {
        $daily = \App\Models\Daily::on('tenant')
            ->with(['location','shift','unit','form.sections.items','detail'])
            ->findOrFail($daily_report);

        // Bangun path konsisten
        [$folder, $filePath, $fileName] = $this->buildPdfPath($daily);

        if (!\File::exists($filePath)) {
            // Kalau file belum ada → buatkan dulu dari template yang sama
            if (!\File::exists($folder)) {
                \File::makeDirectory($folder, 0777, true, true);
            }

            $statusAll  = $this->status->all();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('daily.pdf.index', [
                'daily'      => $daily,
                'unit'       => $daily->unit,
                'location'   => $daily->location,
                'shift'      => $daily->shift,
                'daily_item' => $daily->detail()->latest()->get(),
                'status'     => $statusAll,
                'user'       => auth()->user(),
            ]);
            $pdf->save($filePath);
        }

        if (ob_get_level()) { ob_end_clean(); }
        $isPreview = request('isPreview');
        return $isPreview ? response()->file($filePath) : response()->download($filePath);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return back()->with('error', 'Data Daily tidak ditemukan di DB tenant ini (ID: '.$daily_report.').');
    } catch (\Throwable $th) {
        return back()->with('error', 'Gagal menyiapkan PDF: '.$th->getMessage());
    }
}

// Tambah di dalam class DailyController, di bawah method folderize()
private function buildPdfPath(\App\Models\Daily $daily): array
{
    $when        = \Carbon\Carbon::parse($daily->date);
    $year        = $when->format('Y');
    $month       = $when->format('m');
    $locationDir = $this->folderize($daily->location->name);
    $shiftDir    = $this->folderize($daily->shift->name);
    $fileName    = "{$daily->code_report}.pdf";
    $folder      = public_path("PDF_PMM/{$year}/{$month}/{$locationDir}/{$shiftDir}");
    $filePath    = "{$folder}/{$fileName}";

    return [$folder, $filePath, $fileName, $year, $month];
}

    /* =========================
     * ZIP & download semua PDF per filter
     * route: POST {vendor}/daily-report/download-all
     * ========================= */
    public function downloadAll(Request $request)
    {
        try {
            $siteId     = $request->input('site_id');
            $shiftId    = $request->input('shift_id');
            $tanggalStr = $request->input('tanggal');

            if (!$siteId || $siteId === 'all' || !$shiftId || $shiftId === 'all') {
                return response()->json(['error' => 'Parameter site dan shift wajib diisi!'], 422);
            }

            $tanggal  = $tanggalStr ? Carbon::parse($tanggalStr) : now();
            $location = Location::find($siteId);
            $shift    = Shift::find($shiftId);

            if (!$location || !$shift) {
                return response()->json(['error' => 'Site atau Shift tidak valid.'], 404);
            }

            $year         = $tanggal->format('Y');
            $month        = $tanggal->format('m');
            $locationDir  = $this->folderize($location->name);
            $shiftDir     = $this->folderize($shift->name);

            $folderPath   = public_path("PDF_PMM/{$year}/{$month}/{$locationDir}/{$shiftDir}");

            if (!File::exists($folderPath)) {
                Log::warning('Folder ZIP tidak ada', ['folder' => $folderPath]);
                return response()->json(['error' => "Folder tidak ditemukan: {$folderPath}"], 404);
            }

            $files = collect(File::files($folderPath))
                ->filter(fn($f) => strtolower($f->getExtension()) === 'pdf')
                ->values();

            if ($files->isEmpty()) {
                return response()->json(['error' => 'Tidak ada file PDF ditemukan di folder tersebut.'], 404);
            }

            $zipFileName = "do_".$tanggal->toDateString()."_{$locationDir}_{$shiftDir}.zip";
            $zipPath     = storage_path("app/public/{$zipFileName}");

            if (File::exists($zipPath)) {
                File::delete($zipPath);
            }

            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                return response()->json(['error' => 'Gagal membuat file ZIP.'], 500);
            }

            foreach ($files as $f) {
                $zip->addFile($f->getPathname(), $f->getFilename());
            }
            $zip->close();

            return response()
                ->download($zipPath, $zipFileName, ['Content-Type' => 'application/zip'])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $th) {
            Log::error('downloadAll error', [
                'message' => $th->getMessage(),
                'trace'   => $th->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Terjadi kesalahan: '.$th->getMessage()], 500);
        }
    }

    /* =========================
     * EDIT
     * ========================= */
    public function edit(string $vendor, int $id)
{
    $daily = \App\Models\Daily::on('tenant')
        ->with('form.sections','form.sections.items','detail')
        ->findOrFail($id);

    $status = $this->status->all();
    return view('daily.edit', compact('daily','status'));
}

    /* =========================
     * UPDATE → generate & simpan PDF
     * ========================= */
    public function update(Request $request, string $vendor, int $id)
{
    $formsItemsId = $request->input('forms_items_id', []);

    // pastikan ambil dari koneksi tenant dan lengkap relasinya
    $daily    = \App\Models\Daily::on('tenant')->with(['location','shift','unit'])->findOrFail($id);
    $location = $daily->location;
    $shift    = $daily->shift;
    $unit     = $daily->unit;

    foreach ($formsItemsId as $index => $fiList) {
        foreach ((array)$fiList as $i => $fi) {
            \App\Models\DetailDaily::on('tenant')->create([
                'dailies_id'   => $daily->id,
                'form_item_id' => $fi,
                'status_id'    => $request->input("status.$index.$i"),
                'note'         => $request->input("catatan.$index.$i"),
                'unit_id'      => $daily->unit_id,
            ]);
        }
    }
    $this->daily->update($daily->id, ['comment' => $request->input('downtime_note')]);

    // reload detail buat PDF
    $daily->load(['form.sections.items', 'detail']);
    $daily_item = \App\Models\DetailDaily::on('tenant')->where('dailies_id', $daily->id)->latest()->get();
    $statusAll  = $this->status->all();

    // gunakan PATH berbasis daily->date (BUKAN now())
    [$folderPath, $filePath] = $this->buildPdfPath($daily);

    if (!\File::exists($folderPath)) {
        \File::makeDirectory($folderPath, 0777, true, true);
    }

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('daily.pdf.index', [
        'daily'      => $daily,
        'unit'       => $unit,
        'location'   => $location,
        'shift'      => $shift,
        'daily_item' => $daily_item,
        'status'     => $statusAll,
        'user'       => auth()->user(),
    ]);
    $pdf->save($filePath);

    $daily->update(['status_daily' => 'completed']);

    return redirect()
        ->route('daily-report.index', ['vendor'=>$vendor])
        ->with('success', 'Daily Checklist Tersimpan');
}


    /* =========================
     * DESTROY
     * ========================= */
public function destroy(string $vendor, int $id)
{
    try {
        // Ambil data dari koneksi tenant
        $daily = \App\Models\Daily::on('tenant')->findOrFail($id);

        // Jika punya child, pertimbangkan cascade/soft delete
        // Hapus detailnya dulu agar tidak kena FK constraint
        \App\Models\DetailDaily::on('tenant')
            ->where('dailies_id', $daily->id)
            ->delete();

        $daily->delete();

        return response()->json([
            'success' => true,
            'message' => 'Daily report berhasil dihapus!'
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan atau bukan milik tenant aktif.'
        ], 404);

    } catch (\Illuminate\Database\QueryException $e) {
        // 23000: pelanggaran FK, dll.
        if ($e->getCode() === '23000') {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: data masih direferensikan entitas lain.'
            ], 400);
        }

        return response()->json([
            'success' => false,
            'message' => 'Query error: '.$e->getMessage()
        ], 500);

    } catch (\Throwable $th) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: '.$th->getMessage()
        ], 500);
    }
}


    /* =========================
     * DATATABLE ADAPTER
     * ========================= */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('vehicle', fn($i) => $i->unit->unit_code.' - '.$i->unit->unittype->name)
            ->addColumn('Checklist', fn($i) => $i->form->title)
            ->addColumn('user',     fn($i) => $i->user->name ?? '-')
            ->addColumn('location', fn($i) => $i->location->name ?? '-')
            ->addColumn('shift',    fn($i) => $i->shift->name ?? '-')
            ->addColumn('rusak_count', function ($i) {
                return $i->detail()->whereHas('status', fn($q) => $q->where('name','like','%rusak%'))->count();
            })
            ->addColumn('status_checklist', function ($i) {
                $count = $i->detail()->whereHas('status', fn($q) => $q->where('name','like','%rusak%'))->count();
                return $count > 0
                    ? '<span class="badge bg-danger">Item Rusak</span>'
                    : '<span class="badge bg-primary">Tidak Ada Yang Rusak</span>';
            })
            ->addColumn('action', function ($row) {
                $canDelete = \PermissionHelper::hasPermission("daily-report")->delete ?? false;
                $btn  = "<div class='d-flex gap-2'>";
                $btn .= "<a href='javascript:void(0)' data-id='{$row->id}' class='pdf btn btn-info btn-sm'><i class='fa fa-print'></i></a>";
                if ($canDelete) {
                    $btn .= "<a href='javascript:void(0)' data-id='{$row->id}' class='delete btn btn-danger btn-sm'><i class='fa fa-trash'></i></a>";
                }
                $btn .= "</div>";
                return $btn;
            })
            ->orderColumn('vehicle', function ($q, $order) {
                $q->join('units','units.id','=','dailies.unit_id')->orderBy('units.unit_code', $order);
            })
            ->orderColumn('checklist', function ($q, $order) {
                $q->join('forms','forms.id','=','dailies.form_id')->orderBy('forms.title', $order);
            })
            ->orderColumn('user', function ($q, $order) {
                $q->join('users','users.id','=','dailies.user_id')->orderBy('users.name', $order);
            })
            ->orderColumn('location', function ($q, $order) {
                $q->join('locations','locations.id','=','dailies.location_id')->orderBy('locations.name', $order);
            })
            ->orderColumn('shift', function ($q, $order) {
                $q->join('shifts','shifts.id','=','dailies.shift_id')->orderBy('shifts.name', $order);
            })
            ->filterColumn('vehicle', function ($q, $kw) {
                $q->whereHas('unit', function ($u) use ($kw) {
                    $u->where('unit_code','like',"%{$kw}%")
                      ->orWhereHas('unittype', fn($t) => $t->where('name','like',"%{$kw}%"));
                });
            })
            ->filterColumn('checklist', fn($q, $kw) => $q->whereHas('form', fn($f) => $f->where('title','like',"%{$kw}%")))
            ->filterColumn('user',      fn($q, $kw) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$kw}%")))
            ->filterColumn('location',  fn($q, $kw) => $q->whereHas('location', fn($l) => $l->where('name','like',"%{$kw}%")))
            ->filterColumn('shift',     fn($q, $kw) => $q->whereHas('shift', fn($s) => $s->where('name','like',"%{$kw}%")))
            ->rawColumns(['action','status_checklist'])
            ->make(true);
    }
}
