<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StokBahanBakuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AntreanController;

// Halaman utama langsung ke Self-Order (pelanggan).
// Petugas membuka /kasir secara langsung (wajib login).
Route::get('/', function () {
    return redirect('/self-order');
});

// Mode 1 — Self-Order: pelanggan pesan & bayar sendiri via QRIS (tanpa login)
Route::get('/self-order', [TransaksiController::class, 'selfOrder'])->name('self-order.index');
Route::post('/self-order/bayar', [TransaksiController::class, 'store'])
    ->defaults('mode', 'self-order')->name('self-order.bayar');

// Mode 2 — Kasir: petugas input pesanan, pembayaran Cash (wajib login Admin/Kasir)
Route::middleware(['auth', 'role:Admin,Kasir'])->group(function () {
    Route::get('/kasir', [TransaksiController::class, 'kasir'])->name('kasir.index');
    Route::post('/kasir/bayar', [TransaksiController::class, 'store'])
        ->defaults('mode', 'kasir')->name('kasir.bayar');
});

// Struk dapat dibuka pelanggan (bukti pesanan self-order) maupun kasir
Route::get('/struk/{id}', [StrukController::class, 'cetak'])->name('struk.cetak');

// Status pesanan self-order untuk pelanggan (tanpa login, auto-refresh)
Route::get('/pesanan/{id}/status', [AntreanController::class, 'statusPelanggan'])->name('pesanan.status');

// Antrean pesanan self-order untuk petugas (Admin/Kasir):
// Masuk -> Selesai (siap dipanggil) -> Sudah Diambil
Route::middleware(['auth', 'role:Admin,Kasir'])->group(function () {
    Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
    Route::get('/antrean/data', [AntreanController::class, 'data'])->name('antrean.data');
    Route::post('/antrean/{pesanan}/selesai', [AntreanController::class, 'selesai'])->name('antrean.selesai');
    Route::post('/antrean/{pesanan}/diambil', [AntreanController::class, 'diambil'])->name('antrean.diambil');
});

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