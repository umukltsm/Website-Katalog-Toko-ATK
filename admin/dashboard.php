<?php
require_once 'auth.php';
require_once '../config/koneksi.php';

$upload_dir = __DIR__ . '/../assets/img/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$pesan_sukses = '';
$pesan_error = '';

// Statistik dashboard
$total_item = (int) $pdo->query(
    "SELECT COUNT(*) FROM barang"
)->fetchColumn();

$total_stok = (int) $pdo->query(
    "SELECT COALESCE(SUM(stok), 0) FROM barang"
)->fetchColumn();

$total_ready = (int) $pdo->query(
    "SELECT COUNT(*) FROM barang WHERE stok > 0"
)->fetchColumn();

$total_habis = (int) $pdo->query(
    "SELECT COUNT(*) FROM barang WHERE stok = 0"
)->fetchColumn();

// Mengambil barang dengan stok menipis (1–10 pcs)
$stmt_menipis = $pdo->query(
    "SELECT id, nama_barang, kategori, stok
     FROM barang
     WHERE stok BETWEEN 1 AND 10
     ORDER BY stok ASC, nama_barang ASC"
);
$data_menipis = $stmt_menipis->fetchAll();

// Mengambil 5 barang terbaru ditambahkan
$stmt_terbaru = $pdo->query(
    "SELECT id, nama_barang, kategori, stok, tanggal_ditambahkan
     FROM barang
     ORDER BY tanggal_ditambahkan DESC, id DESC
     LIMIT 5"
);
$data_terbaru = $stmt_terbaru->fetchAll();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | UK Stationery</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    
</head>
<body class="admin-page">

<div class="admin-layout">

    <?php include 'sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="admin-main">

        <div class="admin-topbar">
            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu"
                aria-expanded="false"
            >
                &#9776;
            </button>

            <h1>Dashboard</h1>
            <span>
                Halo, <strong><?= htmlspecialchars($_SESSION['admin_username']); ?></strong>
            </span>
        </div>

    
<div class="container">

    <!-- Statistik Dashboard -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Jenis Barang</div>
            <div class="stat-value"><?= $total_item; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Stok (Pcs)</div>
            <div class="stat-value"><?= $total_stok; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Jenis Barang Tersedia</div>
            <div class="stat-value"><?= $total_ready; ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Jenis Barang Habis</div>
            <div class="stat-value"><?= $total_habis; ?></div>
        </div>

    </div>

    <!-- Notifikasi -->
    <?php if ($pesan_sukses !== ''): ?>
        <div class="alert-ok">
            <?= htmlspecialchars($pesan_sukses); ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan_error !== ''): ?>
        <div class="alert-err">
            <?= htmlspecialchars($pesan_error); ?>
        </div>
    <?php endif; ?>

    <!-- Informasi Stok -->
    <div class="dashboard-info-grid">

        <!-- Stok Menipis -->
        <div class="panel dashboard-info-panel">

            <h2>Stok Menipis</h2>
            <p class="dashboard-description">
                Barang dengan jumlah stok 1–10 pcs.
            </p>

            <?php if (count($data_menipis) > 0): ?>

                <div class="dashboard-list">

                    <?php foreach ($data_menipis as $item): ?>
                        <div class="dashboard-list-item">

                            <div>
                                <strong>
                                    <?= htmlspecialchars($item['nama_barang']); ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($item['kategori']); ?>
                                </small>
                            </div>

                            <span class="badge-warning">
                                <?= (int) $item['stok']; ?> pcs
                            </span>

                        </div>
                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="dashboard-empty">
                    Tidak ada barang dengan stok menipis.
                </p>

            <?php endif; ?>

        </div>

        <!-- Barang Terbaru -->
        <div class="panel dashboard-info-panel">

            <h2>Barang Terbaru Ditambahkan</h2>
            <p class="dashboard-description">
                Lima barang terakhir yang dimasukkan ke inventaris.
            </p>

            <?php if (count($data_terbaru) > 0): ?>

                <div class="dashboard-list">

                    <?php foreach ($data_terbaru as $item): ?>
                        <div class="dashboard-list-item">

                            <div>
                                <strong>
                                    <?= htmlspecialchars($item['nama_barang']); ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($item['kategori']); ?>
                                </small>
                            </div>

                            <span class="dashboard-stock">
                                <?= (int) $item['stok']; ?> pcs
                            </span>

                        </div>
                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="dashboard-empty">
                    Belum ada barang yang ditambahkan.
                </p>

            <?php endif; ?>

        </div>

    </div>

    </div>
    </main>

</div>
<script src="menu.js"></script>
</body>
</html>