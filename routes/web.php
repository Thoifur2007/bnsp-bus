<?php

use App\Http\Controllers\pemesanancontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/pemesanan', [PemesananController::class, 'create'])->name('pemesanan.create');
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
Route::post('/hitung-total', [pemesanancontroller::class, 'hitungTotal'])->name('pemesanan.hitungTotal');
Route::get('/hasil', [PemesananController::class, 'riwayat'])->name('hasil.tabbok');