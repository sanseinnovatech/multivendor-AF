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

    public function getQuestion($id)
    {
        try {
            $data = $this->formRepository->getFormDetail($id);
            return response()->json([
                'status' => true,
                'message' => 'Data form berhasil diambil',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }
}
