<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\ApiInterface\ChecklistRepositoryInterface;
use App\Repositories\ApiRepositories\FormRepository;
use Illuminate\Http\Request;

class CheckListController extends Controller
{
    protected $formRepository;

    public function __construct(ChecklistRepositoryInterface $formRepository)
    {
        $this->formRepository = $formRepository;
    }

    public function getAllChecklist()
    {
        $data = $this->formRepository->getFormsWithUncheckedUnits();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function getAllShift()
    {
        $data = $this->formRepository->getShift();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function getUnitByForm($id)
    {
        $data = $this->formRepository->getUnit($id);

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function getQuestion($id, Request $request)
    {
        $unitId = $request->query('unit');
        $shiftId = $request->query('shift');
        try {
            $data = $this->formRepository->getFormDetail($id, $unitId, $shiftId);
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }
}
