<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $menus = Menu::where('status_menu', 'Tersedia')->get();
        return view('kasir.index', compact('menus'));
    }

    public function store(Request $request)
    {
        if (empty($request->items)) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Keranjang masih kosong, pilih minimal 1 minuman.'
            ], 422);
        }

        $userId = Auth::id() ?? 2; // Jika pelanggan pesan tanpa login, pakai ID kasir default (2)

        DB::beginTransaction();
        try {
            // A. Buat Data Pesanan Baru
            $pesanan = Pesanan::create([
                'id_pelanggan' => $request->id_pelanggan ?? 1,
                'id_user' => $userId,
                'tanggal_pesanan' => now(),
                'status_pesanan' => 'Selesai',
                'total_pesanan' => $request->total_harga
            ]);

            // B. Simpan Detail Pesanan
            foreach ($request->items as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $item['id_menu'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => $item['jumlah'] * $item['harga']
                ]);
            }

            // C. Catat ke Tabel Transaksi
            $transaksi = Transaksi::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_user' => $userId,
                'tanggal_transaksi' => now(),
                'total_bayar' => $request->total_harga,
                'status_transaksi' => 'Lunas'
            ]);

            // D. Catat Metode Pembayaran
            Pembayaran::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'metode_pembayaran' => $request->metode_pembayaran, // Cash / QRIS
                'nominal_bayar' => $request->nominal_bayar,
                'status_pembayaran' => 'Sukses'
            ]);

            DB::commit();
            return response()->json([
                'status' => 'sukses',
                'pesan' => 'Transaksi Berhasil Disimpan!',
                'id_transaksi' => $transaksi->id_transaksi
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