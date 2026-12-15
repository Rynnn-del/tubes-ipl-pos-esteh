<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Es Teh Nusantara — Pilih Cara Pemesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-600 text-white shadow-sm shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Selamat Datang</span>
                    <h1 class="text-xl font-bold text-slate-900 leading-tight">Es Teh Nusantara</h1>
                </div>
            </div>

            @if(Auth::check() && Auth::user()->role === 'Admin')
                <a href="{{ url('/admin/dashboard') }}" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                    Panel Admin
                </a>
            @endif
        </div>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 py-10">
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Mau pesan dengan cara apa?</h2>
            <p class="text-sm text-slate-500 mt-2">Pilih salah satu — menu dan harga sama, bedanya cara membayar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Mode 1: Self-Order QRIS (tanpa login) --}}
            <a href="{{ url('/self-order') }}"
               class="group bg-white border-2 border-emerald-600 rounded-2xl p-6 sm:p-8 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                    Tanpa Antre ke Kasir
                </span>
                <h3 class="text-2xl font-bold text-slate-900 mt-4">Self-Order</h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Pesan sendiri dari layar ini, lalu bayar langsung menggunakan
                    <span class="font-semibold text-emerald-700">QRIS</span>.
                    Tidak perlu login, tidak perlu uang tunai.
                </p>
                <span class="inline-flex items-center gap-2 mt-6 px-5 py-3 bg-emerald-600 group-hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
                    Pesan &amp; Bayar QRIS
                </span>
            </a>

            {{-- Mode 2: Kasir Cash (wajib login petugas) --}}
            <a href="{{ url('/kasir') }}"
               class="group bg-white border-2 border-slate-300 rounded-2xl p-6 sm:p-8 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-100 text-slate-600">
                    Khusus Petugas
                </span>
                <h3 class="text-2xl font-bold text-slate-900 mt-4">Pesan di Kasir</h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Pesanan diinput oleh petugas kasir dan dibayar
                    <span class="font-semibold text-slate-800">tunai (Cash)</span>,
                    lengkap dengan hitung kembalian. Petugas wajib login terlebih dahulu.
                </p>
                <span class="inline-flex items-center gap-2 mt-6 px-5 py-3 bg-slate-900 group-hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition">
                    Masuk Layar Kasir
                </span>
            </a>
        </div>

        <p class="text-center text-xs text-slate-400 mt-8">
            Pelanggan yang membayar tunai silakan menuju kasir — petugas akan menginputkan pesanan Anda.
        </p>
    </main>

    <footer class="py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Sistem Kasir &amp; Self-Order Es Teh Nusantara
    </footer>
</body>
</html>