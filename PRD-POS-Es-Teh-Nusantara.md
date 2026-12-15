# Product Requirements Document (PRD)

## Sistem Point of Sale (POS) Es Teh Nusantara

**Tugas Besar — Mata Kuliah Implementasi Perangkat Lunak**

Program Studi Teknik Informatika, Fakultas Sains dan Informatika
Universitas Jenderal Achmad Yani

| Keterangan | Detail |
|---|---|
| Nama produk | POS Es Teh Nusantara (Sistem Kasir, Self-Order & Antrean Pesanan Es Teh) |
| Repository | https://github.com/Rynnn-del/tubes-ipl-pos-esteh |
| Versi dokumen | 2.0 |
| Tanggal | 15 Desember 2026 |
| Acuan implementasi | Branch `main` commit `c6469e7` (2 Desember 2026) ditambah pengembangan fitur Self-Order, Antrean Pesanan, dan Notifikasi Kasir yang telah dipasang serta diuji secara lokal pada 14 Desember 2026 |
| Status dokumen | Sesuai implementasi program saat ini (*as-built*); pengembangan fitur terbaru masih berada di komputer lokal pengembang dan menunggu persetujuan kelompok sebelum di-*commit* ke repository |

> Catatan: PRD versi 2.0 ini merupakan pembaruan dari versi 1.0 (14 Desember 2026). Pembaruan dilakukan karena program telah dikembangkan dengan sistem pemesanan mandiri (*self-order*) oleh pelanggan, antrean pesanan untuk petugas, pemanggilan nama pelanggan, dan notifikasi pesanan masuk di layar kasir. Fitur yang ditulis sebagai kebutuhan fungsional adalah fitur yang benar-benar sudah terimplementasi dan telah diuji secara lokal. Hal yang belum terimplementasi ditulis terpisah pada Bab 11 (Keterbatasan) dan Bab 12 (Pengembangan Lanjutan), agar dokumen ini tidak mengklaim fitur yang belum ada.

### Riwayat Perubahan Dokumen

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1.0 | 14 Desember 2026 | PRD awal sesuai program pada commit `c6469e7`: kasir publik Cash/QRIS, dashboard admin, CRUD menu & stok, laporan transaksi |
| 2.0 | 15 Desember 2026 | Pemisahan dua jalur pemesanan (Self-Order QRIS tanpa login dan Kasir Cash wajib login), nama pelanggan wajib dan tersimpan, halaman status pesanan pelanggan, antrean pesanan petugas (Masuk → Selesai → Sudah Diambil), tombol Panggil Nama bersuara, cetak struk self-order oleh kasir dari antrean, notifikasi lencana + bunyi di layar kasir, banner antrean pada dashboard, kolom `sumber_pesanan` pada tabel pesanan |

---

## 1. Ringkasan Produk

POS Es Teh Nusantara adalah aplikasi web *Point of Sale* (kasir) untuk usaha minuman es teh dengan **dua jalur pemesanan yang terpisah tegas**:

1. **Self-Order (pelanggan, tanpa login)** — pelanggan memesan sendiri melalui layar self-order, wajib mengisi nama, dan membayar non-tunai melalui QRIS. Setelah membayar, pelanggan melihat halaman status pesanannya dan menunggu namanya dipanggil kasir saat pesanan selesai dibuat.
2. **Kasir (petugas, wajib login)** — petugas menginput pesanan pelanggan yang membayar tunai (Cash), menghitung kembalian, dan mencetak struk. Layar kasir juga menjadi tempat petugas menerima notifikasi pesanan self-order yang masuk.

Pesanan self-order yang sudah dibayar otomatis masuk ke **antrean pesanan** petugas. Petugas menandai pesanan selesai dibuat, memanggil nama pelanggan (dibantu suara otomatis dari peramban), mencetak struk untuk diserahkan bersama minuman, lalu menandai pesanan sudah diambil.

Selain melayani pemesanan, aplikasi menyediakan **panel admin** untuk memantau ringkasan penjualan melalui dashboard, mengelola data menu dan stok bahan baku, serta melihat dan mencetak laporan transaksi penjualan. Transaksi dari kedua jalur pemesanan tercatat dalam basis data yang sama sehingga omzet dashboard dan laporan mencakup seluruh penjualan.

Aplikasi dibangun dengan framework Laravel 12 (PHP 8.2) dan basis data SQLite, menggunakan pola arsitektur MVC (*Model–View–Controller*).

## 2. Latar Belakang dan Permasalahan

Usaha minuman es teh skala kecil umumnya masih mencatat penjualan secara manual. Cara tersebut menimbulkan beberapa permasalahan:

- Pencatatan transaksi lambat dan rawan salah hitung, terutama saat antrean ramai.
- Seluruh pemesanan harus melalui kasir, sehingga antrean di kasir panjang padahal sebagian pelanggan dapat memesan dan membayar sendiri secara non-tunai.
- Apabila pelanggan memesan sendiri, petugas tetap perlu tahu pesanan siapa yang masuk, pesanan mana yang sudah selesai dibuat, dan nama siapa yang harus dipanggil saat minuman siap diambil.
- Pemilik usaha sulit mengetahui omzet harian dan riwayat transaksi secara cepat.
- Data menu dan stok bahan baku tidak terpusat, sehingga menu yang sudah habis masih bisa terpesan dan stok menipis tidak terpantau.
- Tidak ada bukti transaksi (struk) yang rapi untuk pelanggan maupun untuk pembukuan.

Berdasarkan permasalahan tersebut, dibutuhkan aplikasi POS berbasis web yang memisahkan jalur pemesanan mandiri pelanggan (QRIS) dari jalur kasir tunai, menyediakan antrean pesanan agar petugas dapat mengelola dan memanggil pelanggan berdasarkan nama, serta menyediakan panel admin untuk pengelolaan menu, stok, dan laporan penjualan.

## 3. Tujuan Produk

1. Mempercepat proses pemesanan dengan dua jalur: pelanggan dapat memesan dan membayar sendiri via QRIS tanpa antre di kasir, sedangkan pembayaran tunai tetap dilayani petugas kasir.
2. Menghitung total belanja dan kembalian secara otomatis untuk mengurangi kesalahan hitung.
3. Mencatat nama pelanggan self-order agar pesanan dapat diidentifikasi dan nama pelanggan dapat dipanggil saat pesanan selesai.
4. Menyediakan antrean pesanan bagi petugas dengan alur status yang sederhana: **Masuk → Selesai → Sudah Diambil**.
5. Memberi tahu petugas secara otomatis apabila ada pesanan self-order baru yang masuk, tanpa petugas harus terus-menerus membuka halaman antrean.
6. Menyediakan struk transaksi yang dapat dicetak sebagai bukti pembayaran; struk self-order dicetak kasir dari antrean dan diserahkan bersama minuman.
7. Memberikan ringkasan penjualan (omzet, jumlah transaksi, grafik 7 hari) kepada admin secara *real-time* dari basis data, termasuk pemberitahuan jumlah antrean self-order.
8. Memusatkan pengelolaan menu (termasuk status ketersediaan) dan stok bahan baku (termasuk peringatan stok menipis).
9. Menyediakan laporan transaksi yang dapat dicari, difilter berdasarkan tanggal, dan dicetak.

## 4. Ruang Lingkup

### 4.1 Termasuk dalam Ruang Lingkup (Sudah Terimplementasi)

- Layar **Self-Order** publik tanpa login (`/self-order`): daftar menu tersedia, pencarian menu, filter kategori, keranjang belanja, isian nama pelanggan wajib, pembayaran QRIS dengan modal konfirmasi.
- Halaman **status pesanan pelanggan** (`/pesanan/{id}/status`) yang memperbarui status secara otomatis: sedang disiapkan, sudah siap dipanggil, dan sudah diambil.
- Layar **Kasir** khusus petugas yang sudah login (`/kasir`): input pesanan, pembayaran Cash dengan hitung kembalian, nama pelanggan opsional.
- **Antrean pesanan self-order** untuk petugas (`/antrean`): pesanan masuk otomatis, penanda status Masuk/Selesai/Sudah Diambil, tombol Panggil Nama bersuara, tombol Cetak Struk, dan daftar pesanan yang sudah diambil hari ini.
- **Notifikasi pesanan masuk** di layar kasir berupa lencana angka pada tombol Antrean Self-Order dan bunyi pemberitahuan.
- Penyimpanan transaksi secara utuh: pesanan (termasuk sumber pesanan dan status awal), detail pesanan, transaksi, dan pembayaran; nama pelanggan tersimpan ke tabel pelanggan.
- Cetak struk transaksi yang memuat nama pelanggan, nomor pesanan, dan sumber pesanan.
- Login admin/kasir menggunakan *username* dan *password*, serta logout; setelah login pengguna dikembalikan ke halaman yang sebelumnya dituju.
- Pembatasan akses: layar kasir dan antrean khusus peran Admin/Kasir yang sudah login; panel admin khusus peran Admin.
- Dashboard admin: 4 kartu ringkasan, grafik omzet 7 hari terakhir, tabel 5 transaksi terbaru, dan banner pemberitahuan antrean self-order.
- CRUD (*Create, Read, Update, Delete*) data menu.
- CRUD data stok bahan baku dengan indikator stok menipis.
- Laporan transaksi penjualan dengan pencarian kata kunci, filter rentang tanggal, ringkasan total, dan cetak laporan.

### 4.2 Di Luar Ruang Lingkup (Belum Terimplementasi)

- Integrasi *payment gateway* QRIS sungguhan (QRIS saat ini berupa modal konfirmasi pembayaran manual).
- Pengurangan stok bahan baku secara otomatis setiap transaksi.
- Pengelolaan data pelanggan dan data pengguna (CRUD pelanggan/user) melalui antarmuka.
- Unggah (*upload*) gambar menu melalui form admin.
- Ekspor laporan ke Excel/PDF (laporan dicetak melalui fitur cetak browser).
- Aplikasi *mobile*, pemesanan *online* jarak jauh, dan multi-cabang/multi-outlet.

## 5. Pengguna dan Hak Akses

| Pengguna | Cara Akses | Hak Akses |
|---|---|---|
| Pelanggan (*self-order*) | Tanpa login, membuka `/` yang diarahkan ke `/self-order` | Melihat menu tersedia, mencari & memfilter menu, mengisi nama dan keranjang, membayar QRIS, melihat status pesanannya |
| Kasir | Login dengan akun berperan Kasir | Menggunakan layar kasir (Cash), membuka antrean pesanan self-order, menandai pesanan selesai/diambil, memanggil nama, mencetak struk; tidak dapat membuka panel admin |
| Admin | Login dengan akun berperan Admin | Seluruh hak kasir, ditambah dashboard, kelola menu, stok bahan baku, dan laporan penjualan |

Aturan hak akses:

- Halaman `/` diarahkan ke `/self-order`. Halaman `/self-order`, `POST /self-order/bayar`, `/pesanan/{id}/status`, dan `/struk/{id}` bersifat publik agar pelanggan dapat memesan, memantau status, dan menerima bukti pesanan tanpa akun.
- Layar kasir (`/kasir`, `POST /kasir/bayar`) dan antrean (`/antrean` beserta data dan aksi ubah statusnya) dilindungi *middleware* `auth` dan `role:Admin,Kasir`. Pengguna yang belum login diarahkan ke halaman login dan setelah login berhasil dikembalikan ke halaman yang dituju.
- Seluruh halaman panel admin (`/admin/dashboard`, `/menu`, `/stok`, `/laporan/transaksi`) dilindungi *middleware* `auth` dan `role:Admin`. Pengguna login yang bukan Admin menerima penolakan akses (HTTP 403).
- Halaman login hanya untuk pengguna yang belum login (*guest*). Setelah login berhasil tanpa halaman tujuan, Admin diarahkan ke halaman kelola menu (`/menu`) dan Kasir diarahkan ke layar kasir (`/kasir`).
- Metode pembayaran ditegakkan di sisi server berdasarkan jalur pemesanan: self-order hanya menerima QRIS dan kasir hanya menerima Cash; permintaan dengan metode yang tidak sesuai ditolak (HTTP 422).
- Transaksi self-order dicatat atas nama pelanggan yang diisi pelanggan dan akun kasir bawaan (*default*) sebagai penanggung jawab sistem, karena pelanggan tidak memiliki akun petugas.

## 6. Alur Pengguna Utama

### 6.1 Alur Self-Order Pelanggan (QRIS, Tanpa Login)

1. Pelanggan membuka aplikasi; halaman utama otomatis diarahkan ke layar self-order. Tampilan layar ini murni untuk pelanggan, tanpa tombol petugas, dengan panduan tiga langkah: **1 Pilih Menu → 2 Isi Nama Anda → 3 Bayar QRIS**.
2. Sistem menampilkan hanya menu berstatus **Tersedia**, lengkap dengan foto, nama, kategori, dan harga. Pelanggan dapat mencari menu dan memfilter kategori.
3. Pelanggan menekan menu untuk memasukkannya ke keranjang; jumlah tiap item dapat ditambah/dikurangi dan keranjang dapat dikosongkan.
4. Pelanggan **wajib mengisi nama**; nama ini dipakai petugas untuk memanggil pelanggan saat pesanan selesai. Pemesanan tanpa nama ditolak, baik oleh tampilan maupun oleh server.
5. Pelanggan menekan tombol **Bayar dengan QRIS**; sistem menampilkan modal QRIS berisi nama pelanggan dan total tagihan.
6. Setelah pelanggan menekan **Konfirmasi Sudah Bayar**, sistem menyimpan pesanan berstatus **Masuk** dengan sumber **self-order**, detail pesanan, transaksi berstatus **Lunas**, dan pembayaran QRIS berstatus **Sukses** dalam satu *database transaction*. Nama pelanggan tersimpan ke tabel pelanggan.
7. Pelanggan diarahkan ke halaman status pesanan yang menampilkan nama dan nomor pesanan secara besar, isi pesanan, total, dan status **"Pesanan Anda sedang disiapkan"**. Halaman ini memperbarui status secara otomatis setiap 5 detik tanpa perlu dimuat ulang manual.
8. Saat petugas menandai pesanan selesai, halaman status pelanggan berubah menjadi pemberitahuan bahwa pesanan sudah siap dan nama pelanggan akan dipanggil; setelah pesanan diambil, halaman menampilkan ucapan terima kasih. Pelanggan dapat menekan **Pesan Lagi** untuk kembali ke layar self-order.

### 6.2 Alur Kasir (Cash, Wajib Login)

1. Petugas membuka `/kasir`; apabila belum login, petugas diarahkan ke halaman login dan setelah berhasil dikembalikan ke layar kasir.
2. Tampilan layar kasir berbeda dari self-order: berjudul "Kasir · Bayar Tunai", nama pelanggan bersifat opsional, dan metode pembayaran terkunci **Tunai (Cash)**.
3. Petugas memilih menu ke keranjang, dapat mengisi nama pelanggan, lalu memasukkan uang diterima (tersedia tombol pintas nominal dan "Uang Pas"); sistem menampilkan kembalian atau peringatan apabila uang kurang.
4. Petugas menekan **Proses & Cetak Struk**. Sistem menyimpan pesanan berstatus **Selesai** dengan sumber **kasir** (pesanan kasir dianggap langsung selesai karena dilayani dan diserahkan di tempat), beserta detail, transaksi, dan pembayaran Cash.
5. Sistem mengarahkan petugas ke halaman struk untuk dicetak dan diserahkan ke pelanggan, atau memulai pesanan baru.
6. Selama berada di layar kasir, tombol **Antrean Self-Order** menampilkan lencana angka jumlah pesanan self-order yang menunggu dibuat dan membunyikan pemberitahuan apabila ada pesanan baru masuk.

### 6.3 Alur Antrean Pesanan dan Pemanggilan Nama (Petugas)

1. Petugas membuka `/antrean` dari tombol di layar kasir atau menu Antrean Self-Order pada panel admin.
2. Halaman antrean menampilkan ringkasan jumlah pesanan **Menunggu Dibuat** dan **Selesai, Siap Dipanggil**, serta kartu tiap pesanan aktif berisi nama pelanggan secara besar, nomor pesanan, jam masuk, isi pesanan, dan total. Data antrean diperbarui otomatis setiap 10 detik sehingga pesanan baru muncul tanpa memuat ulang halaman.
3. Pesanan berstatus **Masuk** ditandai "Menunggu Dibuat". Setelah minuman selesai dibuat, petugas menekan **Pesanan Selesai Dibuat**; status berubah menjadi **Selesai** dan kartu pesanan berubah hijau.
4. Pada pesanan yang Selesai, petugas menekan **Panggil Nama**; peramban mengucapkan pengumuman berbahasa Indonesia, misalnya *"Pesanan atas nama [nama pelanggan] sudah siap. Silakan diambil di kasir. Terima kasih."*
5. Petugas menekan **Cetak Struk** untuk membuka dan mencetak struk pesanan tersebut, lalu menyerahkannya kepada pelanggan bersama minuman.
6. Setelah pelanggan mengambil pesanan, petugas menekan **Sudah Diambil**; pesanan berpindah ke daftar **Sudah Diambil Hari Ini** di bagian bawah halaman antrean.
7. Perubahan status hanya dapat berjalan berurutan (Masuk → Selesai → Sudah Diambil); server menolak perubahan status yang melompat urutan.

### 6.4 Alur Admin

1. Admin membuka `/login`, memasukkan *username* dan *password*.
2. Sistem memverifikasi kredensial; apabila salah, tampil pesan "Username atau password salah."
3. Admin masuk ke panel admin dengan menu navigasi: Dashboard, Kelola Menu, Stok Bahan Baku, Antrean Self-Order, Laporan Penjualan, serta tautan ke Layar Kasir (Cash) dan Layar Self-Order (QRIS).
4. Apabila ada antrean self-order, dashboard menampilkan banner pemberitahuan jumlah pesanan yang menunggu dibuat dan yang siap dipanggil, yang dapat diklik menuju halaman antrean.
5. Admin memantau dashboard, mengelola menu/stok, membuka antrean, atau memeriksa laporan. Transaksi QRIS self-order ikut terhitung dalam omzet dashboard dan laporan penjualan.
6. Admin menekan logout untuk mengakhiri sesi dan kembali ke halaman login.

## 7. Kebutuhan Fungsional

### FR-01 — Layar Self-Order dan Daftar Menu

- Layar self-order dapat diakses pelanggan tanpa login melalui `/self-order`; halaman utama `/` diarahkan ke layar ini.
- Sistem menampilkan daftar menu yang berstatus **Tersedia** saja; menu **Tidak Tersedia** tidak muncul.
- Setiap menu ditampilkan sebagai kartu berisi foto (apabila ada), nama menu, kategori, dan harga dalam Rupiah.
- Sistem menyediakan kolom pencarian berdasarkan nama menu yang bekerja secara langsung saat pengguna mengetik, serta tombol filter kategori ditambah pilihan "Semua Menu".
- Tampilan self-order berbeda dari layar kasir dan tidak memuat tombol atau tautan petugas (tidak ada tombol ganti mode maupun kembali ke panel admin).
- Panduan tiga langkah ditampilkan di bagian atas: Pilih Menu, Isi Nama Anda, Bayar QRIS.

### FR-02 — Keranjang Belanja

- Pengguna dapat menambahkan menu ke keranjang dengan menekan kartu menu; menu yang sama menambah jumlah (*quantity*), bukan membuat baris baru.
- Pengguna dapat menambah/mengurangi jumlah item; item dengan jumlah nol terhapus dari keranjang.
- Sistem menghitung subtotal tiap item (jumlah × harga satuan) dan total belanja secara otomatis dalam format Rupiah.
- Pengguna dapat mengosongkan seluruh keranjang dengan satu tombol.
- Transaksi tidak dapat diproses apabila keranjang kosong; sistem menampilkan peringatan dan server menolak permintaan dengan pesan "Keranjang masih kosong, pilih minimal 1 minuman."

### FR-03 — Nama Pelanggan Wajib dan Pembayaran QRIS (Self-Order)

- Pelanggan wajib mengisi nama sebelum membayar; nama dipakai untuk memanggil pelanggan saat pesanan selesai.
- Nama kosong ditolak oleh tampilan dan oleh server (HTTP 422); nama dibatasi maksimal 100 karakter.
- Nama pelanggan tersimpan ke tabel `pelanggan` dan terhubung ke pesanan, sehingga tampil pada antrean, struk, dashboard, dan laporan.
- Pembayaran self-order hanya QRIS. Saat tombol bayar ditekan, sistem menampilkan modal QRIS berisi nama pelanggan dan total tagihan.
- Transaksi baru disimpan setelah pelanggan menekan **Konfirmasi Sudah Bayar**; nominal pembayaran dicatat tepat sebesar total belanja.
- Server menolak pembayaran self-order dengan metode selain QRIS (HTTP 422).

### FR-04 — Halaman Status Pesanan Pelanggan

- Setelah pembayaran QRIS berhasil, pelanggan diarahkan ke `/pesanan/{id}/status`.
- Halaman menampilkan nomor pesanan, nama pelanggan secara besar, isi pesanan, dan total pembayaran (QRIS, Lunas).
- Status ditampilkan sesuai tahapan: **Masuk** = pesanan sedang disiapkan; **Selesai** = pesanan sudah siap, nama akan dipanggil kasir; **Sudah Diambil** = ucapan terima kasih.
- Halaman memperbarui status secara otomatis setiap 5 detik.
- Halaman status hanya menyediakan tombol **Pesan Lagi**; struk tidak ditampilkan ke pelanggan dari halaman ini karena struk dicetak dan diserahkan oleh kasir (lihat FR-07).

### FR-05 — Layar Kasir dan Pembayaran Cash

- Layar kasir `/kasir` hanya dapat diakses petugas berperan Admin atau Kasir yang sudah login.
- Tampilan layar kasir berbeda dari self-order: nama pelanggan opsional dan metode pembayaran terkunci **Tunai (Cash)**; tidak ada pilihan QRIS dan tidak ada tombol ganti mode.
- Petugas memasukkan nominal uang diterima; tersedia tombol pintas nominal dan "Uang Pas".
- Sistem menampilkan kembalian secara langsung; apabila uang kurang dari total, tampil peringatan jumlah kekurangan dan transaksi tidak dapat diproses. Server juga menolak pembayaran Cash yang nominalnya kurang dari total (HTTP 422).
- Server menolak pembayaran kasir dengan metode selain Cash (HTTP 422).
- Header layar kasir memuat tombol **Antrean Self-Order** (dengan lencana notifikasi, lihat FR-08) dan, untuk Admin, tombol kembali ke panel admin.

### FR-06 — Penyimpanan Transaksi dan Sumber Pesanan

- Sistem menyimpan empat kelompok data secara atomik dalam satu *database transaction*: pesanan, detail pesanan per item, transaksi berstatus **Lunas**, dan pembayaran berstatus **Sukses**.
- Setiap pesanan mencatat **sumber pesanan** pada kolom `sumber_pesanan`: `self-order` untuk pemesanan mandiri pelanggan dan `kasir` untuk pemesanan melalui petugas. Data pesanan lama sebelum kolom ini ada dianggap bersumber `kasir`.
- Status awal pesanan berbeda menurut sumber: pesanan self-order berstatus **Masuk** (menunggu dibuat), sedangkan pesanan kasir berstatus **Selesai**.
- Nama pelanggan yang diisi (wajib pada self-order, opsional pada kasir) tersimpan ke tabel `pelanggan`; apabila nama dikosongkan pada kasir, transaksi dicatat atas pelanggan umum.
- Apabila terjadi kegagalan di tengah proses, seluruh penyimpanan dibatalkan (*rollback*) agar data tidak setengah tersimpan.
- Setelah pembayaran self-order berhasil, server mengembalikan ID pesanan dan pelanggan diarahkan ke halaman status; setelah pembayaran kasir berhasil, petugas diarahkan ke halaman struk.

### FR-07 — Antrean Pesanan, Panggil Nama, dan Cetak Struk Self-Order

- Halaman antrean `/antrean` hanya dapat diakses petugas berperan Admin atau Kasir yang sudah login.
- Antrean menampilkan pesanan self-order aktif (status Masuk dan Selesai) terurut dari yang paling lama masuk, berisi nama pelanggan secara besar, nomor pesanan, jam masuk, keterangan sumber dan status pembayaran, isi pesanan, dan total.
- Data antrean diperbarui otomatis setiap 10 detik melalui permintaan data JSON, tanpa memuat ulang halaman.
- Halaman menampilkan ringkasan jumlah pesanan Menunggu Dibuat dan Selesai Siap Dipanggil, serta daftar pesanan yang Sudah Diambil pada hari berjalan.
- Petugas mengubah status secara berurutan: **Pesanan Selesai Dibuat** (Masuk → Selesai), lalu **Sudah Diambil** (Selesai → Sudah Diambil). Server menolak perubahan yang tidak berurutan.
- Pada pesanan berstatus Selesai tersedia tombol **Panggil Nama** yang mengucapkan pengumuman nama pelanggan menggunakan suara peramban (*speech synthesis*) berbahasa Indonesia apabila tersedia.
- Pada pesanan berstatus Selesai tersedia tombol **Cetak Struk** yang membuka struk pesanan di tab baru untuk dicetak kasir dan diserahkan kepada pelanggan bersama minuman.

### FR-08 — Notifikasi Pesanan Masuk di Layar Kasir

- Tombol **Antrean Self-Order** pada header layar kasir menampilkan lencana angka berwarna merah berisi jumlah pesanan self-order berstatus Masuk (menunggu dibuat).
- Jumlah pada lencana diperbarui otomatis setiap 10 detik; lencana disembunyikan apabila tidak ada pesanan yang menunggu.
- Apabila jumlah pesanan masuk bertambah, sistem membunyikan nada pemberitahuan singkat agar petugas menyadari pesanan baru tanpa harus membuka halaman antrean. Bunyi mengikuti aturan peramban yang mengharuskan halaman pernah diklik sekali.
- Notifikasi hanya dipasang di layar kasir, karena petugas kasir yang siaga menerima pesanan; panel admin tidak diberi lencana notifikasi.

### FR-09 — Cetak Struk

- Sistem menampilkan struk berisi identitas toko, ID transaksi, tanggal, nama kasir (atau keterangan Self-Order), **nama pelanggan tercetak tebal**, **nomor pesanan**, **sumber pesanan** (Self-Order QRIS atau Kasir Cash), rincian item (nama menu, jumlah, subtotal), total bayar, nominal bayar beserta metode pembayaran, kembalian, dan status transaksi.
- Struk memiliki tombol **Cetak Struk** yang memanggil fungsi cetak browser dengan tampilan khusus cetak; tombol-tombol tidak ikut tercetak.
- Struk pesanan **self-order** hanya menampilkan tombol Cetak Struk, karena dicetak kasir untuk diserahkan ke pelanggan.
- Struk pesanan **kasir** menampilkan tombol **Pesanan Baru** (kembali ke layar kasir) dan Cetak Struk.

### FR-10 — Login dan Logout

- Pengguna login menggunakan *username* dan *password*; *password* tersimpan dalam bentuk *hash* dan dapat ditampilkan/disembunyikan pada form login.
- Kredensial salah menghasilkan pesan kesalahan tanpa membocorkan bagian mana yang salah.
- Sesi diperbarui (*regenerate*) setelah login berhasil demi keamanan.
- Apabila pengguna diarahkan ke login karena membuka halaman petugas (mis. `/kasir` atau `/antrean`), setelah login berhasil pengguna dikembalikan ke halaman tersebut. Tanpa halaman tujuan, Admin diarahkan ke kelola menu dan Kasir ke layar kasir.
- Logout mengakhiri sesi, membatalkan data sesi, dan mengarahkan pengguna ke halaman login.

### FR-11 — Dashboard Admin

Dashboard hanya dapat diakses Admin dan menampilkan data asli dari basis data:

- **Banner antrean self-order** — muncul apabila ada pesanan menunggu dibuat dan/atau selesai siap dipanggil, berisi jumlah masing-masing dan tautan ke halaman antrean.
- **Omzet Hari Ini** — jumlah total bayar transaksi berstatus **Lunas** pada hari berjalan, mencakup transaksi kasir maupun self-order.
- **Total Transaksi** — jumlah seluruh transaksi, disertai jumlah transaksi hari ini.
- **Jumlah Menu** — jumlah seluruh menu, disertai jumlah menu yang berstatus Tersedia.
- **Total Stok Bahan Baku** — penjumlahan jumlah stok seluruh bahan, disertai jumlah jenis bahan. Karena satuan bahan berbeda-beda (mis. Pcs dan Gram), angka ini merupakan penjumlahan mentah sebagai indikator ringkas.
- **Grafik omzet 7 hari terakhir** (termasuk hari ini) menggunakan Chart.js; hari tanpa transaksi bernilai Rp0.
- **Tabel 5 transaksi terbaru** berisi tanggal, nama pelanggan, metode pembayaran, dan total bayar.

### FR-12 — Kelola Menu (CRUD)

- Admin dapat melihat daftar menu terurut dari yang terbaru, berisi nama, kategori, harga, dan status.
- Admin dapat menambah menu baru dengan isian nama menu, kategori, harga, dan status (Tersedia/Tidak Tersedia).
- Admin dapat mengubah dan menghapus menu yang ada.
- Validasi: nama menu wajib diisi maksimal 100 karakter; kategori wajib maksimal 50 karakter; harga wajib berupa angka minimal 0; status wajib salah satu dari Tersedia/Tidak Tersedia.
- Setiap aksi berhasil menampilkan pesan konfirmasi (mis. "Menu berhasil ditambahkan!").
- Menu yang diubah menjadi Tidak Tersedia tidak lagi tampil pada layar self-order maupun kasir.

### FR-13 — Kelola Stok Bahan Baku (CRUD)

- Admin dapat melihat daftar stok berisi nama bahan, jumlah stok, satuan, batas minimum, dan status stok.
- Bahan dengan jumlah stok kurang dari atau sama dengan batas minimum ditandai **Stok Menipis**.
- Admin dapat menambah, mengubah, dan menghapus data stok; tanggal pembaruan stok tercatat otomatis setiap penyimpanan.
- Validasi: nama bahan wajib maksimal 100 karakter; jumlah stok dan batas minimum wajib berupa angka minimal 0; satuan wajib maksimal 20 karakter.

### FR-14 — Laporan Transaksi Penjualan

- Admin dapat melihat seluruh transaksi terurut dari yang terbaru, berisi ID transaksi, tanggal, nama pelanggan, rincian item, metode pembayaran, kasir, dan total bayar. Transaksi self-order QRIS dan kasir Cash sama-sama tercantum.
- Admin dapat mencari transaksi berdasarkan ID transaksi atau nama pelanggan.
- Admin dapat memfilter transaksi berdasarkan tanggal awal dan/atau tanggal akhir; untuk laporan harian, tanggal awal dan akhir diisi tanggal yang sama.
- Sistem menampilkan ringkasan sesuai filter: total jumlah transaksi dan total pendapatan.
- Admin dapat mencetak laporan (tampilan cetak menyembunyikan elemen filter dan menampilkan judul serta waktu cetak) dan mencetak ulang struk dari baris transaksi.

## 8. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|---|---|
| Keamanan akses | Layar kasir dan antrean dilindungi autentikasi dan otorisasi peran Admin/Kasir; panel admin khusus Admin; *password* disimpan sebagai *hash*; form dan permintaan POST dilindungi token CSRF bawaan Laravel |
| Penegakan aturan di server | Metode pembayaran dikunci menurut jalur (self-order QRIS, kasir Cash), nama pelanggan self-order wajib, kecukupan uang tunai dan urutan perubahan status antrean diperiksa di server, bukan hanya di tampilan |
| Integritas data | Penyimpanan transaksi menggunakan *database transaction* (semua tersimpan atau semua batal); relasi antar tabel menggunakan *foreign key* |
| Pembaruan otomatis | Halaman status pelanggan memperbarui status setiap 5 detik; halaman antrean dan lencana notifikasi kasir memperbarui data setiap 10 detik, tanpa memuat ulang halaman |
| Kemudahan penggunaan | Antarmuka berbahasa Indonesia, format mata uang Rupiah, panduan langkah pada self-order, nama pelanggan tampil besar pada status dan antrean, pencarian dan filter menu bekerja tanpa memuat ulang halaman, hitung kembalian tampil seketika |
| Tampilan | Antarmuka web responsif berbasis Tailwind CSS dengan identitas warna hijau (*emerald*) dan nama "Es Teh Nusantara"; tampilan self-order dan kasir dibedakan agar pelanggan dan petugas tidak tertukar |
| Zona waktu | Aplikasi dikonfigurasi menggunakan zona waktu Asia/Jakarta (WIB) agar jam transaksi, omzet hari ini, dan filter tanggal laporan sesuai waktu setempat |
| Kinerja | Aplikasi berjalan pada server lokal/kelas kecil dengan basis data SQLite tanpa memerlukan server basis data terpisah |
| Kompatibilitas | Dapat diakses melalui peramban (*browser*) modern; pemanggilan nama menggunakan *speech synthesis* peramban; pencetakan struk/laporan menggunakan fungsi cetak browser |
| Keterpeliharaan | Kode mengikuti pola MVC Laravel: rute terpusat di `routes/web.php`, logika di controller, data di model Eloquent, tampilan di Blade |

## 9. Model Data

Basis data terdiri atas 9 tabel utama aplikasi (di luar tabel bawaan framework seperti `sessions`, `cache`, dan `jobs`):

| Tabel | Isi Utama | Relasi |
|---|---|---|
| `users` | `id_user`, `username` (unik), `password` (*hash*), `nama`, `role` (Admin/Kasir), `no_hp` | Memiliki banyak pesanan dan transaksi |
| `pelanggan` | `id_pelanggan`, `nama_pelanggan`, `no_hp`, `alamat` | Memiliki banyak pesanan; nama pelanggan self-order dan kasir tersimpan di sini |
| `menu` | `id_menu`, `nama_menu`, `kategori`, `harga`, `status_menu` (Tersedia/Tidak Tersedia), `gambar` | Muncul pada banyak detail pesanan |
| `pesanan` | `id_pesanan`, `id_pelanggan`, `id_user`, `tanggal_pesanan`, `status_pesanan` (Masuk/Selesai/Sudah Diambil), `sumber_pesanan` (`self-order`/`kasir`), `total_pesanan` | Milik satu pelanggan dan satu user; memiliki banyak detail; memiliki satu transaksi |
| `detail_pesanan` | `id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal` | Milik satu pesanan dan satu menu |
| `transaksi` | `id_transaksi`, `id_pesanan`, `id_user`, `tanggal_transaksi`, `total_bayar`, `status_transaksi` | Milik satu pesanan dan satu user; memiliki satu pembayaran |
| `pembayaran` | `id_pembayaran`, `id_transaksi`, `metode_pembayaran` (Cash/QRIS), `nominal_bayar`, `status_pembayaran` | Milik satu transaksi |
| `stok_bahan_baku` | `id_stok`, `nama_bahan`, `jumlah_stok`, `satuan`, `batas_minimum`, `tanggal_update` | Berdiri sendiri (belum terhubung ke menu/transaksi) |
| `laporan_penjualan` | `id_laporan`, `periode_awal`, `periode_akhir`, `total_transaksi`, `total_pendapatan`, `tanggal_cetak` | Tabel ringkasan laporan; saat ini laporan dihitung langsung dari tabel transaksi |

Kolom `sumber_pesanan` ditambahkan melalui migrasi `2026_12_14_000001_add_sumber_pesanan` dengan nilai bawaan `kasir`, sehingga data pesanan lama tetap valid. Alur data transaksi: satu **pesanan** (dari jalur self-order atau kasir) berisi banyak **detail pesanan** (item menu), menghasilkan satu **transaksi**, yang dibayar melalui satu **pembayaran**. Status pesanan self-order bergerak Masuk → Selesai → Sudah Diambil, sedangkan pesanan kasir langsung berstatus Selesai.

## 10. Teknologi dan Data Awal

### 10.1 Teknologi

| Lapisan | Teknologi |
|---|---|
| Bahasa & framework | PHP 8.2, Laravel 12 |
| Basis data | SQLite |
| Tampilan | Blade, Tailwind CSS 4, Vite 7 |
| Grafik | Chart.js (dashboard) |
| Interaksi | JavaScript (keranjang, pencarian, filter, hitung kembalian, modal QRIS, pengiriman transaksi via `fetch`, pembaruan otomatis status/antrean/lencana notifikasi, bunyi pemberitahuan, dan pemanggilan nama via *speech synthesis*) |
| Lingkungan pengembangan lokal | Laragon (PHP 8.3) pada Windows; aplikasi dijalankan dengan `php artisan serve` |

### 10.2 Data Awal (Seeder)

Program dilengkapi *seeder* agar dapat langsung didemokan:

- 2 akun pengguna: satu berperan Admin dan satu berperan Kasir.
- 8 menu minuman berstatus Tersedia dengan foto: Es Teh Original (Rp5.000), Es Teh Melati (Rp6.000), Es Teh Kampul (Rp7.000), Es Teh Susu (Rp8.000), Es Teh Lemon (Rp8.000), Es Teh Leci (Rp10.000), Es Teh Tarik (Rp10.000), dan Thai Tea Original (Rp12.000), terbagi dalam kategori Original, Teh Buah, dan Teh Susu.
- 2 bahan baku awal: Cup Plastik (200 Pcs, batas minimum 50) dan Teh Melati Bubuk (5.000 Gram, batas minimum 500).
- Data pelanggan umum (untuk pembeli tanpa nama) dan satu pelanggan terdaftar contoh.
- 2 transaksi contoh berstatus Lunas (satu Cash, satu QRIS) untuk menguji struk, dashboard, dan laporan.

## 11. Keterbatasan Implementasi Saat Ini

Bagian ini dicatat secara jujur agar sesuai dengan kondisi program dan menjadi bahan perbaikan:

1. **Harga dan total dipercaya dari sisi klien.** Server menyimpan total dan harga satuan yang dikirim halaman pemesanan tanpa menghitung ulang dari basis data, sehingga secara teknis nilai tersebut dapat dimanipulasi. Perbaikan: server menghitung ulang harga berdasarkan `id_menu`.
2. **QRIS belum terhubung ke penyedia pembayaran.** Modal QRIS berfungsi sebagai konfirmasi manual bahwa pelanggan sudah membayar; belum ada verifikasi pembayaran otomatis.
3. **Stok tidak berkurang otomatis.** Transaksi belum mengurangi stok bahan baku karena belum ada relasi resep antara menu dan bahan baku; stok masih diperbarui manual oleh admin.
4. **Akun kasir bawaan untuk self-order masih tetap (*hardcoded*).** Karena pelanggan tidak login sebagai petugas, pesanan self-order dicatat atas akun kasir bawaan dari data awal.
5. **Nama pelanggan yang sama dianggap pelanggan yang sama.** Penyimpanan nama menggunakan pencarian berdasarkan nama, sehingga dua pelanggan berbeda dengan nama sama akan tercatat sebagai satu data pelanggan.
6. **Halaman status dan struk dapat dibuka tanpa login.** Hal ini disengaja agar pelanggan dapat memantau pesanan dan kasir dapat mencetak struk, tetapi nomor pesanan/transaksi yang berurutan membuat halaman pesanan lain dapat ditebak. Perbaikan: tautan status menggunakan kode acak (*token*) yang sulit ditebak.
7. **Gambar menu belum dapat dikelola dari form admin.** Kolom gambar dan berkas foto menu awal sudah ada dan tampil di layar pemesanan, tetapi form tambah/edit menu belum menyediakan unggah gambar.
8. **Tabel `laporan_penjualan` belum dimanfaatkan.** Laporan saat ini dihitung langsung dari data transaksi setiap halaman dibuka.
9. **Pengujian otomatis masih bawaan framework.** Belum ada pengujian khusus fitur POS; pengujian dilakukan secara manual melalui skenario pada Bab 13. Jalur kasir Cash dan self-order QRIS telah diuji secara lokal pada 14 Desember 2026 dan berjalan sesuai harapan.
10. **Pengembangan terbaru belum ter-*commit* ke repository.** Fitur self-order, antrean, dan notifikasi kasir sudah terpasang dan teruji di komputer lokal pengembang, tetapi masih menunggu persetujuan kelompok sebelum digabungkan ke branch `main`.

## 12. Pengembangan Lanjutan

Urutan prioritas yang disarankan:

1. Validasi dan hitung ulang harga/total di sisi server, termasuk validasi item dan metode pembayaran.
2. Integrasi QRIS melalui *payment gateway* dengan verifikasi pembayaran otomatis.
3. Relasi resep menu–bahan baku agar stok berkurang otomatis setiap transaksi, disertai penolakan transaksi apabila stok tidak mencukupi.
4. Kode acak (*token*) pada tautan status pesanan dan struk agar tidak dapat ditebak dari nomor urut.
5. Unggah gambar menu pada form admin.
6. Ekspor laporan ke Excel/PDF dan pemanfaatan tabel `laporan_penjualan` untuk arsip periode.
7. Pengelolaan data pengguna dan pelanggan melalui panel admin, termasuk membedakan pelanggan bernama sama.
8. Penambahan pengujian otomatis (*feature test*) untuk alur self-order, kasir, antrean, login, dashboard, CRUD, dan laporan.

## 13. Kriteria Penerimaan dan Skenario Pengujian Manual

| No. | Skenario | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka halaman utama `/` | Otomatis diarahkan ke layar self-order; menu berstatus Tersedia tampil; tidak ada tombol petugas |
| 2 | Mencari menu dan memfilter kategori di self-order | Daftar menu menyaring sesuai kata kunci dan kategori yang dipilih |
| 3 | Memesan di self-order tanpa mengisi nama | Pemesanan ditolak dengan peringatan nama wajib diisi |
| 4 | Self-order atas nama pelanggan, memilih 2× Es Teh Susu, membayar QRIS dan menekan Konfirmasi Sudah Bayar | Pesanan tersimpan berstatus Masuk dengan sumber self-order; pelanggan diarahkan ke halaman status "sedang disiapkan" dengan nama dan nomor pesanan; total Rp16.000 tercatat Lunas |
| 5 | Membuka `/kasir` tanpa login | Diarahkan ke halaman login; setelah login sebagai Kasir/Admin, kembali ke layar kasir |
| 6 | Di layar kasir, menambah 1× Es Teh Kampul dan 1× Es Teh Susu, membayar Cash Rp20.000 | Total Rp15.000, kembalian Rp5.000; transaksi tersimpan berstatus Lunas; struk tampil memuat nama pelanggan, nomor pesanan, dan sumber Kasir (Cash) |
| 7 | Membayar Cash kurang dari total | Tampil peringatan uang kurang dan transaksi tidak diproses |
| 8 | Memproses transaksi dengan keranjang kosong | Tampil peringatan memilih minimal 1 minuman |
| 9 | Setelah ada pesanan self-order masuk, petugas berada di layar kasir | Dalam maksimal 10 detik lencana angka merah muncul pada tombol Antrean Self-Order dan bunyi pemberitahuan terdengar |
| 10 | Membuka `/antrean` sebagai petugas | Pesanan self-order tampil sebagai kartu berstatus Masuk berisi nama pelanggan, isi pesanan, dan total; ringkasan jumlah antrean sesuai |
| 11 | Menekan Pesanan Selesai Dibuat pada kartu antrean | Status berubah menjadi Selesai, kartu berubah hijau, tombol Panggil Nama, Cetak Struk, dan Sudah Diambil muncul; halaman status pelanggan berubah menjadi pemberitahuan pesanan siap |
| 12 | Menekan Panggil Nama | Peramban mengucapkan pengumuman nama pelanggan dalam bahasa Indonesia |
| 13 | Menekan Cetak Struk pada kartu antrean yang Selesai | Struk pesanan terbuka di tab baru memuat nama pelanggan, nomor pesanan, dan sumber Self-Order (QRIS), hanya dengan tombol Cetak Struk |
| 14 | Menekan Sudah Diambil | Pesanan berpindah ke daftar Sudah Diambil Hari Ini; halaman status pelanggan menampilkan ucapan terima kasih |
| 15 | Login dengan kredensial salah | Tampil pesan "Username atau password salah." |
| 16 | Login sebagai Admin saat ada antrean self-order | Dashboard menampilkan banner antrean, omzet hari ini (termasuk transaksi QRIS self-order), total transaksi, jumlah menu, total stok, grafik 7 hari, dan 5 transaksi terbaru sesuai basis data |
| 17 | Mengakses `/admin/dashboard` tanpa login | Diarahkan ke halaman login |
| 18 | Mengakses panel admin sebagai Kasir | Akses ditolak (HTTP 403); Kasir tetap dapat membuka layar kasir dan antrean |
| 19 | Menambah menu baru berstatus Tersedia | Menu tersimpan, muncul di daftar admin, layar self-order, dan layar kasir |
| 20 | Mengubah status menu menjadi Tidak Tersedia | Menu tidak lagi tampil di layar self-order maupun kasir |
| 21 | Mengatur jumlah stok sama dengan/di bawah batas minimum | Bahan ditandai "Stok Menipis" pada daftar stok |
| 22 | Memfilter laporan berdasarkan rentang tanggal dan kata kunci | Daftar transaksi (termasuk transaksi self-order) serta ringkasan total transaksi dan pendapatan berubah sesuai filter |
| 23 | Mencetak laporan dan struk | Tampilan cetak bersih tanpa elemen navigasi, filter, dan tombol |

## 14. Matriks Keterlacakan Fitur

| Kebutuhan | Rute | Controller | Tampilan |
|---|---|---|---|
| FR-01 s.d. FR-03 Self-order & QRIS | `GET /` (ke `/self-order`), `GET /self-order`, `POST /self-order/bayar` | `TransaksiController` | `self-order/index.blade.php` |
| FR-04 Status pesanan pelanggan | `GET /pesanan/{id}/status` | `AntreanController` | `self-order/status.blade.php` |
| FR-05 Kasir & Cash | `GET /kasir`, `POST /kasir/bayar` | `TransaksiController` | `kasir/index.blade.php` |
| FR-06 Penyimpanan transaksi | `POST /self-order/bayar`, `POST /kasir/bayar` | `TransaksiController` | — (respons JSON) |
| FR-07 Antrean & panggil nama | `GET /antrean`, `GET /antrean/data`, `POST /antrean/{pesanan}/selesai`, `POST /antrean/{pesanan}/diambil` | `AntreanController` | `antrean/index.blade.php` |
| FR-08 Notifikasi kasir | `GET /antrean/data` (diakses berkala dari layar kasir) | `AntreanController` | `kasir/index.blade.php` (lencana + skrip notifikasi) |
| FR-09 Struk | `GET /struk/{id}` | `StrukController` | `struk/cetak.blade.php` |
| FR-10 Login/logout | `GET/POST /login`, `POST /logout` | `AuthController` | `auth/login.blade.php` |
| FR-11 Dashboard | `GET /admin/dashboard` | `DashboardController` | `dashboard.blade.php` |
| FR-12 Kelola menu | `Route::resource('menu')` | `MenuController` | `menu/index`, `menu/create`, `menu/edit` |
| FR-13 Stok bahan baku | `Route::resource('stok')` | `StokBahanBakuController` | `stok/index`, `stok/create`, `stok/edit` |
| FR-14 Laporan | `GET /laporan/transaksi` | `LaporanController` | `laporan/transaksi.blade.php` |
| Hak akses petugas & admin | Grup *middleware* `auth` + `role:Admin,Kasir` (kasir, antrean) dan `auth` + `role:Admin` (panel admin) | `RoleMiddleware` | `layouts/app.blade.php` (panel admin) |
| Kolom sumber pesanan | Migrasi `2026_12_14_000001_add_sumber_pesanan` | — | Tabel `pesanan` |

---

*Dokumen ini merupakan PRD as-built versi 2.0: kebutuhan yang tertulis mencerminkan program `tubes-ipl-pos-esteh` pada branch `main` commit `c6469e7` ditambah pengembangan fitur Self-Order, Antrean Pesanan, dan Notifikasi Kasir yang telah diuji secara lokal pada 14 Desember 2026. Apabila program dikembangkan lebih lanjut, PRD perlu diperbarui mengikuti perubahan fitur, terutama apabila keterbatasan pada Bab 11 telah diperbaiki.*
