<?php

namespace App\Http\Controllers;

use App\Interfaces\UnitRepositoryInterface;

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
        $unit = $this->unit->all();
        return view('dashboard');
    }
}