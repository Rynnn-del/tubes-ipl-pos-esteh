
@extends('layouts.app')

@section('title', 'Edit Menu - POS Es Teh')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Edit Menu Es Teh</h2>
        <p class="text-sm text-slate-500 mt-1">
            Ubah informasi menu yang sudah tersedia.
        </p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        @if($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('menu.update', $menu->id_menu) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Menu
                </label>
                <input
                    type="text"
                    name="nama_menu"
                    value="{{ old('nama_menu', $menu->nama_menu) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Kategori
                </label>
                <input
                    type="text"
                    name="kategori"
                    value="{{ old('kategori', $menu->kategori) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Harga
                </label>
                <input
                    type="number"
                    name="harga"
                    min="0"
                    step="0.01"
                    value="{{ old('harga', $menu->harga) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Status Menu
                </label>
                <select
                    name="status_menu"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
                    <option value="Tersedia"
                        {{ old('status_menu', $menu->status_menu) == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="Tidak Tersedia"
                        {{ old('status_menu', $menu->status_menu) == 'Tidak Tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition"
                >
                    Update Menu
                </button>

                <a
                    href="{{ route('menu.index') }}"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-5 py-2.5 rounded-lg text-sm transition"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
