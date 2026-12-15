<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Status diperbarui otomatis tiap 5 detik --}}
    <meta http-equiv="refresh" content="5">
    <title>Status Pesanan - Es Teh Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-4 flex items-center gap-3.5">
            <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-600 text-white shadow-sm shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </div>
            <div>
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Self-Order</span>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">Es Teh Nusantara</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-2xl mx-auto px-4 sm:px-6 py-10">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm text-center">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pesanan #{{ $pesanan->id_pesanan }} atas nama</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">
                {{ $pesanan->pelanggan->nama_pelanggan ?? 'Pelanggan' }}
            </h2>

            @if($pesanan->status_pesanan === 'Masuk')
                <div class="mt-6 bg-amber-50 border border-amber-200 rounded-2xl px-5 py-5">
                    <p class="text-lg font-bold text-amber-800">Pesanan Anda sedang disiapkan</p>
                    <p class="text-sm text-amber-700 mt-1">
                        Pembayaran QRIS sudah kami terima. Mohon tunggu,
                        nama Anda akan dipanggil kasir saat pesanan selesai.
                    </p>
                </div>
            @elseif($pesanan->status_pesanan === 'Selesai')
                <div class="mt-6 bg-emerald-50 border-2 border-emerald-500 rounded-2xl px-5 py-5">
                    <p class="text-xl font-extrabold text-emerald-800">Pesanan Anda sudah siap!</p>
                    <p class="text-sm text-emerald-700 mt-1">
                        Silakan menuju kasir dan sebutkan nama Anda untuk mengambil pesanan.
                    </p>
                </div>
            @else
                <div class="mt-6 bg-slate-50 border border-slate-200 rounded-2xl px-5 py-5">
                    <p class="text-lg font-bold text-slate-800">Pesanan sudah diambil</p>
                    <p class="text-sm text-slate-500 mt-1">Terima kasih sudah memesan di Es Teh Nusantara. Selamat menikmati!</p>
                </div>
            @endif

            <div class="text-left mt-6 pt-5 border-t border-slate-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Isi Pesanan</p>
                <ul class="space-y-1.5 text-sm">
                    @foreach($pesanan->detail_pesanan as $detail)
                        <li class="flex justify-between">
                            <span>{{ $detail->menu->nama_menu ?? '-' }}</span>
                            <span class="font-semibold">x{{ $detail->jumlah }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex justify-between mt-3 pt-3 border-t border-slate-100 font-bold">
                    <span>Total (QRIS, Lunas)</span>
                    <span class="text-emerald-700">Rp {{ number_format($pesanan->total_pesanan, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-2 mt-7">
                <a href="{{ url('/self-order') }}"
                   class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
                    Pesan Lagi
                </a>
            </div>

            <p class="text-[11px] text-slate-400 mt-6">Halaman ini memperbarui status secara otomatis.</p>
        </div>
    </main>
</body>
</html>