<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratRekap extends Model
{
    protected $table = 'surat_rekap';

    protected $fillable = [
        'tanggal_surat',
        'no_surat',
        'perihal',
        'kategori',
        'tujuan',
        'tempat',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'asal_surat',
        'perlakuan',
        'ocr_text',
        'status_review',
        'storage_disk',
        'reviewed_at',
        'file_excel_path',
        'file_surat_path',
        'file_excel_name',
        'file_surat_name',
        'file_excel_size',
        'file_surat_size',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_kegiatan' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get additional archived documents attached to this recap.
     */
    public function dokumens(): HasMany
    {
        return $this->hasMany(SuratDokumen::class, 'surat_rekap_id')->latest('id');
    }

    /**
     * Resolve the filesystem disk where this recap's primary files are stored.
     */
    public function resolvedStorageDisk(): string
    {
        return $this->storage_disk ?: (string) (config('services.rekap_api.disk') ?: 'local');
    }
}
