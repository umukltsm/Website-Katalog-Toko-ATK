<?php
require_once 'config/koneksi.php';

$daftar_kategori = ['Kertas', 'Alat Tulis', 'Buku', 'Peralatan Kantor', 'Elektronik & Alat Listrik'];

// ambil parameter pencarian dan filter kategori dari URL (GET)
$keyword  = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

// pagination
$per_halaman = 20; 
$halaman = max(1, (int) ($_GET['hal'] ?? 1));

// kondisi filter (dipakai untuk hitung total dan ambil data)
$where = " WHERE 1=1";
$params = [];

if ($keyword !== '') {
    $where .= " AND nama_barang LIKE :keyword";
    $params[':keyword'] = "%$keyword%";
}

if (
    $kategori !== '' &&
    in_array($kategori, $daftar_kategori, true)
) {
    $where .= " AND kategori = :kategori";
    $params[':kategori'] = $kategori;
}

// hitung total barang sesuai filter
$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM barang" . $where);
$stmt_total->execute($params);
$total_barang = (int) $stmt_total->fetchColumn();

$total_halaman = max(1, (int) ceil($total_barang / $per_halaman));
$halaman = min($halaman, $total_halaman);
$offset = ($halaman - 1) * $per_halaman;

// ambil data untuk halaman ini saja
$stmt = $pdo->prepare("SELECT * FROM barang" . $where . " ORDER BY id DESC LIMIT :limit OFFSET :offset");
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $per_halaman, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$daftar_barang = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | UK Stationery </title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
</head>
<body class="public-page">

<header>
    <a href="index.php" class="brand"> UK Stationery </a>
    <a href="admin/login.php" class="btn-admin">Login Admin</a>
</header>

<div class="container">
    <div class="hero">
    <h1>Katalog Produk UK Stationery</h1>
    <p>Cek harga dan ketersediaan stok barang secara real-time sebelum berkunjung ke UK Stationery.</p>

    <a href="#daftar-produk" class="hero-button">
        Jelajahi Produk
    </a>
    </div>

<div class="catalog-search">
    <form action="index.php" method="GET" class="search-box">
        <?php if ($kategori !== ''): ?>
            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">
        <?php endif; ?>

        <input type="text" name="cari" placeholder="Cari pulpen, kertas HVS, buku tulis..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Cari</button>

        <?php if ($keyword !== ''): ?>
            <a href="index.php<?= $kategori !== '' ? '?kategori=' . urlencode($kategori) : '' ?>" class="reset-btn">Reset</a>
        <?php endif; ?>
    </form>
</div>

    <div class="filter-bar">
        <a href="index.php<?= $keyword !== '' ? '?cari=' . urlencode($keyword) : '' ?>" 
           class="filter-btn <?= $kategori === '' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($daftar_kategori as $kat): ?>
            <?php
                $url = "index.php?kategori=" . urlencode($kat);
                if ($keyword !== '') $url .= "&cari=" . urlencode($keyword);
            ?>
            <a href="<?= $url ?>" class="filter-btn <?= $kategori === $kat ? 'active' : '' ?>">
                <?= htmlspecialchars($kat) ?>
            </a>
        <?php endforeach; ?>
    </div>
    <div id="daftar-produk">

    <?php if (count($daftar_barang) > 0): ?>

    <div class="grid">
            <?php foreach ($daftar_barang as $item): ?>
                <?php
                    // Deteksi otomatis: link URL eksternal atau file lokal di folder assets/img/
                    $foto = $item['foto'];
                    if (strpos($foto, 'http://') === 0 || strpos($foto, 'https://') === 0) {
                        $src_foto = $foto;
                    } elseif (!empty($foto) && file_exists("assets/img/" . $foto)) {
                        $src_foto = "assets/img/" . $foto;
                    } else {
                        // Gambar placeholder otomatis jika file lokal belum diunggah
                        $src_foto = "https://placehold.co/400x300/E5E7EB/374151?text=" . urlencode($item['kategori']);
                    }
                ?>
                <div class="card">
                    <div class="card-img">
                        <img src="<?= htmlspecialchars($src_foto) ?>" alt="<?= htmlspecialchars($item['nama_barang']) ?>">
                    </div>
                    <div class="card-body">
                        <span class="badge-kategori"><?= htmlspecialchars($item['kategori']) ?></span>
                        <h3 class="card-title"><?= htmlspecialchars($item['nama_barang']) ?></h3>
                        <div class="card-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                        <div class="card-footer">
                            <?php if ($item['stok'] == 0): ?>
                                <span class="status-habis">Stok Habis</span>
                            <?php elseif ($item['stok'] <= 10): ?>
                                <span class="status-low">Stok Menipis</span>
                            <?php else: ?>
                                <span class="status-ready">Tersedia</span>
                            <?php endif; ?>

                            <span class="stok-angka">Stok: <?= $item['stok'] ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($total_halaman > 1): ?>
    <?php
        // pertahankan pencarian dan filter saat pindah halaman
        $query_dasar = [];
        if ($keyword !== '')  $query_dasar['cari'] = $keyword;
        if ($kategori !== '') $query_dasar['kategori'] = $kategori;

        $buat_url = function (int $hal) use ($query_dasar) {
            return 'index.php?' . http_build_query($query_dasar + ['hal' => $hal]);
        };

        $mulai   = max(1, $halaman - 2);
        $selesai = min($total_halaman, $halaman + 2);
    ?>
    <div class="pagination">
        <?php if ($halaman > 1): ?>
            <a href="<?= $buat_url($halaman - 1) ?>" class="page-link" aria-label="Halaman sebelumnya">&lsaquo;</a>
        <?php endif; ?>

        <?php if ($mulai > 1): ?>
            <a href="<?= $buat_url(1) ?>" class="page-link">1</a>
            <?php if ($mulai > 2): ?><span class="page-dots">...</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $mulai; $i <= $selesai; $i++): ?>
            <a href="<?= $buat_url($i) ?>" class="page-link <?= $i === $halaman ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($selesai < $total_halaman): ?>
            <?php if ($selesai < $total_halaman - 1): ?><span class="page-dots">...</span><?php endif; ?>
            <a href="<?= $buat_url($total_halaman) ?>" class="page-link"><?= $total_halaman ?></a>
        <?php endif; ?>

        <?php if ($halaman < $total_halaman): ?>
            <a href="<?= $buat_url($halaman + 1) ?>" class="page-link" aria-label="Halaman berikutnya">&rsaquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
        </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-icon">🔎</div>
        <h3>Barang Belum Ditemukan</h3>
        <p>
            Maaf, barang yang kamu cari belum tersedia.
            Coba gunakan kata kunci lain atau pilih kategori berbeda.
        </p>
        <a href="index.php" class="empty-reset">Lihat Semua Produk</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>