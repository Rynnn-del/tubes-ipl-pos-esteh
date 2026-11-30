@extends('layouts.app')

@section('title', 'Laporan Penjualan - Es Teh Nusantara')

@section('content')

<style>
    @media print {
        aside,
        .no-print {
            display: none !important;
        }

        main {
            padding: 0 !important;
            overflow: visible !important;
        }

        body {
            background: white !important;
        }

        .print-area {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        table {
            width: 100% !important;
        }

        .print-title {
            display: block !important;
        }
    }

    .print-title {
        display: none;
    }
</style>

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-emerald-600">
                PANEL ADMIN / LAPORAN
            </p>

            <h1 class="text-2xl font-bold text-slate-900 mt-1">
                Laporan Penjualan
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Riwayat dan rekap transaksi penjualan Es Teh Nusantara.
            </p>
        </div>

        <button
            type="button"
            onclick="window.print()"
            class="no-print inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-sm">
            Cetak Laporan
        </button>
    </div>

    {{-- Judul khusus saat dicetak --}}
    <div class="print-title">
        <h2 class="text-xl font-bold text-center">
            LAPORAN PENJUALAN ES TEH NUSANTARA
        </h2>
        <p class="text-center text-sm text-slate-500 mt-1">
            Dicetak pada {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Transaksi
            </p>

            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $transaksis->count() }}
            </h2>

            <p class="text-xs text-slate-400 mt-1">
                Transaksi sesuai filter
            </p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Pendapatan
            </p>

            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                Rp {{ number_format($transaksis->sum('total_bayar'), 0, ',', '.') }}
            </h2>

            <p class="text-xs text-slate-400 mt-1">
                Pendapatan sesuai filter
            </p>
        </div>

    </div>

    {{-- Filter --}}
    <div class="no-print bg-white rounded-xl border border-slate-200 p-5 shadow-sm">

        <div class="mb-4">
            <h2 class="font-bold text-slate-800">
                Filter Laporan
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Cari transaksi berdasarkan ID, pelanggan, atau tanggal.
            </p>
        </div>

        <form action="{{ url('/laporan/transaksi') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">

            <div class="xl:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Pencarian
                </label>

                <input
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="ID transaksi atau nama pelanggan"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    name="tanggal_awal"
                    value="{{ request('tanggal_awal') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                    Cari
                </button>

                <a
                    href="{{ url('/laporan/transaksi') }}"
                    class="rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-200 transition">
                    Reset
                </a>
            </div>

        </form>

        <p class="text-xs text-slate-400 mt-3">
            Tips: Untuk laporan harian, isi tanggal awal dan tanggal akhir dengan tanggal yang sama.
        </p>

    </div>

    {{-- Tabel transaksi --}}
    <div class="print-area bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-slate-800">
                Data Transaksi
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Daftar transaksi penjualan Es Teh Nusantara.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-emerald-50 text-emerald-800 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">ID Transaksi</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Pembayaran</th>
                        <th class="px-5 py-4">Total Bayar</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="no-print px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($transaksis as $transaksi)

                        <tr class="hover:bg-emerald-50/40 transition">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                #{{ $transaksi->id_transaksi }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $transaksi->pesanan->pelanggan->nama_pelanggan ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $transaksi->user->nama ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $transaksi->pembayaran->metode_pembayaran ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    {{ $transaksi->status_transaksi }}
                                </span>
                            </td>

                            <td class="no-print px-5 py-4">
                                <a
                                    href="{{ url('/struk/' . $transaksi->id_transaksi) }}"
                                    target="_blank"
                                    class="inline-flex rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition whitespace-nowrap">
                                    Cetak Struk
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">

                                <p class="font-medium text-slate-500">
                                    Belum ada data transaksi.
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    Silakan ubah filter atau lakukan transaksi terlebih dahulu.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
