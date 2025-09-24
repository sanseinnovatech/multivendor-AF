<?php

namespace App\Http\Controllers;


use App\Interfaces\LocationRepositoryInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $saving;
    private $supplier;
    private $rak;
    private $lokasi;
    private $sparepart;
    private $employes;
    public function __construct(

        LocationRepositoryInterface $locationRepositoryInterface,

    ) {
        $this->lokasi = $locationRepositoryInterface;
    }
    public function index()
    {
        $countLokasi = count($this->lokasi->all());


        return view('dashboard', compact(
            "countLokasi",
        ));
    }
}
