<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ApiRpositories\MasterRepository;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    protected $masterRepository;

    public function __construct(MasterRepository $masterRepository)
    {
        $this->masterRepository = $masterRepository;
    }

    public function getAllUser()
    {
        $data = $this->masterRepository->getAllUser();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function getAllUnit()
    {
        $data = $this->masterRepository->getAllUnit();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}
