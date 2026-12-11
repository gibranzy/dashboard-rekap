<?php

namespace App\Http\Controllers;

use App\Models\SuratDokumen;
use App\Models\SuratRekap;
use App\Services\RekapStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SuratDokumenController extends Controller
{
    public function __construct(public RekapStorageService $storage) {}

    /**
     * Store an important document uploaded from the dashboard.
     */
    public function store(Request $request, SuratRekap $rekap): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'jenis' => ['nullable', Rule::in(array_keys(SuratDokumen::JENIS_OPTIONS))],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,txt,jpg,jpeg,png', 'max:20480'],
        ]);

        $stored = $this->storage->storeFile($request->file('file'), 'dokumen');

        try {
            DB::transaction(fn () => $rekap->dokumens()->create([
                'judul' => $validated['judul'],
                'jenis' => $validated['jenis'] ?? 'lampiran',
                'sumber' => 'manusia',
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

        return back()->with('status', "Dokumen \"{$validated['judul']}\" berhasil diarsipkan.");
    }

    /**
     * Download an archived supporting document.
     */
    public function download(SuratDokumen $dokumen): StreamedResponse
    {
        return $this->storage->download(
            $dokumen->resolvedStorageDisk(),
            $dokumen->file_path,
            $dokumen->file_name ?: 'dokumen.pdf',
        );
    }

    /**
     * Delete an archived supporting document and its stored file.
     */
    public function destroy(SuratDokumen $dokumen): RedirectResponse
    {
        $disk = $dokumen->resolvedStorageDisk();
        $path = $dokumen->file_path;
        $judul = $dokumen->judul;

        $dokumen->delete();
        $this->storage->deleteFiles($disk, [$path]);

        return back()->with('status', "Dokumen \"{$judul}\" berhasil dihapus.");
    }
}
