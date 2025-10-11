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


    public function downloadPdf($id)
    {
        try {
            $swp = $this->swp->find($id);

            if (!$swp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan.'
                ], 404);
            }

            if (empty($swp->file) || !Storage::disk('public')->exists($swp->file)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File tidak ditemukan.'
                ], 404);
            }

            $filePath = Storage::disk('public')->path($swp->file);
            $fileName = basename($filePath);

            return response()->file($filePath, [
                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }


}