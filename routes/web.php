<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratDokumenController;
use App\Http\Controllers\SuratFileController;
use App\Http\Controllers\SuratReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/surat/{rekap}/original', [SuratFileController::class, 'original'])->name('surat.original');
Route::get('/surat/{rekap}/excel', [SuratFileController::class, 'excel'])->name('surat.excel');
Route::patch('/surat/{rekap}/review', SuratReviewController::class)->name('surat.review');

Route::post('/surat/{rekap}/dokumen', [SuratDokumenController::class, 'store'])->name('surat.dokumen.store');
Route::get('/dokumen/{dokumen}/download', [SuratDokumenController::class, 'download'])->name('dokumen.download');
Route::delete('/dokumen/{dokumen}', [SuratDokumenController::class, 'destroy'])->name('dokumen.destroy');
