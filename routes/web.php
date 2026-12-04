<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\EnsiklopediController;
use App\Http\Controllers\KeranjangCodController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ProfilPetaniController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/ensiklopedi', [EnsiklopediController::class, 'index'])->name('ensiklopedi.index');

// Autentikasi (Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'tampilMasuk'])->name('masuk');
    Route::get('/login', fn () => redirect()->route('masuk'))->name('login');
    Route::post('/masuk', [AuthController::class, 'prosesMasuk'])->name('masuk.proses');
    Route::get('/daftar', [AuthController::class, 'tampilDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'prosesDaftar'])->name('daftar.proses');
});

// Halaman Terlindungi (Pengguna Masuk)
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

    // Profil Petani (mendukung nama route Fase 3 & Fase 5)
    Route::get('/petani/profil', [ProfilPetaniController::class, 'tampil'])->name('petani.profil');
    Route::put('/petani/profil', [ProfilPetaniController::class, 'perbarui'])->name('petani.profil.perbarui');
    Route::get('/profil', fn () => redirect()->route('petani.profil'))->name('profil.tampil');
    Route::put('/profil', [ProfilPetaniController::class, 'perbarui'])->name('profil.perbarui');

    // Arahkan Dashboard Ahli & Admin sementara sebelum Fase 6 (Filament)
    Route::get('/ahli/dashboard', fn () => redirect()->route('konsultasi.index'))->name('ahli.dashboard');
    Route::get('/admin/dashboard', fn () => redirect()->route('beranda'))->name('admin.dashboard');

    // Tanya Ahli (Konsultasi & Chat Foto Daun)
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::post('/konsultasi', [KonsultasiController::class, 'simpan'])->name('konsultasi.simpan');
    Route::get('/konsultasi/{konsultasi}', [KonsultasiController::class, 'detail'])->name('konsultasi.detail');
    Route::post('/konsultasi/{konsultasi}/kirim', [KonsultasiController::class, 'kirimPesan'])->name('konsultasi.kirim');
    Route::post('/konsultasi/{konsultasi}/selesai', [KonsultasiController::class, 'selesaikan'])->name('konsultasi.selesai');

    // Toko Tani COD (Keranjang, Checkout, Riwayat Pesanan)
    Route::get('/keranjang-cod', [KeranjangCodController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang-cod/tambah/{produk}', [KeranjangCodController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang-cod/ubah/{produk}', [KeranjangCodController::class, 'ubah'])->name('keranjang.ubah');
    Route::post('/keranjang-cod/checkout', [KeranjangCodController::class, 'checkout'])->name('keranjang.checkout');
});