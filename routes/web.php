<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StokBahanBakuController;
use App\Http\Controllers\DashboardController;

// Halaman utama langsung ke layar pemesanan (tanpa login)
Route::get('/', function () {
    return redirect('/kasir');
});

// Rute Publik (Pelanggan bisa pesan & cetak struk tanpa login)
Route::get('/kasir', [TransaksiController::class, 'index'])->name('kasir.index');
Route::post('/kasir/bayar', [TransaksiController::class, 'store'])->name('kasir.bayar');
Route::get('/struk/{id}', [StrukController::class, 'cetak'])->name('struk.cetak');

// Rute Login (Khusus Admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Rute Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rute Khusus Admin (Wajib Login)
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi'])->name('laporan.transaksi');

    // Route CRUD Menu & Stok (Nabila)
    Route::resource('menu', MenuController::class);
    Route::resource('stok', StokBahanBakuController::class);
});
