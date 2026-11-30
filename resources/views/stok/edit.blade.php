
@extends('layouts.app')

@section('title', 'Edit Stok - POS Es Teh')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">
            Edit Stok Bahan Baku
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi persediaan bahan baku Es Teh.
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

        <form action="{{ route('stok.update', $stok->id_stok) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Bahan
                </label>
                <input
                    type="text"
                    name="nama_bahan"
                    value="{{ old('nama_bahan', $stok->nama_bahan) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Jumlah Stok
                </label>
                <input
                    type="number"
                    name="jumlah_stok"
                    min="0"
                    step="1"
                    value="{{ old('jumlah_stok', $stok->jumlah_stok) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Satuan
                </label>
                <input
                    type="text"
                    name="satuan"
                    placeholder="Contoh: Kg, Liter, Pcs"
                    value="{{ old('satuan', $stok->satuan) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Batas Minimum
                </label>
                <input
                    type="number"
                    name="batas_minimum"
                    min="0"
                    step="1"
                    value="{{ old('batas_minimum', $stok->batas_minimum) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition"
                >
                    Update Stok
                </button>

                <a
                    href="{{ route('stok.index') }}"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-5 py-2.5 rounded-lg text-sm transition"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
