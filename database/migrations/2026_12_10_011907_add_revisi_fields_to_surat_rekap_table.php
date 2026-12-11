<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surat_rekap', function (Blueprint $table) {
            $table->string('kategori')->default('lainnya')->after('perihal');
            $table->string('tujuan')->nullable()->after('kategori');
            $table->text('perlakuan')->nullable()->after('tujuan');
            $table->text('ocr_text')->nullable()->after('perlakuan');
            $table->string('status_review')->default('menunggu')->after('ocr_text');
            $table->timestamp('reviewed_at')->nullable()->after('status_review');
            $table->unique('no_surat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_rekap', function (Blueprint $table) {
            $table->dropUnique(['no_surat']);
            $table->dropColumn([
                'kategori',
                'tujuan',
                'perlakuan',
                'ocr_text',
                'status_review',
                'reviewed_at',
            ]);
        });
    }
};
