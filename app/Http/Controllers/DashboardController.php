<?php

namespace App\Http\Controllers;

use App\Interfaces\UnitRepositoryInterface;
use App\Models\Daily;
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

        $tanggal = $request->tanggal ?? now()->toDateString();
        $dailyList = Daily::with(['shift', 'unit'])
            ->whereDate('date', $tanggal)
            ->get()
            ->map(function ($daily) {
                // Tentukan status checklist
                if ($daily->detail->where('status', '2')->count() > 0) {
                    $daily->status_checklist = 'Rusak';
                } elseif ($daily->detail->where('status', '3')->count() > 0) {
                    $daily->status_checklist = 'Layak Pakai';
                } elseif ($daily->detail->where('status', '1')->count() > 0) {
                    $daily->status_checklist = 'Baik';
                } else {
                    $daily->status_checklist = 'Tidak Tersedia';
                }
                return $daily;
            });

            $groupedBySiteShift = $dailyList->groupBy(function ($item) {
                return $item->unit->location->name ?? 'Unknown Site';
            })->map(function ($itemsPerSite) {
                return $itemsPerSite->groupBy(function ($item) {
                    return $item->shift->name ?? 'Unknown Shift';
                });
            });
            
        return view('dashboard', compact('equipmentStats', 'groupedBySiteShift'));
    }
}