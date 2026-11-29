<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
    {
        $menus = Menu::orderBy('id_menu', 'desc')->get();

        return view('menu.index', compact('menus'));
    }

    // Form tambah menu
    public function create()
    {
        return view('menu.create');
    }

    // Simpan menu
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'status_menu' => 'required|in:Tersedia,Tidak Tersedia',
        ]);

        Menu::create($request->only([
            'nama_menu',
            'kategori',
            'harga',
            'status_menu'
        ]));

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    // Form edit menu
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        return view('menu.edit', compact('menu'));
    }

    // Update menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'status_menu' => 'required|in:Tersedia,Tidak Tersedia',
        ]);

        $menu = Menu::findOrFail($id);

        $menu->update($request->only([
            'nama_menu',
            'kategori',
            'harga',
            'status_menu'
        ]));

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // Hapus menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }
}
