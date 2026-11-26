<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$daftar_kategori = ['Kertas', 'Alat Tulis', 'Buku', 'Peralatan Kantor'];
$upload_dir = __DIR__ . '/../assets/img/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$pesan_sukses = '';
$pesan_error = '';

/**
 * Helper unggah foto barang ke assets/img/
 */
function prosesUploadFoto(array $file, string $upload_dir, string $fallback = 'default.jpg'): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => $fallback];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengunggah file gambar.'];
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext, true)) {
        return ['ok' => false, 'error' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran foto maksimal 2 MB.'];
    }

    $nama_bersih = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $nama_file = ($nama_bersih ?: 'barang') . '_' . time() . '_' . random_int(100, 999) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $upload_dir . $nama_file)) {
        return ['ok' => false, 'error' => 'Tidak dapat menyimpan gambar ke folder assets/img/.'];
    }

    return ['ok' => true, 'filename' => $nama_file];
}

// --- CREATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $harga       = (int) ($_POST['harga'] ?? -1);
    $stok        = (int) ($_POST['stok'] ?? -1);

    if ($nama_barang === '' || !in_array($kategori, $daftar_kategori, true) || $harga < 0 || $stok < 0) {
        $pesan_error = 'Lengkapi nama barang, kategori valid, serta harga dan stok (>= 0).';
    } else {
        $upload = prosesUploadFoto($_FILES['foto'] ?? [], $upload_dir, 'default.jpg');
        if (!$upload['ok']) {
            $pesan_error = $upload['error'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, kategori, harga, stok, foto) VALUES (:nama, :kat, :harga, :stok, :foto)");
            $stmt->execute([
                'nama'  => $nama_barang,
                'kat'   => $kategori,
                'harga' => $harga,
                'stok'  => $stok,
                'foto'  => $upload['filename'],
            ]);
            $pesan_sukses = 'Barang baru berhasil ditambahkan ke stok.';
        }
    }
}

// --- UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'edit') {
    $id          = (int) ($_POST['id'] ?? 0);
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $harga       = (int) ($_POST['harga'] ?? -1);
    $stok        = (int) ($_POST['stok'] ?? -1);

    $stmt_lama = $pdo->prepare("SELECT * FROM barang WHERE id = :id LIMIT 1");
    $stmt_lama->execute(['id' => $id]);
    $barang_lama = $stmt_lama->fetch();

    if (!$barang_lama) {
        $pesan_error = 'Data barang tidak ditemukan.';
    } elseif ($nama_barang === '' || !in_array($kategori, $daftar_kategori, true) || $harga < 0 || $stok < 0) {
        $pesan_error = 'Pastikan nama barang, kategori, harga, dan stok valid.';
    } else {
        $upload = prosesUploadFoto($_FILES['foto'] ?? [], $upload_dir, $barang_lama['foto']);
        if (!$upload['ok']) {
            $pesan_error = $upload['error'];
        } else {
            $stmt = $pdo->prepare("UPDATE barang SET nama_barang = :nama, kategori = :kat, harga = :harga, stok = :stok, foto = :foto WHERE id = :id");
            $stmt->execute([
                'nama'  => $nama_barang,
                'kat'   => $kategori,
                'harga' => $harga,
                'stok'  => $stok,
                'foto'  => $upload['filename'],
                'id'    => $id,
            ]);

            // Hapus foto lama jika diganti file baru dan bukan default.jpg
            if ($upload['filename'] !== $barang_lama['foto'] && $barang_lama['foto'] !== 'default.jpg') {
                $old_path = $upload_dir . basename($barang_lama['foto']);
                if (is_file($old_path)) {
                    @unlink($old_path);
                }
            }
            $pesan_sukses = 'Data dan stok barang berhasil diperbarui.';
        }
    }
}

// --- DELETE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt_cek = $pdo->prepare("SELECT foto FROM barang WHERE id = :id LIMIT 1");
    $stmt_cek->execute(['id' => $id]);
    $item_hapus = $stmt_cek->fetch();

    if ($item_hapus) {
        $stmt_del = $pdo->prepare("DELETE FROM barang WHERE id = :id");
        $stmt_del->execute(['id' => $id]);

        if ($item_hapus['foto'] !== 'default.jpg') {
            $img_file = $upload_dir . basename($item_hapus['foto']);
            if (is_file($img_file)) {
                @unlink($img_file);
            }
        }
        $pesan_sukses = 'Barang berhasil dihapus dari database.';
    } else {
        $pesan_error = 'Barang gagal dihapus atau sudah tidak ada.';
    }
}

// --- READ (Daftar Barang + Filter) ---
$cari = trim($_GET['cari'] ?? '');
$filter_kat = trim($_GET['kategori'] ?? '');

$sql = "SELECT * FROM barang WHERE 1=1";
$params = [];

if ($cari !== '') {
    $sql .= " AND nama_barang LIKE :cari";
    $params['cari'] = "%{$cari}%";
}
if ($filter_kat !== '' && in_array($filter_kat, $daftar_kategori, true)) {
    $sql .= " AND kategori = :kategori";
    $params['kategori'] = $filter_kat;
}
$sql .= " ORDER BY id DESC";

$stmt_list = $pdo->prepare($sql);
$stmt_list->execute($params);
$data_barang = $stmt_list->fetchAll();

// Data barang yang sedang diedit (jika klik tombol Edit)
$edit_item = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $stmt_edit = $pdo->prepare("SELECT * FROM barang WHERE id = :id LIMIT 1");
    $stmt_edit->execute(['id' => $edit_id]);
    $edit_item = $stmt_edit->fetch() ?: null;
}

// Ringkasan statistik cepat
$total_item = (int) $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$total_habis = (int) $pdo->query("SELECT COUNT(*) FROM barang WHERE stok <= 0")->fetchColumn();
$total_ready = $total_item - $total_habis;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | UK Stationery</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; }
        body { background-color: #FAF8F5; color: #222222; line-height: 1.5; }
        header {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E5E0D8;
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .brand { font-size: 1.15rem; font-weight: 700; color: #1E3A8A; text-decoration: none; }
        .nav-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 0.85rem; }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background-color: #1E3A8A; color: #FFFFFF; }
        .btn-primary:hover { background-color: #162D6B; }
        .btn-outline { background-color: #FFFFFF; color: #374151; border: 1px solid #D1D5DB; }
        .btn-danger { background-color: #DC2626; color: #FFFFFF; }
        .btn-danger:hover { background-color: #B91C1C; }
        .btn-sm { padding: 6px 10px; font-size: 0.78rem; }

        .container { max-width: 1180px; margin: 0 auto; padding: 28px 20px; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            padding: 16px;
        }
        .stat-label { font-size: 0.78rem; color: #6B7280; font-weight: 600; }
        .stat-value { font-size: 1.4rem; font-weight: 700; color: #111827; margin-top: 4px; }

        .alert-ok {
            background: #DCFCE7; color: #166534; border: 1px solid #86EFAC;
            padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 0.88rem;
        }
        .alert-err {
            background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5;
            padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 0.88rem;
        }

        .panel {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .panel h2 { font-size: 1.05rem; margin-bottom: 14px; color: #111827; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            align-items: end;
        }
        .form-group label { display: block; font-size: 0.78rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
        .form-group input, .form-group select {
            width: 100%; padding: 9px 12px; border: 1px solid #D1D5DB; border-radius: 7px; font-size: 0.85rem;
        }

        .toolbar {
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 10px; margin-bottom: 16px;
        }
        .search-form { display: flex; gap: 8px; flex-wrap: wrap; }
        .search-form input, .search-form select {
            padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 7px; font-size: 0.85rem;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid #E5E7EB; }
        th { background-color: #F9FAFB; font-weight: 700; color: #374151; }
        .thumb { width: 46px; height: 46px; object-fit: contain; background: #F3F4F6; border-radius: 6px; padding: 3px; }
        .badge-ok { background: #DCFCE7; color: #166534; padding: 3px 9px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .badge-out { background: #FEE2E2; color: #991B1B; padding: 3px 9px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .aksi-group { display: flex; gap: 6px; align-items: center; }
    </style>
</head>
<body>

<header>
    <a href="dashboard.php" class="brand">UK Stationery - Panel Admin</a>
    <div class="nav-actions">
        <span>Halo, <strong><?= htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
        <a href="../index.php" class="btn btn-outline">Lihat Katalog</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<div class="container">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Jenis Barang</div>
            <div class="stat-value"><?= $total_item; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Tersedia (Ready)</div>
            <div class="stat-value"><?= $total_ready; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Habis</div>
            <div class="stat-value"><?= $total_habis; ?></div>
        </div>
    </div>

    <?php if ($pesan_sukses !== ''): ?>
        <div class="alert-ok"><?= htmlspecialchars($pesan_sukses); ?></div>
    <?php endif; ?>
    <?php if ($pesan_error !== ''): ?>
        <div class="alert-err"><?= htmlspecialchars($pesan_error); ?></div>
    <?php endif; ?>

    <!-- Form Tambah atau Edit Barang -->
    <div class="panel">
        <?php if ($edit_item): ?>
            <h2>Edit Barang #<?= (int) $edit_item['id']; ?></h2>
            <form method="POST" action="dashboard.php" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?= (int) $edit_item['id']; ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?= htmlspecialchars($edit_item['nama_barang']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat); ?>" <?= $edit_item['kategori'] === $kat ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($kat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" min="0" value="<?= (int) $edit_item['harga']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" min="0" value="<?= (int) $edit_item['stok']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="form-group" style="display:flex; gap:8px;">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn btn-outline">Batal</a>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <h2>Tambah Barang Baru</h2>
            <form method="POST" action="dashboard.php" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="tambah">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" placeholder="Contoh: Pulpen Gel Hitam" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" min="0" placeholder="5000" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" min="0" placeholder="10" required>
                    </div>
                    <div class="form-group">
                        <label>Foto Barang (Opsional)</label>
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">+ Tambah Barang</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <!-- Tabel Daftar Barang -->
    <div class="panel">
        <div class="toolbar">
            <h2 style="margin:0;">Daftar Inventaris &amp; Stok Barang</h2>
            <form method="GET" action="dashboard.php" class="search-form">
                <input type="text" name="cari" placeholder="Cari nama barang..." value="<?= htmlspecialchars($cari); ?>">
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <option value="<?= htmlspecialchars($kat); ?>" <?= $filter_kat === $kat ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($cari !== '' || $filter_kat !== ''): ?>
                    <a href="dashboard.php" class="btn btn-outline">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data_barang) > 0): ?>
                        <?php foreach ($data_barang as $i => $row): ?>
                            <?php
                                $foto_db = $row['foto'];
                                if (strpos($foto_db, 'http://') === 0 || strpos($foto_db, 'https://') === 0) {
                                    $src = $foto_db;
                                } elseif (!empty($foto_db) && file_exists(__DIR__ . '/../assets/img/' . $foto_db)) {
                                    $src = '../assets/img/' . $foto_db;
                                } else {
                                    $src = 'https://placehold.co/100x100/E5E7EB/374151?text=ATK';
                                }
                            ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td><img src="<?= htmlspecialchars($src); ?>" alt="<?= htmlspecialchars($row['nama_barang']); ?>" class="thumb"></td>
                                <td><strong><?= htmlspecialchars($row['nama_barang']); ?></strong></td>
                                <td><?= htmlspecialchars($row['kategori']); ?></td>
                                <td>Rp <?= number_format((int) $row['harga'], 0, ',', '.'); ?></td>
                                <td><?= (int) $row['stok']; ?></td>
                                <td>
                                    <?php if ((int) $row['stok'] > 0): ?>
                                        <span class="badge-ok">Ready</span>
                                    <?php else: ?>
                                        <span class="badge-out">Stok Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="dashboard.php?edit_id=<?= (int) $row['id']; ?>" class="btn btn-outline btn-sm">Edit</a>
                                        <form method="POST" action="dashboard.php" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id" value="<?= (int) $row['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center; color:#6B7280; padding:24px;">
                                Belum ada data barang yang sesuai.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>