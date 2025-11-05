<?php

namespace App\Http\Controllers;

use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\StbmRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PermissionHelper;
use Yajra\DataTables\Facades\DataTables;

class StbmController extends Controller
{
    protected $stbm;
    protected $location;

    public function __construct(StbmRepositoryInterface $stbm, LocationRepositoryInterface $locationRepository)
    {
        $this->stbm     = $stbm;
        $this->location = $locationRepository;
    }

    /** LIST */
    public function index(string $vendor)
    {
        $canCreate = PermissionHelper::hasPermission("stbm")->create;
        $query     = $this->stbm->datatable();   // Query Builder (bukan ->get())
        $location  = $this->location->all();

        if (request()->ajax()) {
            return $this->datatable($query);
        }

        return view("stbm.index", compact("canCreate","location"));
    }

    /** CREATE (Idempotent) */
    public function store(Request $request, string $vendor)
    {
        $validated = Validator::make($request->all(), [
            'name'          => 'required|string|max:100',
            'location_id'   => 'required|integer|exists:locations,id',
            'date'          => 'required|date',
            'topic'         => 'required|string|max:255',
            'description'   => 'required|string',
            'images.*'      => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'participant'   => 'nullable|array',
            'participant.*' => 'nullable|string|max:100',
        ])->after(function ($validator) use ($request) {
            $parts = collect($request->participant ?? [])->filter(fn($p) => trim((string)$p) !== '');
            $hasImages = $request->hasFile('images');

            if ($parts->count() < 1) {
                $validator->errors()->add('participant[0]', 'Minimal 1 peserta harus diisi.');
            }
            if (!$hasImages) {
                $validator->errors()->add('images[0]', 'Minimal 1 dokumentasi harus diisi.');
            }
        })->validate();

        // ==== Server-side idempotency anti-dobel ====
        $idemKey = $request->header('Idempotency-Key') ?: $this->makeFingerprint($request);
        $cacheKey = 'stbm_idem_' . sha1($idemKey);

        // jika add() mengembalikan false, berarti key sudah pernah dipakai dalam 3 menit terakhir
        if (!Cache::add($cacheKey, true, now()->addMinutes(3))) {
            return response()->json([
                'message' => 'Duplikat submit terdeteksi. Muat ulang tabel untuk melihat hasil.',
            ], 409);
        }

        // ==== Cegah duplikasi persis berdasarkan kombinasi kunci bisnis ====
        $exists = DB::connection('tenant')
            ->table('stbm')
            ->where('user_id', auth('web')->id())
            ->where('location_id', $request->integer('location_id'))
            ->whereDate('date', Carbon::parse($request->input('date'))->toDateString())
            ->where('topic', $request->input('topic'))
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Data dengan kombinasi user/lokasi/tanggal/topik sudah ada. Tidak dibuat ulang.',
            ], 200);
        }

        DB::connection('tenant')->beginTransaction();
        try {
            // Repo kamu seharusnya handle penyimpanan participants & images.
            // Jika repo belum idempotent, setidaknya block di atas mencegah dobel.
            $this->stbm->create($request->all());

            DB::connection('tenant')->commit();
            return response()->json(["message" => "TBM berhasil ditambahkan"], 200);
        } catch (\Throwable $th) {
            DB::connection('tenant')->rollBack();
            Log::error('STBM store error: '.$th->getMessage(), ['trace' => $th->getTraceAsString()]);

            // Lepaskan key idempotency agar user bisa coba lagi setelah error server
            Cache::forget($cacheKey);

            return response()->json(["message" => "Stbm gagal ditambahkan"], 500);
        }
    }

    /** SHOW (dipanggil GET /{vendor}/stbm/{id}) */
    public function show(string $vendor, $id)
    {
        try {
            $stbm = $this->stbm->find($id);
            return response()->json($stbm, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(["message" => "Data tidak ditemukan"], 404);
        } catch (\Throwable $th) {
            Log::error('STBM show error: '.$th->getMessage(), ['id'=>$id]);
            return response()->json(["message" => "Terjadi kesalahan dengan server"], 500);
        }
    }

    /** PDF */
    public function donwloadPdf(string $vendor, $id)
    {
        try {
            $stbm = $this->stbm->find($id);
            $pdf  = Pdf::loadView('stbm.pdf', ["stbm" => $stbm])->setPaper('a4', 'portrait');
            $fileName = "TBM_".Carbon::parse($stbm->date)->format('dmY')."_".$stbm->location->name."_".$stbm->user->name;
            return $pdf->stream($fileName, ['Content-Type' => 'application/pdf']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        } catch (Exception $e) {
            Log::error('STBM pdf error: '.$e->getMessage());
            return response()->json(['message' => 'Data laporan ini kosong atau tidak ada checklist'], 404);
        }
    }

    /** UPDATE */
    public function update(Request $request, string $vendor, $id)
    {
        $validated = Validator::make($request->all(), [
            'name'          => 'required|string|max:100',
            'location_id'   => 'required|integer|exists:locations,id',
            'date'          => 'required|date',
            'topic'         => 'required|string|max:255',
            'description'   => 'required|string',
            'images.*'      => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'participant'   => 'nullable|array',
            'participant.*' => 'nullable|string|max:100',
        ])->after(function ($validator) use ($request) {
            $parts = collect($request->participant ?? [])->filter(fn($p) => trim((string)$p) !== '');
            $hasImages = $request->hasFile('images') || count($request->old_images ?? []) > 0;

            if ($parts->count() < 1) {
                $validator->errors()->add('participant[0]', 'Minimal 1 peserta harus diisi.');
            }
            if (!$hasImages) {
                $validator->errors()->add('images[0]', 'Minimal 1 dokumentasi harus diisi.');
            }
        })->validate();

        DB::connection('tenant')->beginTransaction();
        try {
            $this->stbm->update($id, $request->all());
            DB::connection('tenant')->commit();

            return response()->json(["message" => "Stbm berhasil diubah"], 200);
        } catch (ModelNotFoundException $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(["message" => "Data tidak ditemukan"], 404);
        } catch (\Throwable $th) {
            DB::connection('tenant')->rollBack();
            Log::error('STBM update error: '.$th->getMessage(), ['id'=>$id]);
            return response()->json(["message" => "Stbm gagal diubah"], 500);
        }
    }

    /** DELETE */
    public function destroy(string $vendor, $id)
    {
        DB::connection('tenant')->beginTransaction();
        try {
            $this->stbm->delete($id);
            DB::connection('tenant')->commit();

            return response()->json(["message" => "Stbm berhasil dihapus"], 200);
        } catch (ModelNotFoundException $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(["message" => "Data tidak ditemukan"], 404);
        } catch (\Throwable $th) {
            DB::connection('tenant')->rollBack();
            Log::error('STBM destroy error: '.$th->getMessage(), ['id'=>$id]);
            return response()->json(["message" => "Stbm gagal dihapus"], 500);
        }
    }

    /** DATATABLE */
    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $canEdit   = PermissionHelper::hasPermission("stbm")->update;
                $canDelete = PermissionHelper::hasPermission("stbm")->delete;
                $canRead   = PermissionHelper::hasPermission("stbm")->read;

                $btn = "<div class='d-flex gap-2'>";
                if ($canRead) {
                    $btn .= '<a href="'.route("stbm.pdf", ['vendor'=>request()->route('vendor'),'id'=>$row->id]).'"
                               target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></a>';
                }
                if ($canEdit) {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="edit btn btn-warning btn-sm">
                               <i class="fa fa-pencil"></i>
                             </a>';
                }
                if ($canDelete) {
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm">
                               <i class="fa fa-trash"></i>
                             </a>';
                }
                $btn .= "</div>";
                return $btn;
            })
            ->addColumn("location",   fn($r) => $r->location->name ?? "-")
            ->addColumn("name",       fn($r) => $r->user->name     ?? "-")
            ->addColumn("description",fn($r) => $r->description)
            ->filterColumn('location', fn($q,$kw)=>$q->whereHas('location', fn($qq)=>$qq->where('name','like',"%{$kw}%")))
            ->orderColumn('location',  fn($q,$ord)=>$q
                ->leftJoin('locations','locations.id','=','stbm.location_id')
                ->orderBy('locations.name',$ord))
            ->filterColumn('name',     fn($q,$kw)=>$q->whereHas('user', fn($qq)=>$qq->where('name','like',"%{$kw}%")))
            ->orderColumn('name',      fn($q,$ord)=>$q
                ->leftJoin('users','users.id','=','stbm.user_id')
                ->orderBy('users.name',$ord))
            ->rawColumns(['action','description'])
            ->make(true);
    }

    /** ===== Helpers ===== */

    /**
     * Buat fingerprint untuk idempotency berdasarkan kombinasi kunci bisnis.
     * Jika kamu ingin termasuk 'description', bisa tambahkan (ringkaskan agar hash stabil).
     */
    protected function makeFingerprint(Request $request): string
    {
        $userId     = (string) auth('web')->id();
        $loc        = (string) $request->input('location_id');
        $date       = Carbon::parse($request->input('date'))->toDateString();
        $topic      = trim((string) $request->input('topic'));

        return implode('|', [$userId, $loc, $date, $topic]);
    }
}
