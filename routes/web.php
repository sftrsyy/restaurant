<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\waitersController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'index'])->name('auth.index');
Route::post('/login', [AuthController::class, 'store'])->name('auth.store');
Route::post('/logout', [AuthController::class, 'destroy'])->name('auth.destroy');
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/lasir/dashboard', [KasirController::class, 'index'])->name('kasir.dashboard');
Route::get('/owner/dashboard', [OwnerController::class, 'index'])->name('owner.dashboard');
Route::get('/waiters/dashboard', [waitersController::class, 'index'])->name('waiters.dashboard');

// Pesanan Routes
Route::resource('pesanan', PesananController::class);
Route::get('/pesanan/by-pelanggan/{idpelanggan}', [PesananController::class, 'getByPelanggan'])->name('pesanan.byPelanggan');

// Menu Routes
Route::resource('menu', MenuController::class);

// Meja Routes
Route::resource('meja', MejaController::class);

// Pelanggan Routes
Route::resource('pelanggan', PelangganController::class);

// Transaksi Routes
Route::resource('transaksi', TransaksiController::class);
Route::get('/transaksi/{id}/download-pdf', [TransaksiController::class, 'downloadPDF'])->name('transaksi.download-pdf');

// Laporan Routes
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/download-pdf', [LaporanController::class, 'downloadPDF'])->name('laporan.download-pdf');

