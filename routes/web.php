<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\SimpananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
    Route::resource('simpanan', SimpananController::class)->parameters([
        'simpanan' => 'simpanan'
    ]);
    Route::resource('pinjaman', PinjamanController::class)->parameters([
        'pinjaman' => 'pinjaman'
    ]);
    Route::resource('angsuran', AngsuranController::class)->parameters([
        'angsuran' => 'angsuran'
    ]);

    Route::prefix('laporan')->group(function () {
        Route::get('anggota', [LaporanController::class, 'anggota'])->name('laporan.anggota');
        Route::get('simpanan', [LaporanController::class, 'simpanan'])->name('laporan.simpanan');
        Route::get('pinjaman', [LaporanController::class, 'pinjaman'])->name('laporan.pinjaman');
        Route::get('angsuran', [LaporanController::class, 'angsuran'])->name('laporan.angsuran');
    });
});