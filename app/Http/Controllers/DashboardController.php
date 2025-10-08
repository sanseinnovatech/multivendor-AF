<?php

namespace App\Http\Controllers;

use App\Interfaces\UnitRepositoryInterface;
use App\Models\Daily;
use App\Models\Location;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $unit;

    public function __construct(
        UnitRepositoryInterface $unit,
    ) {
        $this->unit = $unit;
    }

    public function index()
    {
        $equipmentStats = Unit::join('type_units as t', 'units.type_id', '=', 't.id')
            ->select('t.name as type_name', DB::raw('COUNT(units.id) as total_equipment'))
            ->groupBy('t.id', 't.name')
            ->orderByDesc('total_equipment')
            ->get();

        $sites = Location::all();
        $tanggal = request()->tanggal ?? now()->toDateString();
        $dailyList = Daily::with(['shift', 'unit', 'detail'])
            ->select("dailies.unit_id", "dailies.shift_id", "dailies.id")
            ->whereDate('date', $tanggal)
            ->groupBy("dailies.id", 'dailies.unit_id', 'dailies.shift_id')
            ->get()
            ->map(function ($daily) {
                $total = $daily->detail->count();
                $baik = $daily->detail->where('status_id', '1')->count();
                if ($total === 0) {
                    $daily->status_checklist = 'Tidak Tersedia';
                } else {
                    $persen = ($baik / $total) * 100;

                    if ($persen == 100) {
                        $daily->status_checklist = 'Baik';
                    } elseif ($persen >= 60) {
                        $daily->status_checklist = 'Layak Pakai';
                    } elseif ($persen >= 50) {
                        $daily->status_checklist = 'Rusak';
                    } else {
                        $daily->status_checklist = 'Tidak Tersedia';
                    }
                }
                return $daily;
            });
        $groupedBySiteShift = $dailyList->groupBy(function ($item) {
            return $item->unit->id . "_" . $item->shift_id ?? 'Unknown Site';
        })->map(fn($rows) => $rows->first());

        // dd($groupedBySiteShift);

        return view('dashboard', compact('equipmentStats', 'groupedBySiteShift', "sites"));
    }
}
