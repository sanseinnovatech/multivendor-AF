<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Interfaces\DailyRepositoryInterface;
use App\Interfaces\LocationRepositoryInterface;
use App\Interfaces\ShiftRepositoryInterface;
use App\Interfaces\StatusRepositoryInterface;
use App\Models\Daily;
use App\Models\DetailDaily;
use Illuminate\Http\Request;
use PermissionHelper;
use Yajra\DataTables\Facades\DataTables;

class DailyController extends Controller
{
    protected $shift;
    protected $status;
    protected $location;
    protected $daily;

    public function __construct(
        ShiftRepositoryInterface $shift,
        StatusRepositoryInterface $status,
        LocationRepositoryInterface $location,
        DailyRepositoryInterface $daily
        )
    {
        $this->shift = $shift;
        $this->status = $status;
        $this->location = $location;
        $this->daily = $daily;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $canCreate = PermissionHelper::hasPermission("daily-report")->create;
        $option = request()->option;
        $shift = $this->shift->all();
        $location = $this->location->all();
        $daily = $this->daily->datatable();
        if (request()->ajax()) {
            return $this->datatable($daily);
        }
        return view('daily.index', compact('shift', 'location', 'canCreate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $code_report = $id;
        $daily = Daily::with('form.sections', 'form.sections.items', 'detail')->where('code_report', $code_report)->first();
        $daily_item = DetailDaily::where('dailies_id', $daily->id)->latest()->get();
        $status = $this->status->all();
        return view('daily.edit', compact('daily', 'status'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function datatable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("vehicle", function ($item) {
                return $item->unit->unit_code .' - ' . $item->unit->unittype->name . ' - ' . $item->unit->serial_number_unit;
            })
            ->addColumn("Checklist", function ($item) {
                return $item->form->title;
            })
            ->addColumn("user", function ($item) {
                return $item->user->name;
            })
            ->addColumn("location", function ($item) {
                return $item->location->name;
            })
            ->addColumn("shift", function ($item) {
                return $item->shift->name;
            })
            ->addColumn("rusak_count", function ($item) {
                // Hitung jumlah daily_items dengan status mengandung 'rusak'
                $count =  $item->detail()
                        ->whereHas('status', function ($q) {
                            $q->where('name', 'like', '%rusak%');
                        })
                        ->count();
                return  $count;
            })
            ->addColumn("status_checklist", function ($item) {
                // Hitung jumlah daily_items dengan status mengandung 'rusak'
                $count =  $item->detail()
                        ->whereHas('status', function ($q) {
                            $q->where('name', 'like', '%rusak%');
                        })
                        ->count();
                if($count > 0){
                    return  '<span class="badge bg-danger">Item Rusak</span>';
                } else {
                    return  '<span class="badge bg-primary">Tidak Ada Yang Rusak</span>';
                }
            })
            ->addColumn('action', function ($row) {
                $actionBtn = "<div class='d-flex gap-2'>";
                $actionBtn .= request()->option == "active" ?
                    '<a href="javascript:void(0)"
                                data-id="' . $row->id . '"
                                data-name="' . $row->name . '"
                                class="edit btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>' : "";

                $actionBtn .= '<a href="javascript:void(0)"
                                data-id="' . $row->id . '"
                                class="delete btn btn-danger btn-sm"><i class="fa fa-trash"/></i></a>';

                $actionBtn .= "</div>";
                return $actionBtn;
            })
            ->rawColumns(['action', 'status_checklist'])
            ->make(true);
    }
}