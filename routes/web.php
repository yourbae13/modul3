<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

Route::get('/', [TamuController::class, 'form'])->name('form'); // halaman input
Route::post('/proses', [TamuController::class, 'proses'])->name('proses'); // simpan data
Route::get('/daftar-tamu', [TamuController::class, 'daftarTamu'])->name('daftar.tamu'); // tampilkan daftar
