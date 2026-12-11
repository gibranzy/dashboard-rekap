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

class RekapController extends Controller
{
    public function __construct(public RekapStorageService $storage) {}

    /**
     * Store a new AI-processed letter recap and its primary/supporting documents.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_surat' => ['required', 'date_format:Y-m-d'],
            'no_surat' => ['required', 'string', 'max:255', Rule::unique('surat_rekap', 'no_surat')],
            'perihal' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', Rule::in(['undangan', 'surat_dinas', 'lainnya'])],
            'tujuan' => ['nullable', 'string', 'max:255'],
            'tempat' => ['required', 'string', 'max:255'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_kegiatan' => ['required', 'date_format:Y-m-d'],
            'asal_surat' => ['required', 'string', 'max:255'],
            'perlakuan' => ['nullable', 'string', 'max:2000'],
            'ocr_text' => ['nullable', 'string', 'max:50000'],
            'file_excel' => ['required', 'file', 'mimes:xls,xlsx,csv', 'max:20480'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
            'dokumen' => ['nullable', 'array'],
            'dokumen.*' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,csv,txt,jpg,jpeg,png', 'max:20480'],
            'dokumen_judul' => ['nullable', 'array'],
            'dokumen_judul.*' => ['nullable', 'string', 'max:255'],
            'dokumen_jenis' => ['nullable', 'array'],
            'dokumen_jenis.*' => ['nullable', Rule::in(array_keys(SuratDokumen::JENIS_OPTIONS))],
        ]);

        $disk = $this->storage->activeDisk();
        $storedPaths = [];

        try {
            $excelStored = $this->storage->storeFile($request->file('file_excel'), 'excel', $disk);
            $storedPaths[] = $excelStored['path'];

            $suratStored = null;
            if ($request->hasFile('file_surat')) {
                $suratStored = $this->storage->storeFile($request->file('file_surat'), 'surat', $disk);
                $storedPaths[] = $suratStored['path'];
            }

            $extraDokumens = [];
            foreach ($request->file('dokumen', []) as $index => $extraFile) {
                $extraStored = $this->storage->storeFile($extraFile, 'dokumen', $disk);
                $storedPaths[] = $extraStored['path'];
                $extraDokumens[] = [
                    'judul' => $validated['dokumen_judul'][$index] ?? pathinfo($extraStored['name'], PATHINFO_FILENAME),
                    'jenis' => $validated['dokumen_jenis'][$index] ?? 'hasil_rekap',
                    'sumber' => 'ai',
                    'storage_disk' => $disk,
                    'file_path' => $extraStored['path'],
                    'file_name' => $extraStored['name'],
                    'file_size' => $extraStored['size'],
                    'mime_type' => $extraStored['mime_type'],
                ];
            }

            $rekap = DB::transaction(function () use ($validated, $disk, $excelStored, $suratStored, $extraDokumens) {
                $record = SuratRekap::create([
                    'tanggal_surat' => $validated['tanggal_surat'],
                    'no_surat' => $validated['no_surat'],
                    'perihal' => $validated['perihal'],
                    'kategori' => $validated['kategori'] ?? 'lainnya',
                    'tujuan' => $validated['tujuan'] ?? null,
                    'tempat' => $validated['tempat'],
                    'nama_kegiatan' => $validated['nama_kegiatan'],
                    'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
                    'asal_surat' => $validated['asal_surat'],
                    'perlakuan' => $validated['perlakuan'] ?? null,
                    'ocr_text' => $validated['ocr_text'] ?? null,
                    'status_review' => 'menunggu',
                    'storage_disk' => $disk,
                    'file_excel_path' => $excelStored['path'],
                    'file_surat_path' => $suratStored['path'] ?? null,
                    'file_excel_name' => $excelStored['name'],
                    'file_surat_name' => $suratStored['name'] ?? null,
                    'file_excel_size' => $excelStored['size'],
                    'file_surat_size' => $suratStored['size'] ?? 0,
                ]);

                if ($extraDokumens !== []) {
                    $record->dokumens()->createMany($extraDokumens);
                }

                return $record->load('dokumens');
            });
        } catch (Throwable $exception) {
            $this->storage->deleteFiles($disk, $storedPaths);

            throw $exception;
        }

        return response()->json([
            'message' => 'Rekap berhasil disimpan.',
            'data' => $this->serializeRekap($rekap),
        ], 201);
    }

    /**
     * Update an existing recap record and optionally replace its files.
     */
    public function update(Request $request, SuratRekap $rekap): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_surat' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'no_surat' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('surat_rekap', 'no_surat')->ignore($rekap->id)],
            'perihal' => ['sometimes', 'required', 'string', 'max:255'],
            'kategori' => ['nullable', Rule::in(['undangan', 'surat_dinas', 'lainnya'])],
            'tujuan' => ['nullable', 'string', 'max:255'],
            'tempat' => ['sometimes', 'required', 'string', 'max:255'],
            'nama_kegiatan' => ['sometimes', 'required', 'string', 'max:255'],
            'tanggal_kegiatan' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'asal_surat' => ['sometimes', 'required', 'string', 'max:255'],
            'perlakuan' => ['nullable', 'string', 'max:2000'],
            'ocr_text' => ['nullable', 'string', 'max:50000'],
            'file_excel' => ['nullable', 'file', 'mimes:xls,xlsx,csv', 'max:20480'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
        ]);

        $activeDisk = $this->storage->activeDisk();
        $oldDisk = $rekap->resolvedStorageDisk();
        $newStoredPaths = [];
        $replacedOldPaths = [];

        try {
            $attributes = collect($validated)->except(['file_excel', 'file_surat'])->all();

            if ($request->hasFile('file_excel')) {
                $excelStored = $this->storage->storeFile($request->file('file_excel'), 'excel', $activeDisk);
                $newStoredPaths[] = $excelStored['path'];
                $replacedOldPaths[] = $rekap->file_excel_path;
                $attributes['file_excel_path'] = $excelStored['path'];
                $attributes['file_excel_name'] = $excelStored['name'];
                $attributes['file_excel_size'] = $excelStored['size'];
                $attributes['storage_disk'] = $activeDisk;
            }

            if ($request->hasFile('file_surat')) {
                $suratStored = $this->storage->storeFile($request->file('file_surat'), 'surat', $activeDisk);
                $newStoredPaths[] = $suratStored['path'];
                $replacedOldPaths[] = $rekap->file_surat_path;
                $attributes['file_surat_path'] = $suratStored['path'];
                $attributes['file_surat_name'] = $suratStored['name'];
                $attributes['file_surat_size'] = $suratStored['size'];
                $attributes['storage_disk'] = $activeDisk;
            }

            DB::transaction(fn () => $rekap->update($attributes));
        } catch (Throwable $exception) {
            $this->storage->deleteFiles($activeDisk, $newStoredPaths);

            throw $exception;
        }

        if ($replacedOldPaths !== []) {
            $this->storage->deleteFiles($oldDisk, $replacedOldPaths);
        }

        return response()->json([
            'message' => 'Rekap berhasil diperbarui.',
            'data' => $this->serializeRekap($rekap->fresh('dokumens')),
        ]);
    }

    /**
     * Format a SuratRekap model for API responses.
     *
     * @return array<string, mixed>
     */
    private function serializeRekap(SuratRekap $rekap): array
    {
        return [
            'id' => $rekap->id,
            'tanggal_surat' => $rekap->tanggal_surat?->format('Y-m-d'),
            'no_surat' => $rekap->no_surat,
            'perihal' => $rekap->perihal,
            'kategori' => $rekap->kategori,
            'tujuan' => $rekap->tujuan,
            'tempat' => $rekap->tempat,
            'nama_kegiatan' => $rekap->nama_kegiatan,
            'tanggal_kegiatan' => $rekap->tanggal_kegiatan?->format('Y-m-d'),
            'asal_surat' => $rekap->asal_surat,
            'perlakuan' => $rekap->perlakuan,
            'ocr_text' => $rekap->ocr_text,
            'status_review' => $rekap->status_review,
            'storage_disk' => $rekap->resolvedStorageDisk(),
            'file_excel_name' => $rekap->file_excel_name,
            'file_surat_name' => $rekap->file_surat_name,
            'dokumens' => $rekap->dokumens->map(fn (SuratDokumen $dokumen): array => [
                'id' => $dokumen->id,
                'judul' => $dokumen->judul,
                'jenis' => $dokumen->jenis,
                'sumber' => $dokumen->sumber,
                'file_name' => $dokumen->file_name,
                'file_size' => $dokumen->file_size,
            ])->values()->all(),
            'created_at' => $rekap->created_at,
        ];
    }
}
