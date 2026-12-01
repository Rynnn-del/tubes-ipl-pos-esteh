<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - POS Es Teh Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-slate-50 to-teal-50 text-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white border border-slate-200/80 rounded-2xl p-8 shadow-lg shadow-slate-200/50">
        <div class="text-center mb-7">
            <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-emerald-600 text-white mb-3.5 shadow-md shadow-emerald-600/20">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Es Teh Nusantara</h1>
            <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan akun kasir atau admin.</p>
        </div>

        @if ($errors->any() || session('error'))
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs font-medium text-red-600">
                {{ $errors->first() ?: session('error') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus placeholder="Masukkan username"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi"
                           class="w-full px-4 py-2.5 pr-16 rounded-xl border border-slate-300 text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 transition">
                    <button type="button" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.textContent=p.type==='text'?'Sembunyi':'Lihat'"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-500 hover:text-emerald-600 cursor-pointer">
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 mt-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-semibold text-sm rounded-xl shadow-sm transition cursor-pointer">
                Masuk 
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">&copy; {{ date('Y') }} Sistem Kasir &amp; Self-Order Es Teh</p>
    </div>

</body>
</html>