<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProfilPetaniController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'tampilMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'prosesMasuk'])->name('masuk.proses');
    Route::get('/daftar', [AuthController::class, 'tampilDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'prosesDaftar'])->name('daftar.proses');
});

Route::post('/keluar', [AuthController::class, 'keluar'])
    ->middleware('auth')
    ->name('keluar');

Route::middleware(['auth', 'peran:petani'])->group(function (): void {
    Route::get('/profil-petani', [ProfilPetaniController::class, 'tampil'])->name('petani.profil');
    Route::post('/profil-petani', [ProfilPetaniController::class, 'perbarui'])->name('petani.profil.perbarui');
});

Route::middleware(['auth', 'peran:ahli'])->get('/mantri-beranda', function (Request $request) {
    return view('petani.profil', ['petani' => $request->user(), 'modePeran' => 'Mantri Tani Aktif']);
})->name('mantri.beranda');

Route::middleware(['auth', 'peran:admin'])->get('/admin-beranda', function (Request $request) {
    return view('petani.profil', ['petani' => $request->user(), 'modePeran' => 'Admin Solutan']);
})->name('admin.beranda');