<?php

use App\Http\Controllers\Api\RekapController;
use App\Http\Middleware\EnsureRekapApiToken;
use Illuminate\Support\Facades\Route;

Route::post('/rekap', RekapController::class)
    ->middleware(EnsureRekapApiToken::class);
