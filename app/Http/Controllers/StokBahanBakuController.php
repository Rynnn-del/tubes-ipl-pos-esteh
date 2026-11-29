<?php

namespace App\Http\Controllers;

use App\Models\StokBahanBaku;
use Illuminate\Http\Request;

class StokBahanBakuController extends Controller
{
    // Menampilkan daftar stok
    public function index()
    {
        $stoks = StokBahanBaku::orderBy('id_stok', 'desc')->get();

        return view('stok.index', compact('stoks'));
    }

    // Form tambah stok
    public function create()
    {
        return view('stok.create');
    }

    // Menyimpan stok baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'jumlah_stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        StokBahanBaku::create([
            'nama_bahan' => $request->nama_bahan,
            'jumlah_stok' => $request->jumlah_stok,
            'satuan' => $request->satuan,
            'batas_minimum' => $request->batas_minimum,
            'tanggal_update' => now(),
        ]);

        return redirect()->route('stok.index')
            ->with('success', 'Stok berhasil ditambahkan!');
    }

    // Form edit stok
    public function edit($id)
    {
        $stok = StokBahanBaku::findOrFail($id);

        return view('stok.edit', compact('stok'));
    }

    // Memperbarui stok
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'jumlah_stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        $stok = StokBahanBaku::findOrFail($id);

        $stok->update([
            'nama_bahan' => $request->nama_bahan,
            'jumlah_stok' => $request->jumlah_stok,
            'satuan' => $request->satuan,
            'batas_minimum' => $request->batas_minimum,
            'tanggal_update' => now(),
        ]);

        return redirect()->route('stok.index')
            ->with('success', 'Stok berhasil diperbarui!');
    }

    // Menghapus stok
    public function destroy($id)
    {
        $stok = StokBahanBaku::findOrFail($id);

        $stok->delete();

        return redirect()->route('stok.index')
            ->with('success', 'Data stok berhasil dihapus!');
    }
}
