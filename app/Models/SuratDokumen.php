<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratDokumen extends Model
{
    public const JENIS_OPTIONS = [
        'hasil_rekap' => 'Hasil Rekap',
        'lampiran' => 'Lampiran',
        'notulensi' => 'Notulensi',
        'disposisi' => 'Disposisi',
        'lainnya' => 'Lainnya',
    ];

    protected $table = 'surat_dokumen';

    protected $fillable = [
        'surat_rekap_id',
        'judul',
        'jenis',
        'sumber',
        'storage_disk',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'catatan',
    ];

    /**
     * Get the parent surat rekap record.
     */
    public function suratRekap(): BelongsTo
    {
        return $this->belongsTo(SuratRekap::class, 'surat_rekap_id');
    }

    /**
     * Resolve the filesystem disk where this document is stored.
     */
    public function resolvedStorageDisk(): string
    {
        return $this->storage_disk ?: (string) (config('services.rekap_api.disk') ?: 'local');
    }

    /**
     * Format the file size into a human-readable string.
     */
    public function formattedSize(): string
    {
        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 1).' MB';
        }

        if ($this->file_size >= 1024) {
            return number_format($this->file_size / 1024, 1).' KB';
        }

        return $this->file_size.' B';
    }
}
