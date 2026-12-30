<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntreanController;
use App\Http\Controllers\Auth\PetugasAuthController; // ✅ Perbaikan import namespace

// =========================
// HALAMAN PASIEN (PUBLIK)
// =========================
Route::get('/', function () {
    return view('loket');
});

Route::get('/beranda', [AntreanController::class, 'ambilAntrianIndex'])->name('pasien.beranda');
Route::post('/pasien/pendaftaran/simpan', [AntreanController::class, 'storePendaftaranPasien'])->name('pasien.pendaftaran.simpan');

Route::get('/nomor-antrian', function () {
    return view('pasien.nomor-antrian');
});

Route::get('/cek-antrian', [AntreanController::class, 'cekAntrian'])->name('pasien.cekAntrian');

// =========================
// INFORMASI (PUBLIK)
// =========================
Route::get('/informasi', function () {
    return view('pasien.informasi');
});

Route::get('/tentang-kami', function () {
    return view('informasi.tentang-kami');
});

// =========================
// DISPLAY TV (PUBLIK)
// =========================
Route::get('/display/antrian', function () {
    return view('display.antrian');
});


// =========================
// AREA PETUGAS (DENGAN KEAMANAN)
// =========================
Route::prefix('petugas')->name('petugas.')->group(function () {

    // 1. Rute untuk yang BELUM LOGIN (Guest)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [PetugasAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [PetugasAuthController::class, 'login'])->name('login.process');
    });

    // 2. Rute untuk yang SUDAH LOGIN (Auth)
    Route::middleware('auth')->group(function () {

        // Logout
        Route::post('/logout', [PetugasAuthController::class, 'logout'])->name('logout');

        // Dashboard & Update Status
        Route::get('/dashboard', [AntreanController::class, 'index'])->name('dashboard');
        Route::post('/antrean/{id}/update-status', [AntreanController::class, 'updateStatus'])->name('antrean.update-status');

        // Pendaftaran Pasien
        Route::get('/pendaftaran', function () {
            return view('petugas.pendaftaran');
        })->name('pendaftaran');

        Route::post('/pendaftaran/simpan', [AntreanController::class, 'storePendaftaran'])->name('pendaftaran.simpan');

        // Halaman Statis Petugas
        Route::get('/antrian', function () {
            return view('petugas.antrian'); })->name('antrian');
        Route::get('/pasien', function () {
            return view('petugas.pasien'); })->name('pasien');
        Route::get('/laporan', function () {
            return view('petugas.laporan'); })->name('laporan');
        Route::get('/pengaturan', function () {
            return view('petugas.pengaturan'); })->name('pengaturan');
    });
});