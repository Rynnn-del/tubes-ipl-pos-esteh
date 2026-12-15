<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\StokBahanBaku;
use App\Models\Transaksi;
use App\Models\Pesanan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        // 1. Omzet Hari Ini (hanya transaksi yang sudah Lunas)
        $omzetHariIni = Transaksi::whereDate('tanggal_transaksi', $hariIni)
            ->where('status_transaksi', 'Lunas')
            ->sum('total_bayar');

        // 2. Total Transaksi (semua waktu) + jumlah transaksi hari ini
        $totalTransaksi = Transaksi::count();
        $transaksiHariIni = Transaksi::whereDate('tanggal_transaksi', $hariIni)->count();

        // 3. Jumlah Menu + jumlah menu yang masih Tersedia
        $jumlahMenu = Menu::count();
        $menuTersedia = Menu::where('status_menu', 'Tersedia')->count();

        // 4. Total Stok Bahan Baku (jumlah semua stok) + jumlah jenis bahan
        // Catatan: satuannya beda-beda (Pcs, Gram, dll) jadi angka ini
        // adalah penjumlahan mentah seluruh jumlah_stok.
        $totalStok = StokBahanBaku::sum('jumlah_stok');
        $jumlahJenisBahan = StokBahanBaku::count();

        // 5 transaksi terbaru (dengan pelanggan + metode bayar)
        $transaksiTerbaru = Transaksi::with(['pesanan.pelanggan', 'pembayaran', 'user'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->limit(5)
            ->get();

        // Grafik omzet 7 hari terakhir (termasuk hari ini)
        $omzetPerHari = Transaksi::selectRaw('DATE(tanggal_transaksi) as tanggal, SUM(total_bayar) as omzet')
            ->where('status_transaksi', 'Lunas')
            ->whereDate('tanggal_transaksi', '>=', Carbon::today()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $chartLabels[] = $tgl->format('d M');
            $row = $omzetPerHari->get($tgl->toDateString());
            $chartData[] = $row ? (float) $row->omzet : 0;
        }

        // Antrean self-order yang belum selesai dibuat
        $antreanMasuk = Pesanan::where('sumber_pesanan', 'self-order')
            ->where('status_pesanan', 'Masuk')
            ->count();
        $antreanSiap = Pesanan::where('sumber_pesanan', 'self-order')
            ->where('status_pesanan', 'Selesai')
            ->count();

        return view('dashboard', compact(
            'hariIni',
            'omzetHariIni',
            'totalTransaksi',
            'transaksiHariIni',
            'jumlahMenu',
            'menuTersedia',
            'totalStok',
            'jumlahJenisBahan',
            'transaksiTerbaru',
            'chartLabels',
            'chartData',
            'antreanMasuk',
            'antreanSiap'
        ));
    }
}