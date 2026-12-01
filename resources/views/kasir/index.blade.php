<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pemesanan - Es Teh Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3.5">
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

            @if(Auth::check() && Auth::user()->role === 'Admin')
                <a href="{{ url('/menu') }}" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                    Kembali ke Panel Admin
                </a>
            @endif
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Pilih Minuman</h2>
            <p class="text-sm text-slate-500">Klik menu minuman untuk menambahkan ke daftar pesanan Anda.</p>
        </div>

        @php
            $daftarKategori = collect($menus ?? [])
                ->pluck('kategori')
                ->map(fn($k) => trim((string) $k))
                ->filter(fn($k) => $k !== '' && strtolower($k) !== 'minuman dingin')
                ->unique()
                ->values();

            if ($daftarKategori->isEmpty()) {
                $daftarKategori = collect(['Original', 'Teh Buah', 'Teh Susu']);
            }
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-7 space-y-4">
                <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-3">
                    <input type="text" id="inputCari" oninput="filterMenu()" placeholder="Cari nama minuman..."
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-emerald-600">

                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                        <button type="button" onclick="pilihKategori('semua', this)"
                                class="btn-kategori px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white shadow-sm transition cursor-pointer">
                            Semua Menu
                        </button>
                        @foreach($daftarKategori as $kat)
                            <button type="button" onclick="pilihKategori('{{ strtolower($kat) }}', this)"
                                    class="btn-kategori px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition capitalize cursor-pointer">
                                {{ $kat }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div id="daftarMenu" class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                    @forelse($menus ?? [] as $menu)
                        @php
                            $idMenu = $menu->id_menu ?? $menu->id;
                            $kategoriMenu = trim((string) ($menu->kategori ?? ''));
                            $fileFoto = $menu->gambar ?? $menu->foto ?? $menu->image ?? null;
                            $urlFoto = null;

                            if ($fileFoto) {
                                if (Str::startsWith($fileFoto, ['http://', 'https://'])) {
                                    $urlFoto = $fileFoto;
                                } elseif (file_exists(public_path($fileFoto))) {
                                    $urlFoto = asset($fileFoto);
                                } elseif (file_exists(public_path('storage/' . $fileFoto))) {
                                    $urlFoto = asset('storage/' . $fileFoto);
                                } else {
                                    $basePath = preg_replace('/\.[^.]+$/', '', $fileFoto);
                                    foreach (['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG'] as $ext) {
                                        if (file_exists(public_path("$basePath.$ext"))) {
                                            $urlFoto = asset("$basePath.$ext");
                                            break;
                                        }
                                    }
                                    $urlFoto ??= Str::startsWith($fileFoto, ['storage/', 'images/'])
                                        ? asset($fileFoto)
                                        : asset('storage/' . $fileFoto);
                                }
                            }
                        @endphp
                        <div onclick="tambahPesanan(this.dataset)"
                             data-id="{{ $idMenu }}"
                             data-nama="{{ $menu->nama_menu }}"
                             data-search="{{ strtolower($menu->nama_menu) }}"
                             data-kategori="{{ strtolower($kategoriMenu) }}"
                             data-harga="{{ (int) $menu->harga }}"
                             class="kartu-menu group select-none bg-white border border-slate-200 hover:border-emerald-500 hover:shadow-md rounded-xl overflow-hidden cursor-pointer transition flex flex-col justify-between">
                            <div>
                                <div class="relative h-36 w-full bg-white border-b border-slate-100 p-3 flex items-center justify-center overflow-hidden">
                                    @if($urlFoto)
                                        <img src="{{ $urlFoto }}"
                                             alt="{{ $menu->nama_menu }}"
                                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                                             class="w-full h-full object-contain mix-blend-multiply">
                                    @endif
                                    <div style="{{ $urlFoto ? 'display:none' : 'display:flex' }}"
                                         class="w-full h-full flex-col items-center justify-center rounded-lg bg-slate-50 text-emerald-700 p-3 text-center">
                                        <svg class="w-7 h-7 mb-1 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                        </svg>
                                        <span class="text-[11px] font-semibold line-clamp-1">{{ $menu->nama_menu }}</span>
                                    </div>

                                    @if($kategoriMenu !== '' && strtolower($kategoriMenu) !== 'minuman dingin')
                                        <span class="absolute top-2 left-2 text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 capitalize">
                                            {{ $kategoriMenu }}
                                        </span>
                                    @endif
                                </div>

                                <div class="p-3.5 pb-2">
                                    <span class="inline-block text-[10px] font-medium px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 mb-1.5 capitalize">
                                        {{ $menu->status_menu ?? 'Tersedia' }}
                                    </span>
                                    <h3 class="font-semibold text-slate-900 text-sm leading-snug">{{ $menu->nama_menu }}</h3>
                                    @isset($menu->stok)
                                        <p class="text-[11px] text-slate-500 mt-0.5">Stok: {{ $menu->stok }}</p>
                                    @endisset
                                </div>
                            </div>

                            <div class="px-3.5 pb-3.5 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="font-bold text-emerald-700 text-sm">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                <span class="text-xs font-semibold text-emerald-600 group-hover:translate-x-0.5 transition">+ Pilih</span>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-3 text-center text-sm text-slate-400 py-8">Belum ada menu yang tersedia.</p>
                    @endforelse
                </div>
            </section>

            <section class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 sticky top-24">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Detail Pesanan</h3>
                    <button type="button" onclick="resetKeranjang()" class="text-xs text-red-600 hover:underline font-medium cursor-pointer">Kosongkan</button>
                </div>

                <form id="formTransaksi" onsubmit="prosesTransaksi(event)" class="mt-4 space-y-4">
                    <div>
                        <label for="nama_pelanggan" class="block text-xs font-medium text-slate-600 mb-1">Nama Pelanggan (Opsional)</label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Pelanggan Umum"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-emerald-600">
                    </div>

                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600 text-xs border-b border-slate-200">
                                <tr>
                                    <th class="py-2.5 px-3 font-semibold">Menu</th>
                                    <th class="py-2.5 px-2 font-semibold text-center">Qty</th>
                                    <th class="py-2.5 px-3 font-semibold text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="tabelKeranjang" class="divide-y divide-slate-100">
                                <tr><td colspan="3" class="py-8 text-center text-xs text-slate-400">Belum ada minuman yang dipilih.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1.5">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <label class="flex items-center justify-center gap-2 border border-slate-300 rounded-lg py-2 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:text-emerald-700 font-medium">
                                <input type="radio" name="metode_pembayaran" value="Cash" checked onchange="ubahMetodeBayar()" class="accent-emerald-600">
                                <span>Tunai</span>
                            </label>
                            <label class="flex items-center justify-center gap-2 border border-slate-300 rounded-lg py-2 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:text-emerald-700 font-medium">
                                <input type="radio" name="metode_pembayaran" value="QRIS" onchange="ubahMetodeBayar()" class="accent-emerald-600">
                                <span>QRIS</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-slate-600">Total Bayar</span>
                            <span id="tampilTotal" class="text-xl font-bold text-slate-900">Rp 0</span>
                        </div>

                        <div id="blokUangTunai" class="space-y-2">
                            <label for="uangBayar" class="block text-xs font-medium text-slate-600 mb-1">Uang Diterima (Rp)</label>
                            <input type="number" id="uangBayar" name="uang_bayar" oninput="hitungKembalian()" placeholder="0"
                                   class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-sm font-semibold focus:outline-none focus:border-emerald-600">
                            <div class="grid grid-cols-4 gap-1.5 mt-2">
                                <button type="button" onclick="isiNominal(totalHarga)" class="py-1.5 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-100 text-slate-700 cursor-pointer">Uang Pas</button>
                                <button type="button" onclick="isiNominal(10000)" class="py-1.5 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-100 text-slate-700 cursor-pointer">10.000</button>
                                <button type="button" onclick="isiNominal(20000)" class="py-1.5 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-100 text-slate-700 cursor-pointer">20.000</button>
                                <button type="button" onclick="isiNominal(50000)" class="py-1.5 text-xs font-medium bg-white border border-slate-300 rounded-lg hover:bg-slate-100 text-slate-700 cursor-pointer">50.000</button>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                                <span class="text-sm font-medium text-slate-600">Kembalian</span>
                                <span id="tampilKembalian" class="text-base font-bold text-emerald-700">Rp 0</span>
                            </div>
                        </div>

                        <div id="infoQrisBox" class="hidden pt-2 border-t border-slate-200 text-xs text-emerald-700 font-medium">
                            Kode QRIS akan ditampilkan otomatis setelah klik tombol di bawah.
                        </div>
                    </div>

                    <button type="button" id="btnProses" onclick="prosesTransaksi()"
                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl transition cursor-pointer">
                        Proses &amp; Cetak Struk
                    </button>
                </form>
            </section>
        </div>
    </main>

    <div id="modalQris" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl border border-slate-200 p-6 shadow-xl text-center">
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">Pembayaran Non-Tunai</span>
            <h3 class="text-lg font-bold text-slate-900 mt-2">Scan Kode QRIS</h3>
            <p class="text-xs text-slate-500 mt-0.5">Pelanggan: <span id="qrisNamaPelanggan" class="font-semibold text-slate-700">Pelanggan Umum</span></p>

            <div class="my-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl inline-flex flex-col items-center">
                <svg class="w-44 h-44 text-slate-900" viewBox="0 0 100 100" fill="currentColor">
                    <rect x="10" y="10" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                    <rect x="17" y="17" width="11" height="11"/>
                    <rect x="65" y="10" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                    <rect x="72" y="17" width="11" height="11"/>
                    <rect x="10" y="65" width="25" height="25" fill="none" stroke="currentColor" stroke-width="5"/>
                    <rect x="17" y="72" width="11" height="11"/>
                    <rect x="45" y="12" width="10" height="10"/>
                    <rect x="42" y="30" width="16" height="16"/>
                    <rect x="12" y="45" width="15" height="10"/>
                    <rect x="35" y="55" width="12" height="12"/>
                    <rect x="55" y="50" width="15" height="10"/>
                    <rect x="75" y="45" width="13" height="15"/>
                    <rect x="45" y="72" width="12" height="16"/>
                    <rect x="68" y="68" width="20" height="20"/>
                </svg>
                <span class="text-[11px] font-semibold text-slate-500 mt-2">NMID: ID1020260088991 • Es Teh Nusantara</span>
            </div>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl py-2.5 px-4 mb-5">
                <p class="text-xs text-emerald-700">Total Tagihan QRIS</p>
                <p id="qrisTotalTagihan" class="text-xl font-bold text-emerald-800">Rp 0</p>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="toggleModalQris(false)" class="py-2.5 px-4 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-100 transition cursor-pointer">Batal</button>
                <button type="button" onclick="konfirmasiQris()" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">Konfirmasi Sudah Bayar</button>
            </div>
        </div>
    </div>

    <script>
        let keranjang = [], totalHarga = 0, kategoriAktif = 'semua', qrisTerkonfirmasi = false;
        const $ = id => document.getElementById(id);
        const formatRupiah = n => 'Rp ' + n.toLocaleString('id-ID');

        function tambahPesanan({ id, nama, harga }) {
            const idNum = +id;
            const item = keranjang.find(i => i.id === idNum);
            item ? item.qty++ : keranjang.push({ id: idNum, nama, harga: +harga, qty: 1 });
            renderKeranjang();
        }

        function ubahQty(idx, delta) {
            keranjang[idx].qty += delta;
            if (keranjang[idx].qty <= 0) keranjang.splice(idx, 1);
            renderKeranjang();
        }

        function resetKeranjang() {
            keranjang = [];
            $('uangBayar').value = '';
            renderKeranjang();
        }

        function renderKeranjang() {
            totalHarga = keranjang.reduce((sum, i) => sum + i.harga * i.qty, 0);
            $('tampilTotal').innerText = formatRupiah(totalHarga);

            $('tabelKeranjang').innerHTML = keranjang.length
                ? keranjang.map((item, idx) => `
                    <tr>
                        <td class="py-2.5 px-3">
                            <p class="font-medium text-slate-800 text-xs">${item.nama}</p>
                            <p class="text-[11px] text-slate-500">${formatRupiah(item.harga)}</p>
                        </td>
                        <td class="py-2.5 px-2 text-center">
                            <div class="inline-flex items-center border border-slate-200 rounded">
                                <button type="button" onclick="ubahQty(${idx}, -1)" class="px-2 py-0.5 text-slate-600 hover:bg-slate-100">-</button>
                                <span class="px-2 text-xs font-semibold">${item.qty}</span>
                                <button type="button" onclick="ubahQty(${idx}, 1)" class="px-2 py-0.5 text-slate-600 hover:bg-slate-100">+</button>
                            </div>
                        </td>
                        <td class="py-2.5 px-3 text-right font-semibold text-xs text-slate-800">${formatRupiah(item.harga * item.qty)}</td>
                    </tr>`).join('')
                : '<tr><td colspan="3" class="py-8 text-center text-xs text-slate-400">Belum ada minuman yang dipilih.</td></tr>';

            hitungKembalian();
        }

        function hitungKembalian() {
            const bayar = +$('uangBayar').value || 0;
            const selisih = bayar - totalHarga;
            const el = $('tampilKembalian');

            if (!bayar) {
                el.innerText = 'Rp 0';
                el.className = 'text-base font-bold text-emerald-700';
            } else if (selisih < 0) {
                el.innerText = 'Uang kurang ' + formatRupiah(Math.abs(selisih));
                el.className = 'text-sm font-bold text-red-600';
            } else {
                el.innerText = formatRupiah(selisih);
                el.className = 'text-base font-bold text-emerald-700';
            }
        }

        function isiNominal(nominal) {
            $('uangBayar').value = nominal;
            hitungKembalian();
        }

        function pilihKategori(kategori, tombol) {
            kategoriAktif = kategori;
            document.querySelectorAll('.btn-kategori').forEach(b => {
                b.className = 'btn-kategori px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition capitalize cursor-pointer';
            });
            tombol.className = 'btn-kategori px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white shadow-sm transition capitalize cursor-pointer';
            filterMenu();
        }

        function filterMenu() {
            const q = $('inputCari').value.toLowerCase();
            document.querySelectorAll('.kartu-menu').forEach(k => {
                const match = k.dataset.search.includes(q) && (kategoriAktif === 'semua' || k.dataset.kategori === kategoriAktif);
                k.style.display = match ? 'flex' : 'none';
            });
        }

        function ubahMetodeBayar() {
            const isQris = document.querySelector('input[name="metode_pembayaran"]:checked').value === 'QRIS';
            $('blokUangTunai').classList.toggle('hidden', isQris);
            $('infoQrisBox').classList.toggle('hidden', !isQris);
        }

        function toggleModalQris(show, nama = 'Pelanggan Umum') {
            if (show) {
                $('qrisNamaPelanggan').innerText = nama;
                $('qrisTotalTagihan').innerText = formatRupiah(totalHarga);
            }
            $('modalQris').classList.toggle('hidden', !show);
            $('modalQris').classList.toggle('flex', show);
        }

        function konfirmasiQris() {
            qrisTerkonfirmasi = true;
            toggleModalQris(false);
            prosesTransaksi();
        }

        async function prosesTransaksi(e) {
            if (e) e.preventDefault();
            if (!keranjang.length) return alert('Pilih minimal 1 minuman terlebih dahulu.');

            const metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;
            const namaPelanggan = $('nama_pelanggan').value.trim() || 'Pelanggan Umum';
            let nominalBayar = +$('uangBayar').value || 0;

            if (metode === 'QRIS') {
                if (!qrisTerkonfirmasi) return toggleModalQris(true, namaPelanggan);
                qrisTerkonfirmasi = false;
                nominalBayar = totalHarga;
            } else if (nominalBayar < totalHarga) {
                return alert('Uang yang diterima masih kurang dari total bayar.');
            }

            const btn = $('btnProses');
            btn.disabled = true;
            btn.innerText = 'Memproses...';

            try {
                const res = await fetch("{{ url('/kasir/bayar') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nama_pelanggan: namaPelanggan,
                        total_harga: totalHarga,
                        metode_pembayaran: metode,
                        nominal_bayar: nominalBayar,
                        items: keranjang.map(({ id, qty, harga }) => ({ id_menu: id, jumlah: qty, harga }))
                    })
                });
                const data = await res.json();
                if (data.status === 'sukses') return window.location.href = `/struk/${data.id_transaksi}`;

                alert('Gagal menyimpan transaksi: ' + (data.pesan || data.message || 'Terjadi kesalahan'));
            } catch (err) {
                alert('Gagal terhubung ke server: ' + err.message);
            } finally {
                btn.disabled = false;
                btn.innerText = 'Proses & Cetak Struk';
            }
        }
    </script>
</body>
</html>