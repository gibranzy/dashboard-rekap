<?php

namespace App\Http\Controllers;

use App\Models\SuratRekap;
use App\Services\RekapStorageService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuratFileController extends Controller
{
    public function __construct(public RekapStorageService $storage) {}

    /**
     * Download the original letter attachment.
     */
    public function original(SuratRekap $rekap): StreamedResponse
    {
        $extension = $rekap->file_surat_path ? pathinfo($rekap->file_surat_path, PATHINFO_EXTENSION) : '';
        $fallback = $extension !== '' ? 'surat.'.$extension : 'surat.pdf';

        return $this->storage->download(
            $rekap->resolvedStorageDisk(),
            $rekap->file_surat_path,
            $rekap->file_surat_name ?: $fallback,
        );
    }

    /**
     * Download the AI-generated Excel recap file.
     */
    public function excel(SuratRekap $rekap): StreamedResponse
    {
        $extension = $rekap->file_excel_path ? pathinfo($rekap->file_excel_path, PATHINFO_EXTENSION) : '';
        $fallback = $extension !== '' ? 'rekap.'.$extension : 'rekap.xlsx';

        return $this->storage->download(
            $rekap->resolvedStorageDisk(),
            $rekap->file_excel_path,
            $rekap->file_excel_name ?: $fallback,
        );
    }
}
