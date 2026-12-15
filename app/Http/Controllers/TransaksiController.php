<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // Mode Self-Order: pelanggan pesan sendiri, wajib isi nama, bayar QRIS (tanpa login)
    public function selfOrder()
    {
        $menus = Menu::where('status_menu', 'Tersedia')->get();
        $mode = 'self-order';
        return view('self-order.index', compact('menus', 'mode'));
    }

    // Mode Kasir: petugas yang input, bayar Cash (rute dilindungi login)
    public function kasir()
    {
        $menus = Menu::where('status_menu', 'Tersedia')->get();
        $mode = 'kasir';
        return view('kasir.index', compact('menus', 'mode'));
    }

    public function store(Request $request, string $mode = 'kasir')
    {
        if (empty($request->items)) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Keranjang masih kosong, pilih minimal 1 minuman.'
            ], 422);
        }

        // Metode bayar dikunci oleh mode, bukan dipilih bebas oleh klien:
        // self-order hanya QRIS, kasir hanya Cash.
        $metodeWajib = $mode === 'self-order' ? 'QRIS' : 'Cash';
        if ($request->filled('metode_pembayaran') && $request->metode_pembayaran !== $metodeWajib) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => $mode === 'self-order'
                    ? 'Self-Order hanya menerima pembayaran QRIS.'
                    : 'Pembayaran di kasir hanya menerima uang tunai (Cash).'
            ], 422);
        }

        $totalHarga = (float) $request->total_harga;
        if ($metodeWajib === 'QRIS') {
            // QRIS selalu dibayar pas sebesar total belanja
            $nominalBayar = $totalHarga;
        } else {
            $nominalBayar = (float) $request->nominal_bayar;
            if ($nominalBayar < $totalHarga) {
                return response()->json([
                    'status' => 'gagal',
                    'pesan' => 'Uang yang diterima masih kurang dari total bayar.'
                ], 422);
            }
        }

        // Nama pelanggan: WAJIB untuk self-order (dipanggil kasir saat pesanan siap),
        // opsional untuk kasir. Nama yang diisi benar-benar disimpan ke tabel pelanggan.
        $namaPelanggan = trim((string) $request->input('nama_pelanggan', ''));
        if ($mode === 'self-order' && $namaPelanggan === '') {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Isi nama Anda terlebih dahulu, nama ini akan dipanggil kasir saat pesanan siap.'
            ], 422);
        }
        if (mb_strlen($namaPelanggan) > 100) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Nama pelanggan maksimal 100 karakter.'
            ], 422);
        }

        $userId = Auth::id() ?? 2; // Jika pelanggan pesan tanpa login, pakai ID kasir default (2)

        DB::beginTransaction();
        try {
            // A. Simpan/cari data pelanggan berdasarkan nama yang diisi
            if ($namaPelanggan !== '') {
                $pelanggan = Pelanggan::firstOrCreate(
                    ['nama_pelanggan' => $namaPelanggan],
                    ['no_hp' => '-', 'alamat' => '-']
                );
                $idPelanggan = $pelanggan->id_pelanggan;
            } else {
                $idPelanggan = $request->id_pelanggan ?? 1; // Pelanggan Umum
            }

            // B. Buat Data Pesanan Baru
            // Self-order masuk antrean (status Masuk), pesanan kasir langsung Selesai.
            $pesanan = Pesanan::create([
                'id_pelanggan' => $idPelanggan,
                'id_user' => $userId,
                'tanggal_pesanan' => now(),
                'status_pesanan' => $mode === 'self-order' ? 'Masuk' : 'Selesai',
                'sumber_pesanan' => $mode,
                'total_pesanan' => $request->total_harga
            ]);

            // C. Simpan Detail Pesanan
            foreach ($request->items as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $item['id_menu'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => $item['jumlah'] * $item['harga']
                ]);
            }

            // D. Catat ke Tabel Transaksi
            $transaksi = Transaksi::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_user' => $userId,
                'tanggal_transaksi' => now(),
                'total_bayar' => $request->total_harga,
                'status_transaksi' => 'Lunas'
            ]);

            // E. Catat Metode Pembayaran
            Pembayaran::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'metode_pembayaran' => $metodeWajib, // dikunci mode: self-order=QRIS, kasir=Cash
                'nominal_bayar' => $nominalBayar,
                'status_pembayaran' => 'Sukses'
            ]);

            DB::commit();
            return response()->json([
                'status' => 'sukses',
                'pesan' => 'Transaksi Berhasil Disimpan!',
                'id_transaksi' => $transaksi->id_transaksi,
                'id_pesanan' => $pesanan->id_pesanan,
                'nama_pelanggan' => $namaPelanggan !== '' ? $namaPelanggan : 'Pelanggan Umum',
                'status_pesanan' => $pesanan->status_pesanan
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'gagal',
                'pesan' => $e->getMessage()
            ], 500);
        }
    }
}