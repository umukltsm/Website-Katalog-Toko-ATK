
<?php
require_once 'auth.php';
require_once '../config/koneksi.php';
require_once 'functions.php';

$daftar_kategori = ['Kertas', 'Alat Tulis', 'Buku', 'Peralatan Kantor', 'Elektronik & Alat Listrik'];

$upload_dir = __DIR__ . '/../assets/img/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$pesan_error = '';
$buka_modal_tambah = false;
$buka_modal_edit = false;

// Data awal form tambah
$form_tambah = [
    'nama_barang' => '',
    'kategori' => '',
    'harga' => '',
    'stok' => '0'
];

// Data awal form edit
$form_edit = [
    'nama_barang' => '',
    'kategori' => '',
    'harga' => '',
    'stok' => '0'
];

$barang_edit = null;

// Proses hapus barang
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'hapus'
) {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt_cek = $pdo->prepare(
        "SELECT foto FROM barang WHERE id = :id LIMIT 1"
    );
    $stmt_cek->execute(['id' => $id]);
    $item_hapus = $stmt_cek->fetch();

    // Menyiapkan alamat kembali ke halaman Kelola Barang
    $query_kembali = [];

    $cari_hapus = trim($_POST['cari'] ?? '');
    $kategori_hapus = trim($_POST['kategori_filter'] ?? '');
    $hal_hapus = max(1, (int) ($_POST['hal'] ?? 1));

    if ($cari_hapus !== '') {
        $query_kembali['cari'] = $cari_hapus;
    }

    if (in_array($kategori_hapus, $daftar_kategori, true)) {
        $query_kembali['kategori'] = $kategori_hapus;
    }

    $query_kembali['hal'] = $hal_hapus;

    if ($item_hapus) {
        $stmt_hapus = $pdo->prepare(
            "DELETE FROM barang WHERE id = :id"
        );
        $stmt_hapus->execute(['id' => $id]);

        // Menghapus foto barang jika bukan foto default
        if ($item_hapus['foto'] !== 'default.jpg') {
            $img_file = $upload_dir . basename($item_hapus['foto']);

            if (is_file($img_file)) {
                @unlink($img_file);
            }
        }

        $query_kembali['status'] = 'hapus';
    } else {
        $query_kembali['status'] = 'hapus_gagal';
    }

    header(
        "Location: barang.php?" . http_build_query($query_kembali)
    );
    exit;
}

// Mengambil ID barang yang akan diedit
$edit_id = (int) ($_GET['edit_id'] ?? 0);

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'edit'
) {
    $edit_id = (int) ($_POST['id'] ?? 0);
}

// Mengambil data barang untuk modal edit
if ($edit_id > 0) {
    $stmt_edit = $pdo->prepare(
        "SELECT * FROM barang WHERE id = :id LIMIT 1"
    );
    $stmt_edit->execute(['id' => $edit_id]);
    $barang_edit = $stmt_edit->fetch();

    if (!$barang_edit) {
        header("Location: barang.php");
        exit;
    }

    $form_edit = [
        'nama_barang' => $barang_edit['nama_barang'],
        'kategori' => $barang_edit['kategori'],
        'harga' => $barang_edit['harga'],
        'stok' => $barang_edit['stok']
    ];

    // Jika modal dibuka melalui URL
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $buka_modal_edit = true;
    }
}

// Proses tambah barang
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'tambah'
) {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga = (int) ($_POST['harga'] ?? -1);
    $stok = (int) ($_POST['stok'] ?? -1);

    $form_tambah = [
        'nama_barang' => $nama_barang,
        'kategori' => $kategori,
        'harga' => $_POST['harga'] ?? '',
        'stok' => $_POST['stok'] ?? '0'
    ];

    if (
        $nama_barang === '' ||
        !in_array($kategori, $daftar_kategori, true) ||
        $harga <= 0 ||
        $stok <= 0
    ) {
        $pesan_error = 'Lengkapi nama barang, kategori valid, serta harga, dan stok dengan valid';
    } else {
        $upload = prosesUploadFoto(
            $_FILES['foto'] ?? [],
            $upload_dir,
            'default.jpg'
        );

        if (!$upload['ok']) {
            $pesan_error = $upload['error'];
        } else {
            $stmt_tambah = $pdo->prepare(
                "INSERT INTO barang (nama_barang, kategori, harga, stok, foto)
                 VALUES (:nama, :kat, :harga, :stok, :foto)"
            );

            $stmt_tambah->execute([
                'nama' => $nama_barang,
                'kat' => $kategori,
                'harga' => $harga,
                'stok' => $stok,
                'foto' => $upload['filename']
            ]);

            header("Location: barang.php?status=tambah");
            exit;
        }
    }

    $buka_modal_tambah = true;
}

// Proses edit barang
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'edit' &&
    $barang_edit
) {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga = (int) ($_POST['harga'] ?? -1);
    $stok = (int) ($_POST['stok'] ?? -1);

    $form_edit = [
        'nama_barang' => $nama_barang,
        'kategori' => $kategori,
        'harga' => $_POST['harga'] ?? '',
        'stok' => $_POST['stok'] ?? '0'
    ];

    if (
        $nama_barang === '' ||
        !in_array($kategori, $daftar_kategori, true) ||
        $harga <= 0 ||
        $stok < 0
    ) {
        $pesan_error = 'Pastikan nama barang, kategori, harga, dan stok valid.';
    } else {
        $upload = prosesUploadFoto(
            $_FILES['foto'] ?? [],
            $upload_dir,
            $barang_edit['foto']
        );

        if (!$upload['ok']) {
            $pesan_error = $upload['error'];
        } else {
            $stmt_update = $pdo->prepare(
                "UPDATE barang
                 SET nama_barang = :nama,
                     kategori = :kat,
                     harga = :harga,
                     stok = :stok,
                     foto = :foto
                 WHERE id = :id"
            );

            $stmt_update->execute([
                'nama' => $nama_barang,
                'kat' => $kategori,
                'harga' => $harga,
                'stok' => $stok,
                'foto' => $upload['filename'],
                'id' => $edit_id
            ]);

            // Menghapus foto lama jika diganti foto baru
            if (
                $upload['filename'] !== $barang_edit['foto'] &&
                $barang_edit['foto'] !== 'default.jpg'
            ) {
                $old_path = $upload_dir . basename($barang_edit['foto']);

                if (is_file($old_path)) {
                    @unlink($old_path);
                }
            }

            // Kembali ke halaman daftar dengan filter yang sama
            $query_kembali = [];

            if (!empty($_POST['cari'])) {
                $query_kembali['cari'] = $_POST['cari'];
            }

            if (!empty($_POST['kategori_filter'])) {
                $query_kembali['kategori'] = $_POST['kategori_filter'];
            }

            if (!empty($_POST['hal'])) {
                $query_kembali['hal'] = (int) $_POST['hal'];
            }

            $query_kembali['status'] = 'edit';

            header(
                "Location: barang.php?" . http_build_query($query_kembali)
            );
            exit;
        }
    }

    // Jika gagal, modal edit tetap terbuka
    $buka_modal_edit = true;
}

// Pencarian dan filter kategori
$cari = trim($_GET['cari'] ?? '');
$filter_kat = trim($_GET['kategori'] ?? '');

$per_halaman = 8;
$halaman = max(1, (int) ($_GET['hal'] ?? 1));

// Kondisi pencarian dan filter
$where = " WHERE 1=1";
$params = [];

if ($cari !== '') {
    $where .= " AND nama_barang LIKE :cari";
    $params[':cari'] = "%{$cari}%";
}

if ($filter_kat !== '' && in_array($filter_kat, $daftar_kategori, true)) {
    $where .= " AND kategori = :kategori";
    $params[':kategori'] = $filter_kat;
}

// Menghitung total barang sesuai pencarian dan filter
$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM barang" . $where);
$stmt_total->execute($params);

$total_barang = (int) $stmt_total->fetchColumn();

$total_halaman = max(1, (int) ceil($total_barang / $per_halaman));
$halaman = min($halaman, $total_halaman);

$offset = ($halaman - 1) * $per_halaman;

// Mengambil data barang sesuai halaman
$sql = "SELECT * FROM barang" . $where . "
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset";

$stmt_list = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt_list->bindValue($key, $value);
}

$stmt_list->bindValue(':limit', $per_halaman, PDO::PARAM_INT);
$stmt_list->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt_list->execute();
$data_barang = $stmt_list->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Barang | UK Stationery</title>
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

            <h1>Kelola Barang</h1>

            <span>
                Halo, <strong><?= htmlspecialchars($_SESSION['admin_username']); ?></strong>
            </span>
        </div>

        <div class="container">

            <?php if (($_GET['status'] ?? '') === 'tambah'): ?>
                <div class="alert-ok">
                    Barang baru berhasil ditambahkan ke stok.
                </div>
            <?php endif; ?>

            <?php if (($_GET['status'] ?? '') === 'edit'): ?>
                <div class="alert-ok">
                    Data dan stok barang berhasil diperbarui.
                </div>
            <?php endif; ?>

            <?php if (($_GET['status'] ?? '') === 'hapus'): ?>
                <div class="alert-ok">
                    Barang berhasil dihapus dari inventaris.
                </div>
            <?php endif; ?>

            <?php if (($_GET['status'] ?? '') === 'hapus_gagal'): ?>
                <div class="alert-err">
                    Barang gagal dihapus atau sudah tidak ada.
                </div>
            <?php endif; ?>

            <div class="panel">

                <div class="toolbar">

                    <form method="GET" action="barang.php" class="search-form">
                        <input
                            type="text"
                            name="cari"
                            placeholder="Cari nama barang..."
                            value="<?= htmlspecialchars($cari); ?>"
                        >

                        <select name="kategori">
                            <option value="">Semua Kategori</option>

                            <?php foreach ($daftar_kategori as $kat): ?>
                                <option
                                    value="<?= htmlspecialchars($kat); ?>"
                                    <?= $filter_kat === $kat ? 'selected' : ''; ?>
                                >
                                    <?= htmlspecialchars($kat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <?php if ($cari !== '' || $filter_kat !== ''): ?>
                            <a href="barang.php" class="btn btn-outline">
                                Reset
                            </a>
                        <?php endif; ?>
                    </form>

                    <button
                        type="button"
                        class="btn btn-primary"
                        onclick="bukaModalTambah()"
                    >
                        + Tambah Barang
                    </button>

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

                                    if (
                                        strpos($foto_db, 'http://') === 0 ||
                                        strpos($foto_db, 'https://') === 0
                                    ) {
                                        $src = $foto_db;
                                    } elseif (
                                        !empty($foto_db) &&
                                        file_exists(__DIR__ . '/../assets/img/' . $foto_db)
                                    ) {
                                        $src = '../assets/img/' . $foto_db;
                                    } else {
                                        $src = 'https://placehold.co/100x100/E5E7EB/374151?text=ATK';
                                    }

                                    $url_edit = 'barang.php?' . http_build_query([
                                        'edit_id' => (int) $row['id'],
                                        'cari' => $cari,
                                        'kategori' => $filter_kat,
                                        'hal' => $halaman
                                    ]);
                                    ?>

                                    <tr>
                                        <td><?= $offset + $i + 1; ?></td>

                                        <td>
                                            <img
                                                src="<?= htmlspecialchars($src); ?>"
                                                alt="<?= htmlspecialchars($row['nama_barang']); ?>"
                                                class="thumb"
                                            >
                                        </td>

                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($row['nama_barang']); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['kategori']); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format((int) $row['harga'], 0, ',', '.'); ?>
                                        </td>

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

                                                <a
                                                    href="<?= htmlspecialchars($url_edit); ?>"
                                                    class="btn btn-outline btn-sm"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="barang.php"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="hapus"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= (int) $row['id']; ?>"
                                                    >
                                                
                                                    <input
                                                        type="hidden"
                                                        name="cari"
                                                        value="<?= htmlspecialchars($cari); ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="kategori_filter"
                                                        value="<?= htmlspecialchars($filter_kat); ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="hal"
                                                        value="<?= $halaman; ?>"
                                                    >
                                                
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8" class="empty-table-cell">
                                        Belum ada data barang yang sesuai.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_halaman > 1): ?>

                    <?php
                    // Mempertahankan pencarian dan filter saat pindah halaman
                    $query_dasar = [];

                    if ($cari !== '') {
                        $query_dasar['cari'] = $cari;
                    }

                    if ($filter_kat !== '') {
                        $query_dasar['kategori'] = $filter_kat;
                    }

                    $buat_url = function (int $hal) use ($query_dasar) {
                        return 'barang.php?' . http_build_query(
                            $query_dasar + ['hal' => $hal]
                        );
                    };

                    $mulai = max(1, $halaman - 2);
                    $selesai = min($total_halaman, $halaman + 2);
                    ?>

                    <div class="pagination">

                        <?php if ($halaman > 1): ?>
                            <a
                                href="<?= $buat_url($halaman - 1); ?>"
                                class="page-link"
                                aria-label="Halaman sebelumnya"
                            >
                                &lsaquo;
                            </a>
                        <?php endif; ?>

                        <?php if ($mulai > 1): ?>
                            <a href="<?= $buat_url(1); ?>" class="page-link">
                                1
                            </a>

                            <?php if ($mulai > 2): ?>
                                <span class="page-dots">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $mulai; $i <= $selesai; $i++): ?>
                            <a
                                href="<?= $buat_url($i); ?>"
                                class="page-link <?= $i === $halaman ? 'active' : ''; ?>"
                            >
                                <?= $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($selesai < $total_halaman): ?>

                            <?php if ($selesai < $total_halaman - 1): ?>
                                <span class="page-dots">...</span>
                            <?php endif; ?>

                            <a
                                href="<?= $buat_url($total_halaman); ?>"
                                class="page-link"
                            >
                                <?= $total_halaman; ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($halaman < $total_halaman): ?>
                            <a
                                href="<?= $buat_url($halaman + 1); ?>"
                                class="page-link"
                                aria-label="Halaman berikutnya"
                            >
                                &rsaquo;
                            </a>
                        <?php endif; ?>

                    </div>

                <?php endif; ?>

                <!-- MODAL TAMBAH BARANG -->
                <div
                    class="modal-overlay <?= $buka_modal_tambah ? 'is-open' : ''; ?>"
                    id="modalTambah"
                >
                    <div class="modal-card">

                        <div class="modal-header">
                            <div>
                                <h2>Tambah Barang Baru</h2>
                                <p>
                                    Masukkan informasi barang yang ingin ditambahkan.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="modal-close"
                                onclick="tutupModalTambah()"
                                aria-label="Tutup modal"
                            >
                                &times;
                            </button>
                        </div>

                        <?php if ($buka_modal_tambah && $pesan_error !== ''): ?>
                            <div class="alert-err">
                                <?= htmlspecialchars($pesan_error); ?>
                            </div>
                        <?php endif; ?>

                        <form
                            method="POST"
                            action="barang.php"
                            enctype="multipart/form-data"
                        >
                            <input type="hidden" name="aksi" value="tambah">

                            <div class="modal-form-grid">

                                <div class="form-group modal-full">
                                    <label>Nama Barang</label>
                                    <input
                                        type="text"
                                        name="nama_barang"
                                        placeholder="Contoh: Pulpen Gel Hitam"
                                        value="<?= htmlspecialchars($form_tambah['nama_barang']); ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori" required>
                                        <option value="">
                                            -- Pilih Kategori --
                                        </option>

                                        <?php foreach ($daftar_kategori as $kat): ?>
                                            <option
                                                value="<?= htmlspecialchars($kat); ?>"
                                                <?= $form_tambah['kategori'] === $kat ? 'selected' : ''; ?>
                                            >
                                                <?= htmlspecialchars($kat); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Harga (Rp)</label>
                                    <input
                                        type="number"
                                        name="harga"
                                        min="1"
                                        placeholder="5000"
                                        value="<?= htmlspecialchars((string) $form_tambah['harga']); ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Stok Awal (Pcs)</label>
                                    <input
                                        type="number"
                                        name="stok"
                                        min="1"
                                        value="<?= htmlspecialchars((string) $form_tambah['stok']); ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Foto Barang (Opsional)</label>
                                    <input
                                        type="file"
                                        name="foto"
                                        accept=".jpg,.jpeg,.png,.webp"
                                    >
                                    <small>
                                        Maksimal 2 MB. Format JPG, PNG, atau WEBP.
                                    </small>
                                </div>

                            </div>

                            <div class="modal-actions">
                                <button
                                    type="button"
                                    class="btn btn-outline"
                                    onclick="tutupModalTambah()"
                                >
                                    Batal
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    Simpan Barang
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
                <!-- AKHIR MODAL TAMBAH BARANG -->

                <!-- MODAL EDIT BARANG -->
                <div
                    class="modal-overlay <?= $buka_modal_edit ? 'is-open' : ''; ?>"
                    id="modalEdit"
                >
                    <div class="modal-card">

                        <div class="modal-header">
                            <div>
                                <h2>Edit Barang</h2>
                                <p>
                                    Perbarui informasi barang yang dipilih.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="modal-close"
                                onclick="tutupModalEdit()"
                                aria-label="Tutup modal"
                            >
                                &times;
                            </button>
                        </div>

                        <?php if ($buka_modal_edit && $pesan_error !== ''): ?>
                            <div class="alert-err">
                                <?= htmlspecialchars($pesan_error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($barang_edit): ?>
                            <form
                                method="POST"
                                action="barang.php"
                                enctype="multipart/form-data"
                            >
                                <input type="hidden" name="aksi" value="edit">
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $barang_edit['id']; ?>"
                                >

                                <input
                                    type="hidden"
                                    name="cari"
                                    value="<?= htmlspecialchars($cari); ?>"
                                >

                                <input
                                    type="hidden"
                                    name="kategori_filter"
                                    value="<?= htmlspecialchars($filter_kat); ?>"
                                >

                                <input
                                    type="hidden"
                                    name="hal"
                                    value="<?= $halaman; ?>"
                                >

                                <div class="modal-form-grid">

                                    <div class="form-group modal-full">
                                        <label>Nama Barang</label>
                                        <input
                                            type="text"
                                            name="nama_barang"
                                            value="<?= htmlspecialchars($form_edit['nama_barang']); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>Kategori</label>
                                        <select name="kategori" required>
                                            <?php foreach ($daftar_kategori as $kat): ?>
                                                <option
                                                    value="<?= htmlspecialchars($kat); ?>"
                                                    <?= $form_edit['kategori'] === $kat ? 'selected' : ''; ?>
                                                >
                                                    <?= htmlspecialchars($kat); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Harga (Rp)</label>
                                        <input
                                            type="number"
                                            name="harga"
                                            min="1"
                                            value="<?= htmlspecialchars((string) $form_edit['harga']); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>Stok (Pcs)</label>
                                        <input
                                            type="number"
                                            name="stok"
                                            min="0"
                                            value="<?= htmlspecialchars((string) $form_edit['stok']); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>Ganti Foto (Opsional)</label>
                                        <input
                                            type="file"
                                            name="foto"
                                            accept=".jpg,.jpeg,.png,.webp"
                                        >
                                        <small>
                                            Kosongkan jika tidak ingin mengganti foto.
                                        </small>
                                    </div>

                                </div>

                                <div class="modal-actions">
                                    <button
                                        type="button"
                                        class="btn btn-outline"
                                        onclick="tutupModalEdit()"
                                    >
                                        Batal
                                    </button>

                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
                <!-- AKHIR MODAL EDIT BARANG -->

            </div>
        </div>

    </main>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-overlay" id="modalHapus">
    <div class="modal-card modal-hapus-card">
        <div class="modal-header">
            <div>
                <h2>Konfirmasi Hapus</h2>
                <p>Pastikan kembali sebelum menghapus barang.</p>
            </div>
        </div>

        <div class="modal-body">
            <p>Yakin ingin menghapus barang ini?</p>
            <p>Barang yang sudah dihapus tidak dapat dikembalikan.</p>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-outline" id="batalHapus">
                Batal
            </button>

            <button type="button" class="btn btn-danger" id="konfirmasiHapus">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script src="menu.js"></script>
</body>
</html>