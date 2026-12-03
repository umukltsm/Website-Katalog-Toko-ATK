CREATE DATABASE IF NOT EXISTS db_toko_atk;
USE db_toko_atk;

-- 1. Tabel users untuk Role Admin
CREATE TABLE users (
    id INT AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (username)
);

INSERT INTO users (username, password) VALUES 
('admintoko', '$2y$10$hFyTl/2LotWkgwHwGWXhqeU2Eb3ACiU/Cdn8piRtlUMXKn4bqBTLW');

-- 2. Tabel barang untuk Katalog & Stok ATK
CREATE TABLE barang (
    id INT AUTO_INCREMENT,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    tanggal_ditambahkan TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- 76 sampel data barang ATK 
INSERT INTO `barang`
(`nama_barang`, `kategori`, `harga`, `stok`, `foto`, `tanggal_ditambahkan`)
VALUES
('Kertas HVS A4 Sinar Dunia', 'Kertas', 48000, 15, 'hvs_a4.jpg', '2026-12-03 04:35:07'),
('Kertas HVS F4 Sinar Dunia', 'Kertas', 53000, 12, 'hvs_f4.jpg', '2026-12-03 04:35:07'),
('Kertas Bufalo Warna Campur', 'Kertas', 22000, 7, 'kertas_bufalo.jpg', '2026-12-03 04:35:07'),
('Kertas Foto Glossy A4', 'Kertas', 28000, 9, 'kertas_foto.jpg', '2026-12-03 04:35:07'),
('Amplop Putih Polos Paperline', 'Peralatan Kantor', 500, 250, 'amplop_paperline.jpg', '2026-12-03 04:35:07'),
('Pulpen Pilot Balliner Hitam', 'Alat Tulis', 18000, 24, 'pilot.jpg', '2026-12-03 04:35:07'),
('Pulpen Standard AE7 Hitam', 'Alat Tulis', 20000, 18, 'standard.jpg', '2026-12-03 04:35:07'),
('Pensil Stabilo 2B', 'Alat Tulis', 45000, 14, 'pensil_st_2b.jpg', '2026-12-03 04:35:07'),
('Spidol Whiteboard Snowman Hitam', 'Alat Tulis', 8500, 0, 'spidol_snowman.jpg', '2026-12-03 04:35:07'),
('Penghapus Pensil Joyko', 'Alat Tulis', 3500, 32, 'penghapus_joyko.jpg', '2026-12-03 04:35:07'),
('Buku Tulis Sidu 38 Lembar', 'Buku', 35000, 10, 'buku_sidu_38.jpg', '2026-12-03 04:35:07'),
('Buku Tulis Sidu 58 Lembar', 'Buku', 46000, 8, 'buku_sidu_58.jpg', '2026-12-03 04:35:07'),
('Buku Nota Kontan Paperline', 'Buku', 6500, 20, 'nota_kontan.jpg', '2026-12-03 04:35:07'),
('Buku Kwitansi Paperline', 'Buku', 5500, 16, 'kwitansi_paperline.jpg', '2026-12-03 04:35:07'),
('Buku Folio Bergaris Hardcover', 'Buku', 19000, 6, 'buku_folio.jpg', '2026-12-03 04:35:07'),
('Map Snelhecter Plastik Merah', 'Peralatan Kantor', 3500, 30, 'map.jpg', '2026-12-03 04:35:07'),
('Stapler Kangaro HD-10', 'Peralatan Kantor', 12000, 9, 'stapler_kangaro.jpg', '2026-12-03 04:35:07'),
('Isi Staples Kenko No. 10', 'Peralatan Kantor', 3000, 40, 'isi_staples.jpg', '2026-12-03 04:35:07'),
('Lakban Bening Goldtape', 'Peralatan Kantor', 18500, 50, 'lakban_goldtape.jpg', '2026-12-03 04:35:07'),
('Gunting Kertas Joyko SC-838', 'Peralatan Kantor', 10000, 100, '8fb6aa35eae04eb1b5dac0fd19ab2c1a_tplv-aphluv4xwc-resize-jpeg_700_0_1796271462_350.jpeg', '2026-12-03 04:35:07'),
('Pulpen Kenko Easy Gel Hitam', 'Alat Tulis', 4000, 100, 'kenko_easy_gel_1796301029_765.jpg', '2026-12-03 10:41:02'),
('Kertas Asturo Warna', 'Kertas', 3000, 100, '84b4bc2873861836e215d4d169df1338_resize_w450_nl_1796299006_963.webp', '2026-12-03 11:49:57'),
('Kertas Manila Warna', 'Kertas', 4000, 100, '2ff8c9ebc28bc45c11741d902341e096_1796298991_718.jpg', '2026-12-03 11:49:57'),
('Kertas Kado Motif', 'Kertas', 2000, 500, 'sg-11134201-22120-07f5nqwldclv48_resize_w450_nl_1796298977_508.webp', '2026-12-03 11:49:57'),
('Kertas Origami Sidu 14 x 14 cm', 'Kertas', 4500, 40, 'id-11134207-7r98y-lwp6lwuz259q4f_resize_w450_nl_1796298936_198.webp', '2026-12-03 11:49:57'),
('Kertas Origami Sidu 20 x 20 cm', 'Kertas', 8000, 40, 'id-11134207-7r98y-lwp6lwuz259q4f_resize_w450_nl_1796298944_262.webp', '2026-12-03 11:49:57'),
('Kertas Double Folio Bergaris', 'Kertas', 500, 1000, 'sg-11134201-22110-cqyfdgqnrfjv52_resize_w450_nl_1796298922_132.webp', '2026-12-03 11:49:57'),
('Pensil Warna Kayu Joyko Erasable 24 warna', 'Alat Tulis', 36500, 30, 'id-11134207-7rask-m64z211q4w8w03_resize_w450_nl_1796299115_637.webp', '2026-12-03 11:49:57'),
('Pensil Warna Kayu Joyko Erasable 12 warna', 'Alat Tulis', 19500, 20, 'id-11134207-7rask-m64z211q4w8w03_resize_w450_nl_1796299085_669.webp', '2026-12-03 11:49:57'),
('Pensil Warna Greebel Classic 12 Warna', 'Alat Tulis', 32500, 20, 'images__1__1796299199_580.jpeg', '2026-12-03 11:49:57'),
('Rautan Pensil Joyko B-24', 'Alat Tulis', 5000, 50, 'images__2__1796299224_774.jpeg', '2026-12-03 11:49:57'),
('Rautan Pensil Joyko B-23', 'Alat Tulis', 4000, 50, '7a7296b774dd8ccd693db0635ed264d9_1796299242_685.jpeg', '2026-12-03 11:49:57'),
('Correction Field Joyko', 'Alat Tulis', 5000, 40, 'images__3__1796299276_341.jpeg', '2026-12-03 11:49:57'),
('Correction Pen Greebel', 'Alat Tulis', 5000, 40, 'id-11134207-7rbkd-makys9k3hyah66_1796299308_968.webp', '2026-12-03 11:49:57'),
('Correction Tape Agatis 30 mm', 'Alat Tulis', 12500, 20, 'id-11134207-81ztd-mtkkedqqc8hx22_1796299352_194.jpeg', '2026-12-03 11:49:57'),
('Penggaris Butterfly 30 cm', 'Alat Tulis', 3000, 50, 'id-11134207-81ztq-mf4wsk8pgrgtee_1796299406_686.jpeg', '2026-12-03 11:49:57'),
('Spidol Snowman Marker', 'Alat Tulis', 2500, 50, '98_1796299484_843.jpg', '2026-12-03 11:49:57'),
('Joyko Stabilo Highlighter', 'Alat Tulis', 5000, 40, '632b89aaa3efcbbbcdba8e439e4ff7a4_1796299533_400.jpeg', '2026-12-03 11:49:57'),
('Cutter Kenko L-500', 'Peralatan Kantor', 19500, 20, 'images__4__1796299603_212.jpeg', '2026-12-03 11:49:57'),
('Cutter Joyko A-300A', 'Peralatan Kantor', 7500, 30, 'images__5__1796299625_239.jpeg', '2026-12-03 11:49:57'),
('Cutter Deli DL018B', 'Peralatan Kantor', 9500, 30, 'images__6__1796299669_964.jpeg', '2026-12-03 11:49:57'),
('Sticky Notes Memo Tempel', 'Alat Tulis', 4000, 50, 'images__7__1796299694_970.jpeg', '2026-12-03 11:49:57'),
('Crayon Titi 36 Warna', 'Alat Tulis', 60000, 20, 'images__8__1796299772_203.jpeg', '2026-12-03 11:49:57'),
('Crayon Titi 24 Warna', 'Alat Tulis', 47500, 20, '1baa57534be8d2e6d95b085e82e66562_1796299767_833.jpg', '2026-12-03 11:49:57'),
('Tinta Isi Ulang Spidol Whiteboard Snowman', 'Alat Tulis', 20000, 20, '7f34916bd09cb943354e351cb0e8c7a8_1796299802_904.jpeg', '2026-12-03 11:49:57'),
('Buku Gambar A4 Sidu', 'Buku', 6500, 50, 'images__1__1796300010_199.png', '2026-12-03 11:49:57'),
('Buku Mewarnai Anak Kiky', 'Buku', 6000, 30, 'ce74dc5f4a00494baf4c752311134332_tplv-aphluv4xwc-resize-jpeg_700_0_1796299972_415.jpeg', '2026-12-03 11:49:57'),
('Buku Kas Kwarto', 'Buku', 9000, 20, 'images__11__1796299912_695.jpeg', '2026-12-03 11:49:57'),
('Buku Iqro', 'Buku', 10000, 30, 'images__10__1796299894_351.jpeg', '2026-12-03 11:49:57'),
('Buku Belajar Membaca Anak', 'Buku', 8500, 30, 'images__9__1796299856_131.jpeg', '2026-12-03 11:49:57'),
('Paper Clip Metalik Esco', 'Peralatan Kantor', 6000, 30, 'images__19__1796300370_738.jpeg', '2026-12-03 11:49:57'),
('Paper Clip Deli (Kotak)', 'Peralatan Kantor', 5500, 30, 'images__18__1796300329_908.jpeg', '2026-12-03 11:49:57'),
('Paper Clip Combo (Kotak)', 'Peralatan Kantor', 2500, 50, 'images__17__1796300304_203.jpeg', '2026-12-03 11:49:57'),
('Binder Clip Joyko No.200', 'Peralatan Kantor', 1500, 200, 'images__16__1796300279_407.jpeg', '2026-12-03 11:49:57'),
('Map Kertas Biola', 'Peralatan Kantor', 2500, 50, 'images__15__1796300248_397.jpeg', '2026-12-03 11:49:57'),
('Map Business File Plastik', 'Peralatan Kantor', 4000, 30, '387fb55d-3d19-44b4-9991-8201ccd7816a_1796300226_660.jpg', '2026-12-03 11:49:57'),
('Amplop Cokelat Tali F4', 'Peralatan Kantor', 1500, 50, 'sg-11134201-22120-qct5g8s8mykvda_1796300204_298.jpg', '2026-12-03 11:49:57'),
('Amplop Cokelat Polos F4', 'Peralatan Kantor', 1000, 100, 'images__14__1796300169_479.jpeg', '2026-12-03 11:49:57'),
('Kalkulator Scientific Joyko', 'Peralatan Kantor', 72000, 15, 'images__13__1796300139_681.jpeg', '2026-12-03 11:49:57'),
('Tinta Printer Epson Botol', 'Peralatan Kantor', 110000, 20, 'images__12__1796300049_334.jpeg', '2026-12-03 11:49:57'),
('Klem Kabel Paku Beton (Bungkus)', 'Elektronik & Alat Listrik', 6000, 50, 'images__32__1796301012_370.jpeg', '2026-12-03 11:49:57'),
('Stop Kontak 1 Lubang', 'Elektronik & Alat Listrik', 11500, 30, 'images__31__1796300923_718.jpeg', '2026-12-03 11:49:57'),
('Stop Kontak 2 Lubang', 'Elektronik & Alat Listrik', 16500, 30, 'images__30__1796300875_230.jpeg', '2026-12-03 11:49:57'),
('Stop Kontak 5 Lubang', 'Elektronik & Alat Listrik', 39500, 20, 'images__29__1796300851_451.jpeg', '2026-12-03 11:49:57'),
('Colokan Listrik Broco', 'Elektronik & Alat Listrik', 6000, 50, 'images__28__1796300831_485.jpeg', '2026-12-03 11:49:57'),
('Isolasi Listrik Zzone', 'Elektronik & Alat Listrik', 3500, 100, 'images__27__1796300807_306.jpeg', '2026-12-03 11:49:57'),
('Isolasi Listrik Vector', 'Elektronik & Alat Listrik', 4000, 100, 'images__26__1796300785_663.jpeg', '2026-12-03 11:49:57'),
('Isolasi Listrik Deli', 'Elektronik & Alat Listrik', 7500, 50, 'images__25__1796300739_429.jpeg', '2026-12-03 11:49:57'),
('Kabel Ties Nylon', 'Elektronik & Alat Listrik', 5000, 50, '10000000004376Hassto_a79b543e-6417-4534-af53-c906d0a417b7_900x900_1796300715_534.png', '2026-12-03 11:49:57'),
('Lampu LED Provi 21W', 'Elektronik & Alat Listrik', 55000, 30, 'images__24__1796300685_628.jpeg', '2026-12-03 11:49:57'),
('Baterai AAA', 'Elektronik & Alat Listrik', 4000, 100, 'images__23__1796300645_788.jpeg', '2026-12-03 11:49:57'),
('Baterai AA', 'Elektronik & Alat Listrik', 4000, 100, 'images__22__1796300623_593.jpeg', '2026-12-03 11:49:57'),
('Senter Kepala Dony', 'Elektronik & Alat Listrik', 143000, 20, 'images__21__1796300569_385.jpeg', '2026-12-03 11:49:57'),
('Lampu LED Emergency Meval', 'Elektronik & Alat Listrik', 69000, 20, 'images__20__1796300574_247.jpeg', '2026-12-03 11:49:57'),
('Lampu Tidur LED', 'Elektronik & Alat Listrik', 15000, 20, 'taffled-lampu-tidur-led-eu-plug-sensor-cool-white-240v-05w-lxx3148_1796300456_991.jpeg', '2026-12-03 11:49:57'),
('Remote TV Universal', 'Elektronik & Alat Listrik', 45000, 11, '10569596_1_1796300409_855.webp', '2026-12-03 11:49:57');