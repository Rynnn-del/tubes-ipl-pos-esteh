<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Antrean Self-Order - Es Teh Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Panel Petugas</span>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">Antrean Pesanan Self-Order</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pesanan masuk otomatis tiap 10 detik. Alur: Masuk &rarr; Selesai &rarr; Sudah Diambil.</p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold">
                <a href="{{ url('/kasir') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition">Layar Kasir (Cash)</a>
                @if(Auth::check() && Auth::user()->role === 'Admin')
                    <a href="{{ url('/admin/dashboard') }}" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white transition">Panel Admin</a>
                @endif
                <span class="text-slate-600">{{ Auth::user()->nama ?? '' }} ({{ Auth::user()->role ?? '' }})</span>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 transition cursor-pointer">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6">
        <div id="ringkasan" class="grid grid-cols-2 gap-3 mb-6"></div>

        <h2 class="text-base font-bold text-slate-900 mb-3">Antrean Aktif</h2>
        <div id="daftarAntrean" class="space-y-3">
            <p class="text-sm text-slate-400 py-10 text-center">Memuat antrean...</p>
        </div>

        <h2 class="text-base font-bold text-slate-900 mt-10 mb-3">Sudah Diambil Hari Ini</h2>
        <div id="daftarDiambil" class="space-y-2"></div>
    </main>

    <script>
        const $ = id => document.getElementById(id);
        const formatRupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        function escapeHtml(teks) {
            const div = document.createElement('div');
            div.textContent = teks ?? '';
            return div.innerHTML;
        }

        function kartuPesanan(p) {
            const selesai = p.status === 'Selesai';
            const items = p.items.map(i =>
                `<li class="flex justify-between text-sm"><span>${escapeHtml(i.nama_menu)}</span><span class="font-semibold">x${i.jumlah}</span></li>`
            ).join('');

            const tombol = selesai
                ? `<button onclick="panggilNama('${escapeHtml(p.nama_pelanggan).replace(/'/g, "\\'")}')"
                           class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl cursor-pointer">
                       Panggil Nama
                   </button>
                   ${p.id_transaksi ? `<a href="/struk/${p.id_transaksi}" target="_blank"
        class="px-4 py-2.5 border border-slate-300 hover:bg-slate-100 text-slate-700 text-sm font-semibold rounded-xl">
    Cetak Struk
</a>` : ''}
                   <button onclick="ubahStatus(${p.id_pesanan}, 'diambil')"
                           class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl cursor-pointer">
                       Sudah Diambil
                   </button>`
                : `<button onclick="ubahStatus(${p.id_pesanan}, 'selesai')"
                           class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl cursor-pointer">
                       Pesanan Selesai Dibuat
                   </button>`;

            return `
            <article class="bg-white border-2 ${selesai ? 'border-emerald-500' : 'border-slate-200'} rounded-2xl p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider ${selesai ? 'text-emerald-600' : 'text-amber-600'}">
                            ${selesai ? 'Selesai — Siap Dipanggil' : 'Masuk — Menunggu Dibuat'}
                        </p>
                        <h3 class="text-2xl font-extrabold text-slate-900 leading-tight">${escapeHtml(p.nama_pelanggan)}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pesanan #${p.id_pesanan} &middot; masuk pukul ${p.jam_masuk} &middot; Self-Order QRIS (sudah lunas)</p>
                    </div>
                    <p class="text-lg font-bold text-emerald-700">${formatRupiah(p.total)}</p>
                </div>
                <ul class="mt-4 pt-3 border-t border-slate-100 space-y-1">${items}</ul>
                <div class="flex flex-wrap gap-2 mt-4">${tombol}</div>
            </article>`;
        }

        async function muatAntrean() {
            try {
                const res = await fetch("{{ url('/antrean/data') }}", { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
const masuk = data.antrean.filter(p => p.status === 'Masuk').length;
const siap = data.antrean.filter(p => p.status === 'Selesai').length;

$('ringkasan').innerHTML = `
    <div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Menunggu Dibuat</p>
        <p class="text-3xl font-extrabold text-amber-800 mt-1">${masuk}</p>
    </div>
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-4">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Selesai, Siap Dipanggil</p>
        <p class="text-3xl font-extrabold text-emerald-800 mt-1">${siap}</p>
    </div>`;

$('daftarAntrean').innerHTML = data.antrean.length
    ? data.antrean.map(kartuPesanan).join('')
    : '<p class="text-sm text-slate-400 py-10 text-center bg-white border border-slate-200 rounded-2xl">Belum ada pesanan self-order yang masuk.</p>';

$('daftarDiambil').innerHTML = data.sudah_diambil.length
    ? data.sudah_diambil.map(p => `
        <div class="bg-white border border-slate-200 rounded-xl px-5 py-3 flex items-center justify-between text-sm">
            <span><span class="font-bold text-slate-800">${escapeHtml(p.nama_pelanggan)}</span>
            <span class="text-slate-400"> &middot; #${p.id_pesanan} &middot; ${p.jam_masuk}</span></span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-500">Sudah Diambil</span>
        </div>`).join('')
    : '<p class="text-sm text-slate-400">Belum ada pesanan yang diambil hari ini.</p>';
} catch (err) {
$('daftarAntrean').innerHTML = '<p class="text-sm text-red-600 py-10 text-center">Gagal memuat antrean: ' + escapeHtml(err.message) + '</p>';
}
}

async function ubahStatus(idPesanan, aksi) {
try {
const res = await fetch(`/antrean/${idPesanan}/${aksi}`, {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
});
const data = await res.json();
if (data.status !== 'sukses') alert(data.pesan || 'Gagal mengubah status.');
} catch (err) {
alert('Gagal terhubung ke server: ' + err.message);
}
muatAntrean();
}

// Panggil nama pelanggan lewat suara browser (Bahasa Indonesia bila tersedia)
function panggilNama(nama) {
if (!('speechSynthesis' in window)) {
alert('Browser ini tidak mendukung suara. Panggil manual: ' + nama);
return;
}
window.speechSynthesis.cancel();
const kalimat = new SpeechSynthesisUtterance(
'Pesanan atas nama ' + nama + ' sudah siap. Silakan diambil di kasir. Terima kasih.'
);
kalimat.lang = 'id-ID';
kalimat.rate = 0.92;
const suaraIndonesia = window.speechSynthesis.getVoices().find(v => v.lang && v.lang.startsWith('id'));
if (suaraIndonesia) kalimat.voice = suaraIndonesia;
window.speechSynthesis.speak(kalimat);
}

muatAntrean();
setInterval(muatAntrean, 10000);
</script>
</body>
</html>