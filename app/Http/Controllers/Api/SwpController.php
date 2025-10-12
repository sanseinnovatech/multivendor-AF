<?php

namespace App\Http\Controllers\Api;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Interfaces\SwpRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Storage;

class SwpController extends Controller
{

    protected $swp;

    public function __construct(SwpRepositoryInterface $swp)
    {
        $this->swp = $swp;
    }
    public function index()
    {
        $data = $this->swp->all();
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}