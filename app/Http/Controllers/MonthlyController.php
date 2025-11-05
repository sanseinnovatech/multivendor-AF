<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Interfaces\DailyRepositoryInterface;
use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\ShiftRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Interfaces\UnitRepositoryInterface;
use App\Models\Shift;
use App\Models\Unit;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use PermissionHelper;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MonthlyController extends Controller
{
    protected $shift;
    protected $unit;
    protected $status;
    protected $location;
    protected $daily;

    public function __construct(
        ShiftRepositoryInterface $shift,
        StatusRepositoryInterface $status,
        UnitRepositoryInterface $unit,
        LocationRepositoryInterface $location,
        DailyRepositoryInterface $daily,
    ) {
        $this->shift    = $shift;
        $this->unit     = $unit;
        $this->status   = $status;
        $this->location = $location;
        $this->daily    = $daily;
    }

    public function index()
    {
        $canCreate = PermissionHelper::hasPermission("daily-report")->create;
        $shift     = $this->shift->all();
        $location  = $this->location->all();
        $unit      = $this->unit->all();

        $data = $this->unit->datatableMonthly();
        if (request()->ajax()) {
            return $this->datatable($data);
        }
        return view('monthly.index', compact('shift','unit','location','canCreate'));
    }

    /**
     * PERBAIKAN: tambahkan $vendor sbg argumen pertama agar urutan param sesuai route:
     * {vendor}/monthly/{untId}/{month}/{year}/{shift}/pdf
     */
    public function generatePdf(string $vendor, int $untId, int $month, int $year, int $shiftId)
    {
        $start = microtime(true);

        try {
            $allAccess = PermissionHelper::hasAllAccess();

            $shift = Shift::findOrFail($shiftId);

            $equipment = Unit::with([
                    'daily' => function ($q) use ($shift) {
                        $q->where('shift_id', $shift->id);
                    },
                    'daily.detail.formItem',
                    'unittype',
                ])
                ->when(!$allAccess, function ($rw) {
                    $rw->where("location_id", auth()->user()->location_id);
                })
                ->findOrFail($untId);

            $formItemsStatus = $this->extractFormItemsStatus($equipment, $month, $year);

            $pdf = PDF::loadView('monthly.monthly_report', [
                    'formItemsStatus' => $formItemsStatus,
                    'month'           => $month,
                    'year'            => $year,
                    'equipment'       => $equipment,
                    'shift'           => $shift,
                ])
                ->setPaper('a3', 'landscape');

            $executionTime = microtime(true) - $start;
            logger("Waktu eksekusi generatePdf: {$executionTime} detik");

            return $pdf->stream('Monthly-Report-' . ($equipment->code_unit ?? $equipment->unit_code) . '.pdf', [
                'Content-Type' => 'application/pdf',
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Data laporan ini kosong atau tidak ada checklist'], 404);
        }
    }

    private function extractFormItemsStatus($equipment, $month, $year)
    {
        $formItemsStatus = [];
        foreach ($equipment->daily as $daily) {
            $reportDate = new \DateTime($daily->date);
            if ((int)$reportDate->format('m') === (int)$month && (int)$reportDate->format('Y') === (int)$year) {
                foreach ($daily->detail as $dailyItem) {
                    $day          = (int)$reportDate->format('d');
                    $formItemName = $dailyItem->formItem->name;
                    $status       = $dailyItem->status->name;
                    $formItemsStatus[$formItemName][$day] = $status;
                }
            }
        }
        return $formItemsStatus;
    }

    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("vehicle", fn($item) => ($item->unit_code ?? '-') . ' - ' . ($item->serial_number_unit ?? '-') . " - " . ($item->unittype->name ?? "-"))
            ->addColumn("unit_code", fn($item) => $item->unit_code ?? "-")
            ->addColumn("jumlah_checklist", fn($item) => count($item->daily) ?? "0")
            ->addColumn("hours_meter", fn($item) => $item->hours_meter ?? "0")
            ->filterColumn('vehicle', function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('units.unit_code', 'like', "%{$keyword}%")
                      ->orWhere('units.serial_number_unit', 'like', "%{$keyword}%")
                      ->orWhereHas('unittype', fn($u) => $u->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->orderColumn('vehicle', function ($query, $order) {
                $query->join('type_units', 'type_units.id', '=', 'units.type_id')
                      ->orderByRaw("CONCAT(units.unit_code, ' - ', units.serial_number_unit, ' - ', type_units.name) {$order}");
            })
            ->addColumn('action', function ($row) {
                return '<div class="d-flex gap-2">
                    <a href="javascript:void(0)" data-id="'.$row->id.'" class="print btn btn-info btn-sm">
                      <i class="fa fa-print"></i>
                    </a>
                </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
