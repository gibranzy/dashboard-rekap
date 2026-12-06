<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratRekap extends Model
{
    protected $table = 'surat_rekap';

    protected $fillable = [
        'tanggal_surat',
        'no_surat',
        'perihal',
        'tempat',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'asal_surat',
        'file_excel_path',
        'file_surat_path',
        'file_excel_name',
        'file_surat_name',
        'file_excel_size',
        'file_surat_size',
    ];
}
