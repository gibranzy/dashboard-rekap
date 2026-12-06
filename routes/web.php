<?php

use App\Models\SuratRekap;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'rekaps' => SuratRekap::query()->latest()->paginate(10),
    ]);
})->name('dashboard');
