<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Carbon\Carbon;

class AntreanController extends Controller
{
    /**
     * Halaman antrean pesanan self-order untuk petugas (Admin/Kasir).
     * Alur status sederhana: Masuk -> Selesai -> Sudah Diambil.
     */
    public function index()
    {
        return view('antrean.index');
    }

    /**
     * Data antrean dalam format JSON, diambil berkala oleh halaman antrean
     * supaya pesanan baru muncul tanpa refresh manual.
     */
    public function data()
    {
        $pesanans = Pesanan::with(['pelanggan', 'detail_pesanan.menu', 'transaksi.pembayaran'])
            ->where('sumber_pesanan', 'self-order')
            ->whereIn('status_pesanan', ['Masuk', 'Selesai'])
            ->orderBy('tanggal_pesanan', 'asc') // yang masuk duluan dibuat duluan
            ->get();

        $sudahDiambilHariIni = Pesanan::with(['pelanggan'])
            ->where('sumber_pesanan', 'self-order')
            ->where('status_pesanan', 'Sudah Diambil')
            ->whereDate('tanggal_pesanan', Carbon::today())
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'antrean' => $pesanans->map(fn ($p) => $this->formatPesanan($p))->values(),
            'sudah_diambil' => $sudahDiambilHariIni->map(fn ($p) => $this->formatPesanan($p))->values(),
        ]);
    }

    private function formatPesanan(Pesanan $pesanan): array
    {
        return [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_transaksi' => $pesanan->transaksi?->id_transaksi,
            'nama_pelanggan' => $pesanan->pelanggan->nama_pelanggan ?? 'Pelanggan Umum',
            'jam_masuk' => Carbon::parse($pesanan->tanggal_pesanan)->format('H:i'),
            'status' => $pesanan->status_pesanan,
            'total' => (float) $pesanan->total_pesanan,
            'items' => $pesanan->detail_pesanan->map(fn ($d) => [
                'nama_menu' => $d->menu->nama_menu ?? '-',
                'jumlah' => $d->jumlah,
            ])->values(),
        ];
    }

    /** Pesanan selesai dibuat, siap dipanggil namanya. */
    public function selesai($id)
    {
        $pesanan = Pesanan::where('sumber_pesanan', 'self-order')->findOrFail($id);

        if ($pesanan->status_pesanan !== 'Masuk') {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Pesanan ini tidak dalam status Masuk.'
            ], 422);
        }

        $pesanan->update(['status_pesanan' => 'Selesai']);

        return response()->json([
            'status' => 'sukses',
            'pesan' => 'Pesanan atas nama ' . ($pesanan->pelanggan->nama_pelanggan ?? '-') . ' selesai, silakan panggil namanya.'
        ]);
    }

    /** Pesanan sudah diserahkan ke pelanggan. */
    public function diambil($id)
    {
        $pesanan = Pesanan::where('sumber_pesanan', 'self-order')->findOrFail($id);

        if ($pesanan->status_pesanan !== 'Selesai') {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Pesanan harus berstatus Selesai dulu sebelum ditandai sudah diambil.'
            ], 422);
        }

        $pesanan->update(['status_pesanan' => 'Sudah Diambil']);

        return response()->json([
            'status' => 'sukses',
            'pesan' => 'Pesanan sudah diambil pelanggan.'
        ]);
    }

    /**
     * Halaman status untuk pelanggan self-order (tanpa login).
     * Menampilkan nama, nomor pesanan, dan status terkini.
     */
    public function statusPelanggan($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'detail_pesanan.menu'])
            ->where('sumber_pesanan', 'self-order')
            ->findOrFail($id);

        return view('self-order.status', compact('pesanan'));
    }
}