<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_rekap', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_surat');
            $table->string('no_surat');
            $table->string('perihal');
            $table->string('tempat');
            $table->string('nama_kegiatan');
            $table->date('tanggal_kegiatan');
            $table->string('asal_surat');
            $table->string('file_excel_path');
            $table->string('file_surat_path')->nullable();
            $table->string('file_excel_name');
            $table->string('file_surat_name')->nullable();
            $table->bigInteger('file_excel_size')->default(0);
            $table->bigInteger('file_surat_size')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_rekap');
    }
};
