
@extends('layouts.app')

@section('title', 'Manajemen Stok - POS Es Teh')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">
                Manajemen Stok Bahan Baku
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola persediaan bahan baku Es Teh.
            </p>
        </div>

        <a href="{{ route('stok.create') }}"
           class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
            + Tambah Stok
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-emerald-600 text-white">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Nama Bahan</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Stok</th>
                        <th class="px-5 py-4 font-semibold">Satuan</th>
                        <th class="px-5 py-4 font-semibold">Batas Minimum</th>
                        <th class="px-5 py-4 font-semibold">Status Stok</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($stoks as $stok)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4 text-slate-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $stok->nama_bahan }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ number_format($stok->jumlah_stok, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $stok->satuan }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ number_format($stok->batas_minimum, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($stok->jumlah_stok <= $stok->batas_minimum)
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('stok.edit', $stok->id_stok) }}"
                                       class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('stok.destroy', $stok->id_stok) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus stok ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
