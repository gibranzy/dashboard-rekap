<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SuratRekap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class RekapController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_surat' => ['required', 'date_format:Y-m-d'],
            'no_surat' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'tempat' => ['required', 'string', 'max:255'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_kegiatan' => ['required', 'date_format:Y-m-d'],
            'asal_surat' => ['required', 'string', 'max:255'],
            'file_excel' => ['required', 'file', 'mimes:xls,xlsx,csv', 'max:20480'],
            'file_surat' => ['nullable', 'file', 'max:20480'],
        ]);

        $excelFile = $request->file('file_excel');
        $suratFile = $request->file('file_surat');
        $storedPaths = [];

        try {
            $excelPath = $excelFile->store('rekap/excel', 'local');

            if ($excelPath === false) {
                throw new RuntimeException('Failed to store the Excel file.');
            }

            $storedPaths[] = $excelPath;
            $suratPath = null;

            if ($suratFile !== null) {
                $suratPath = $suratFile->store('rekap/surat', 'local');

                if ($suratPath === false) {
                    throw new RuntimeException('Failed to store the original letter file.');
                }

                $storedPaths[] = $suratPath;
            }

            $rekap = DB::transaction(fn () => SuratRekap::create([
                'tanggal_surat' => $validated['tanggal_surat'],
                'no_surat' => $validated['no_surat'],
                'perihal' => $validated['perihal'],
                'tempat' => $validated['tempat'],
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
                'asal_surat' => $validated['asal_surat'],
                'file_excel_path' => $excelPath,
                'file_surat_path' => $suratPath,
                'file_excel_name' => $excelFile->getClientOriginalName(),
                'file_surat_name' => $suratFile?->getClientOriginalName(),
                'file_excel_size' => $excelFile->getSize(),
                'file_surat_size' => $suratFile?->getSize() ?? 0,
            ]));
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Rekap berhasil disimpan.',
            'data' => [
                'id' => $rekap->id,
                'tanggal_surat' => $rekap->tanggal_surat,
                'no_surat' => $rekap->no_surat,
                'perihal' => $rekap->perihal,
                'tempat' => $rekap->tempat,
                'nama_kegiatan' => $rekap->nama_kegiatan,
                'tanggal_kegiatan' => $rekap->tanggal_kegiatan,
                'asal_surat' => $rekap->asal_surat,
                'file_excel_name' => $rekap->file_excel_name,
                'file_surat_name' => $rekap->file_surat_name,
                'created_at' => $rekap->created_at,
            ],
        ], 201);
    }
}
