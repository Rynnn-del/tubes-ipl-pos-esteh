
@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Manajemen Menu
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola daftar menu dan harga produk Es Teh Nusantara.
            </p>
        </div>

        <a href="{{ route('menu.create') }}"
           class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
            + Tambah Menu
        </a>
    </div>

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Menu -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">
                Daftar Menu
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Total {{ $menus->count() }} menu terdaftar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-emerald-50 text-emerald-800">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Nama Menu</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Harga</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($menus as $menu)
                        <tr class="hover:bg-emerald-50/40 transition">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $menu->nama_menu }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $menu->kategori }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($menu->status_menu == 'Tersedia')
                                    <span class="inline-flex px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('menu.edit', $menu->id_menu) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs font-medium transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('menu.destroy', $menu->id_menu) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs font-medium transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
