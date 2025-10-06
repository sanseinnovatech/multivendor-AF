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

    public function getAllUser(Request $request)
    {
        $search = $request->query('search');

        $data = $this->masterRepository->getAllUser($search);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }


    public function getAllUnit(Request $request)
    {
        $search = $request->query('search'); 
        $data = $this->masterRepository->getAllUnit($search);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    public function getAllForm(Request $request)
    {
        $search = $request->query('search'); 
        $data = $this->masterRepository->getAllForm($search);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }

}
