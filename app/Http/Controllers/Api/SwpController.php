<?php

namespace App\Http\Controllers\Api;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Interfaces\SwpRepositoryInterface;
use Exception;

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


    public function donwloadPdf($id)
    {
        try {
            $swp = $this->swp->find($id);

            if (!$swp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan.'
                ], 404);
            }

            if (empty($swp->file) || !file_exists(public_path($swp->file))) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File tidak ditemukan.'
                ], 404);
            }

            $filePath = public_path($swp->file);
            $fileName = basename($filePath);

            return response()->download($filePath, $fileName);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

}