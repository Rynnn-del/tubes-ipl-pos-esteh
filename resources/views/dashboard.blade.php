@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Dashboard
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Ringkasan penjualan Es Teh Nusantara — {{ $hariIni->format('d M Y') }}.
            </p>
        </div>

        <a href="{{ url('/kasir') }}"
           class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
            Buka Kasir
        </a>
    </div>

    <!-- 4 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">

        <!-- Omzet Hari Ini -->
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                Omzet Hari Ini
            </p>
            <p class="text-2xl font-bold text-emerald-700 mt-2">
                Rp {{ number_format($omzetHariIni, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                {{ $transaksiHariIni }} transaksi hari ini
            </p>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                Total Transaksi
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2">
                {{ number_format($totalTransaksi, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Sepanjang waktu
            </p>
        </div>

        <!-- Jumlah Menu -->
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                Jumlah Menu
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2">
                {{ $jumlahMenu }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                {{ $menuTersedia }} menu tersedia
            </p>
        </div>

        <!-- Total Stok Bahan Baku -->
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                Total Stok Bahan Baku
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2">
                {{ number_format($totalStok, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Dari {{ $jumlahJenisBahan }} jenis bahan
            </p>
        </div>

    </div>

    <!-- Grafik Penjualan 7 Hari Terakhir -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden mb-6">
        <div class="p-5 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">
                Penjualan 7 Hari Terakhir
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Omzet harian dari transaksi yang sudah Lunas.
            </p>
        </div>
        <div class="p-5">
            <div class="relative h-64">
                <canvas id="grafikPenjualan"></canvas>
            </div>
        </div>
    </div>

    <!-- 5 Transaksi Terbaru -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-800">
                    Transaksi Terbaru
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    5 transaksi terakhir yang masuk.
                </p>
            </div>
            <a href="{{ route('laporan.transaksi') }}"
               class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition">
                Lihat Laporan Lengkap &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-emerald-50 text-emerald-800">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">ID</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Metode</th>
                        <th class="px-5 py-4 font-semibold">Total</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($transaksiTerbaru as $transaksi)
                        <tr class="hover:bg-emerald-50/40 transition">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                #{{ $transaksi->id_transaksi }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y, H:i') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $transaksi->pesanan?->pelanggan?->nama_pelanggan ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $transaksi->pembayaran?->metode_pembayaran ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($transaksi->status_transaksi == 'Lunas')
                                    <span class="inline-flex px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                        {{ $transaksi->status_transaksi }}
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('grafikPenjualan');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Omzet (Rp)',
                data: @json($chartData),
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.12)',
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#059669',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (item) {
                            return 'Rp ' + item.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

@endsection