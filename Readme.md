# Website Katalog Produk dan Manajemen Stok — UK Stationery (Toko ATK)
UK Stationery merupakan website berbasis PHP dan MySQL (PDO) untuk menampilkan katalog produk atk kepada pelanggan serta menyediakan panel admin untuk mengelola inventaris barang. Pengunjung dapat melihat informasi produk, harga, dan ketersediaan stok sebelum datang ke toko, sedangkan admin dapat mengelola data barang melalui dashboard.

## Fungsi Website

**Pengunjung (tanpa login)**
- Melihat katalog produk beserta foto, kategori, harga, dan jumlah stok.
- Mencari barang berdasarkan nama produk.
- Menyaring produk berdasarkan kategori.
- Melihat status ketersediaan barang (`Ready`, `Stok Menipis`, dan `Stok Habis`).
- Berpindah halaman katalog menggunakan fitur pagination.

**Admin (wajib login)**
- Login dan logout menggunakan session dengan password yang telah di-hash.
- Melihat ringkasan inventaris melalui dashboard.
- Melihat total barang, stok tersedia, stok menipis, dan stok habis.
- Menambah, mengubah, dan menghapus data barang.
- Mengunggah dan mengelola foto produk.
- Mencari dan menyaring data barang berdasarkan kategori.

---

## Progres Milestone UAS - Tahap 1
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

## Progres Milestone UAS - Tahap 2

- [x] **Autentikasi Login Admin (`admin/login.php`):** Autentikasi admin dengan `password_verify()` dan session.
- [x] **Fitur Logout Admin (`admin/logout.php`):** Menghapus data session dan cookie, lalu mengarahkan admin kembali ke halaman login.
- [x] **Dashboard Admin & CRUD Barang (`admin/dashboard.php`):**
   - Halaman terproteksi session, akses tanpa login otomatis diarahkan ke halaman login.
   - Ringkasan statistik stok (total barang, stok ready, dan stok habis).
   - Fitur tambah, ubah, dan hapus data barang lengkap dengan unggah foto produk.
   - Fitur pencarian dan filter kategori pada tabel barang.
- [x] **Pagination Katalog (`index.php`):** Membagi daftar produk menjadi 20 barang per halaman dengan navigasi angka dan panah, serta mempertahankan pencarian dan filter kategori saat berpindah halaman.

---

## Progres Milestone UAS - Tahap akhir
Pengembangan tahap akhir berfokus pada penyempurnaan aplikasi, pembaruan data inventaris, dan dokumentasi proyek.

- [x] **Pembaruan Data Awal Database (`database.sql`):** Memperbarui data awal inventaris menjadi 76 sampel produk ATK beserta kategori, harga, stok, foto, dan tanggal penambahan.
- [x] **Penambahan Aset Foto Produk (`assets/img/`):** Melengkapi aset gambar produk untuk mendukung tampilan katalog inventaris.
- [x] **Penyempurnaan Dashboard Admin:** Menata ulang tampilan dashboard agar ringkasan inventaris dan pengelolaan barang lebih terstruktur.
- [x] **Penyempurnaan Antarmuka:** Memperbaiki tampilan dan tata letak halaman agar lebih konsisten dan mudah digunakan.
- [x] **Pembuatan Stylesheet Utama (style.css):** Membuat stylesheet untuk mengatur tampilan visual website, termasuk warna, tipografi, tata letak, dan konsistensi antarmuka.
