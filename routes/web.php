<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KartuBerobatController;
use App\Http\Controllers\PemeriksaanController;

Route::get('/', function () {
    return redirect()->route('pasien.index');
});

// Routing Pasien
Route::get('/pasien', [PasienController::class, 'index'])
    ->name('pasien.index');

Route::get('/pasien/create', [PasienController::class, 'create'])
    ->name('pasien.create');

Route::post('/pasien', [PasienController::class, 'store'])
    ->name('pasien.store');

Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])
    ->name('pasien.edit');

Route::put('/pasien/{pasien}', [PasienController::class, 'update'])
    ->name('pasien.update');

Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])
    ->name('pasien.destroy');

Route::get('/pasien/{pasien}/riwayat', [PasienController::class, 'riwayat'])
    ->name('pasien.riwayat');

// Routing Kartu Berobat
Route::resource('kartu-berobat', KartuBerobatController::class)
    ->except(['show']);

// Routing Dokter
Route::resource('dokter', DokterController::class)
    ->except(['show']);

// Routing Pemeriksaan
Route::resource('pemeriksaan', PemeriksaanController::class)
    ->except(['show']);