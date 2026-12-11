<?php

use App\Http\Controllers\Api\RekapController;
use App\Http\Controllers\Api\SuratDokumenController;
use App\Http\Middleware\EnsureRekapApiToken;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureRekapApiToken::class)->group(function (): void {
    Route::post('/rekap', [RekapController::class, 'store']);
    Route::match(['put', 'patch'], '/rekap/{rekap}', [RekapController::class, 'update']);
    Route::post('/rekap/{rekap}/dokumen', [SuratDokumenController::class, 'store']);
});
