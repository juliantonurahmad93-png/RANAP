<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranPasienController;
use App\Http\Controllers\DataPasienController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DatabaseController;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard & Profil (Semua Role)
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('profil/avatar', [ProfileController::class, 'uploadAvatar'])->name('profil.avatar');
    Route::delete('profil/avatar', [ProfileController::class, 'removeAvatar'])->name('profil.avatar.remove');
    Route::put('profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    // Menu Kasir (Super Admin & Kasir)
    Route::middleware(['role:Super Admin|Kasir'])->group(function () {
        // Data Pasien
        Route::get('data-pasien', [DataPasienController::class, 'index'])->name('data-pasien.index');
        Route::delete('data-pasien/bulk-destroy', [DataPasienController::class, 'bulkDestroy'])->name('data-pasien.bulk-destroy');
        Route::put('data-pasien/{no_rm}', [DataPasienController::class, 'update'])->name('data-pasien.update');
        Route::delete('data-pasien/{no_rm}', [DataPasienController::class, 'destroy'])->name('data-pasien.destroy');

        // Pendaftaran Pasien
        Route::get('pendaftaran/search-pasien', [PendaftaranPasienController::class, 'searchPasien'])->name('pendaftaran.search-pasien');
        Route::get('pendaftaran/export', [PendaftaranPasienController::class, 'export'])->name('pendaftaran.export');
        Route::get('pendaftaran', [PendaftaranPasienController::class, 'index'])->name('pendaftaran.index');
        Route::post('pendaftaran', [PendaftaranPasienController::class, 'store'])->name('pendaftaran.store');
        Route::put('pendaftaran/{pendaftaran}', [PendaftaranPasienController::class, 'update'])->name('pendaftaran.update');
        Route::patch('pendaftaran/{pendaftaran}/status', [PendaftaranPasienController::class, 'updateStatus'])->name('pendaftaran.status');
        Route::delete('pendaftaran/{pendaftaran}', [PendaftaranPasienController::class, 'destroy'])->name('pendaftaran.destroy');

        // Kasir & Pembayaran
        Route::get('kasir', [App\Http\Controllers\KasirController::class, 'index'])->name('kasir.index');
        Route::post('kasir', [App\Http\Controllers\KasirController::class, 'store'])->name('kasir.store');
        Route::get('kasir/nota/{id}', [App\Http\Controllers\KasirController::class, 'nota'])->name('kasir.nota');
    });

    // Menu Poliklinik & Farmasi (Super Admin, Poliklinik, Farmasi)
    Route::middleware(['role:Super Admin|Poliklinik|Farmasi'])->group(function () {
        // Pelayanan Poliklinik
        Route::get('pelayanan-poliklinik', [App\Http\Controllers\PelayananPoliklinikController::class, 'index'])->name('pelayanan-poliklinik.index');
        Route::post('pelayanan-poliklinik', [App\Http\Controllers\PelayananPoliklinikController::class, 'store'])->name('pelayanan-poliklinik.store');
        Route::put('pelayanan-poliklinik/{poliklinik}', [App\Http\Controllers\PelayananPoliklinikController::class, 'update'])->name('pelayanan-poliklinik.update');
        Route::delete('pelayanan-poliklinik/{poliklinik}', [App\Http\Controllers\PelayananPoliklinikController::class, 'destroy'])->name('pelayanan-poliklinik.destroy');

        // Jasa & Layanan
        Route::get('jasa-layanan', [App\Http\Controllers\JasaLayananController::class, 'index'])->name('jasa-layanan.index');
        Route::delete('jasa-layanan/bulk-destroy', [App\Http\Controllers\JasaLayananController::class, 'bulkDestroy'])->name('jasa-layanan.bulk-destroy');
        Route::post('jasa-layanan', [App\Http\Controllers\JasaLayananController::class, 'store'])->name('jasa-layanan.store');
        Route::put('jasa-layanan/{jasa_layanan}', [App\Http\Controllers\JasaLayananController::class, 'update'])->name('jasa-layanan.update');
        Route::patch('jasa-layanan/{jasa_layanan}/toggle-status', [App\Http\Controllers\JasaLayananController::class, 'toggleStatus'])->name('jasa-layanan.toggle-status');
        Route::delete('jasa-layanan/{jasa_layanan}', [App\Http\Controllers\JasaLayananController::class, 'destroy'])->name('jasa-layanan.destroy');
        Route::post('jasa-layanan/import', [App\Http\Controllers\JasaLayananController::class, 'importExcel'])->name('jasa-layanan.import');
        Route::get('jasa-layanan/template', [App\Http\Controllers\JasaLayananController::class, 'downloadTemplate'])->name('jasa-layanan.template');

        // Kategori Obat
        Route::get('farmasi/kategori', [App\Http\Controllers\KategoriObatController::class, 'index'])->name('farmasi.kategori.index');
        Route::post('farmasi/kategori', [App\Http\Controllers\KategoriObatController::class, 'store'])->name('farmasi.kategori.store');
        Route::put('farmasi/kategori/{id}', [App\Http\Controllers\KategoriObatController::class, 'update'])->name('farmasi.kategori.update');
        Route::delete('farmasi/kategori/{id}', [App\Http\Controllers\KategoriObatController::class, 'destroy'])->name('farmasi.kategori.destroy');

        // Farmasi / Data Obat & MBHP
        Route::get('farmasi', [App\Http\Controllers\ObatController::class, 'index'])->name('farmasi.index');
        Route::delete('farmasi/bulk-destroy', [App\Http\Controllers\ObatController::class, 'bulkDestroy'])->name('farmasi.bulk-destroy');
        Route::post('farmasi', [App\Http\Controllers\ObatController::class, 'store'])->name('farmasi.store');
        Route::put('farmasi/{farmasi}', [App\Http\Controllers\ObatController::class, 'update'])->name('farmasi.update');
        Route::delete('farmasi/{farmasi}', [App\Http\Controllers\ObatController::class, 'destroy'])->name('farmasi.destroy');
        Route::post('farmasi/import', [App\Http\Controllers\ObatController::class, 'importExcel'])->name('farmasi.import');
        Route::get('farmasi/template', [App\Http\Controllers\ObatController::class, 'downloadTemplate'])->name('farmasi.template');
    });

    // Menu Laporan (Super Admin & Pimpinan)
    Route::middleware(['role:Super Admin|Pimpinan'])->group(function () {
        Route::get('laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [App\Http\Controllers\LaporanController::class, 'export'])->name('laporan.export');
    });

    // Menu Manajemen User (Super Admin Only)
    Route::middleware(['role:Super Admin'])->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Manajemen Database
        Route::get('database', [DatabaseController::class, 'index'])->name('database.index');
        Route::post('database/backup', [DatabaseController::class, 'backup'])->name('database.backup');
        Route::get('database/backup/download/{filename}', [DatabaseController::class, 'downloadBackup'])->name('database.backup.download');
        Route::delete('database/backup/{filename}', [DatabaseController::class, 'deleteBackup'])->name('database.backup.destroy');
        Route::post('database/restore', [DatabaseController::class, 'restore'])->name('database.restore');
        Route::post('database/restore-file/{filename}', [DatabaseController::class, 'restoreFromFile'])->name('database.restore-file');
        Route::post('database/wipe', [DatabaseController::class, 'wipeData'])->name('database.wipe');
    });
});

// Logout
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [ProfileController::class, 'logout'])->name('profil.logout');
});

require __DIR__.'/settings.php';
