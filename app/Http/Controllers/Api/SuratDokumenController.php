<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SuratDokumen;
use App\Models\SuratRekap;
use App\Services\RekapStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class SuratDokumenController extends Controller
{
    public function __construct(public RekapStorageService $storage) {}

    /**
     * Attach an additional important document to an existing recap via API.
     */
    public function store(Request $request, SuratRekap $rekap): JsonResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'jenis' => ['nullable', Rule::in(array_keys(SuratDokumen::JENIS_OPTIONS))],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,txt,jpg,jpeg,png', 'max:20480'],
        ]);

        $stored = $this->storage->storeFile($request->file('file'), 'dokumen');

        try {
            $dokumen = DB::transaction(fn () => $rekap->dokumens()->create([
                'judul' => $validated['judul'],
                'jenis' => $validated['jenis'] ?? 'hasil_rekap',
                'sumber' => 'ai',
                'storage_disk' => $stored['disk'],
                'file_path' => $stored['path'],
                'file_name' => $stored['name'],
                'file_size' => $stored['size'],
                'mime_type' => $stored['mime_type'],
                'catatan' => $validated['catatan'] ?? null,
            ]));
        } catch (Throwable $exception) {
            $this->storage->deleteFiles($stored['disk'], [$stored['path']]);

            throw $exception;
        }

        return response()->json([
            'message' => 'Dokumen berhasil disimpan.',
            'data' => [
                'id' => $dokumen->id,
                'surat_rekap_id' => $dokumen->surat_rekap_id,
                'judul' => $dokumen->judul,
                'jenis' => $dokumen->jenis,
                'sumber' => $dokumen->sumber,
                'storage_disk' => $dokumen->storage_disk,
                'file_name' => $dokumen->file_name,
                'file_size' => $dokumen->file_size,
                'catatan' => $dokumen->catatan,
                'created_at' => $dokumen->created_at,
            ],
        ], 201);
    }
}
