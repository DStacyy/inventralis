<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LupaPasswordController;
use App\Livewire\BarangIndex;
use App\Livewire\MutasiIndex;
use App\Livewire\ProfilSaya;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekapController;
use App\Livewire\LogHapusIndex;
use App\Livewire\PenggunaIndex;

Route::middleware('guest')->group(function () {
    Route::get('/lupa-password', [LupaPasswordController::class, 'form'])->name('lupa-password');
    Route::post('/lupa-password', [LupaPasswordController::class, 'kirim'])->name('lupa-password.kirim');
});

Route::middleware(['auth', 'wajib.sandi'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('beranda');
    Route::get('/barang', BarangIndex::class)->name('barang.index');
    Route::get('/mutasi', MutasiIndex::class)->name('mutasi.index');
    Route::get('/rekap/unduh', [RekapController::class, 'unduh'])->name('rekap.unduh');
    Route::get('/rekap/pdf', [RekapController::class, 'pdf'])->name('rekap.pdf');
    Route::get('/log-hapus', LogHapusIndex::class)->name('log.index');
    Route::get('/profil', ProfilSaya::class)->name('profil.index');
    Route::get('/pengguna', PenggunaIndex::class)
        ->middleware('peran:admin')
        ->name('pengguna.index');
});