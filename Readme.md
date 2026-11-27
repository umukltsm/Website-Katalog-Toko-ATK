# Website Katalog Produk dan Manajemen Stok — UK Stationery (Toko ATK)

Website berbasis PHP dan MySQL (PDO) untuk menampilkan katalog produk alat tulis kantor secara real-time kepada pelanggan serta menyediakan panel manajemen stok bagi admin. Pelanggan bisa mengecek harga dan ketersediaan barang sebelum datang ke toko, sedangkan admin bisa mengelola data barang dengan lebih terstruktur.

## Fungsi Website
**Pengunjung (tanpa login)**
- Melihat katalog produk beserta foto, kategori, harga, dan stok.
- Mencari barang berdasarkan nama dan menyaring berdasarkan kategori.
- Melihat status barang (`Ready` / `Stok Habis`) dan berpindah halaman katalog.

**Admin (wajib login)**
- Login dan logout berbasis session dengan password ter-hash.
- Melihat ringkasan stok, serta menambah, mengubah, dan menghapus barang (termasuk foto).

---

## Progres Milestone UAS — Tahap 1
Pengembangan tahap 1 berfokus pada perancangan basis data dan pembangunan halaman katalog publik pada branch `feature/katalog-atk`:

- [x] **Inisialisasi Repository & Struktur Proyek:** Membuat repository GitHub serta memisahkan struktur folder proyek (`config/`, `assets/img/`).
- [x] **Perancangan & Implementasi Basis Data (`database.sql`):** Membuat database `db_toko_atk` dengan tabel `users` (autentikasi admin berbasis password hash) dan tabel `barang` (20 data awal produk alat tulis kantor).
- [x] **Konfigurasi Koneksi Database (`config/koneksi.php`):** Menghubungkan aplikasi PHP dengan MySQL menggunakan ekstensi PDO yang aman dari SQL Injection.
- [x] **Halaman Katalog Produk Publik (`index.php` & `assets/img/`):** 
  - Menampilkan daftar produk lengkap dengan gambar, kategori, harga, dan jumlah stok tanpa perlu login.
  - Fitur pencarian produk berdasarkan nama barang.
  - Filter cepat berdasarkan 4 kategori (*Kertas*, *Alat Tulis*, *Buku*, dan *Peralatan Kantor*).
  - Indikator status ketersediaan stok otomatis (`Ready` untuk stok > 0 dan `Stok Habis` untuk stok = 0).

---

## Progres Milestone UAS — Tahap 2

- [x] **Autentikasi Login Admin (`admin/login.php`):** Autentikasi admin dengan `password_verify()` dan session.
- [x] **Fitur Logout Admin (`admin/logout.php`):** Menghapus data session dan cookie, lalu mengarahkan admin kembali ke halaman login.
- [x] **Dashboard Admin & CRUD Barang (`admin/dashboard.php`):**
   - Halaman terproteksi session, akses tanpa login otomatis diarahkan ke halaman login.
   - Ringkasan statistik stok (total barang, stok ready, dan stok habis).
   - Fitur tambah, ubah, dan hapus data barang lengkap dengan unggah foto produk.
   - Fitur pencarian dan filter kategori pada tabel barang.
- [x] **Pagination Katalog (`index.php`):** Membagi daftar produk menjadi 20 barang per halaman dengan navigasi angka dan panah, serta mempertahankan pencarian dan filter kategori saat berpindah halaman.
