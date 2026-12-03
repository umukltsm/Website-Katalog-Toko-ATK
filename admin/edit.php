
<?php
require_once 'auth.php';
require_once '../config/koneksi.php';
require_once 'functions.php';

$daftar_kategori = ['Kertas', 'Alat Tulis', 'Buku', 'Peralatan Kantor', 'Elektronik & Alat Listrik'];

$upload_dir = __DIR__ . '/../assets/img/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$pesan_sukses = '';
$pesan_error = '';

// Mengambil ID barang dari URL
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Mengambil data barang
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$barang = $stmt->fetch();

if (!$barang) {
    header("Location: barang.php");
    exit;
}

// Memproses perubahan data barang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $harga       = (int) ($_POST['harga'] ?? -1);
    $stok        = (int) ($_POST['stok'] ?? -1);

    if (
        $nama_barang === '' ||
        !in_array($kategori, $daftar_kategori, true) ||
        $harga < 0 ||
        $stok < 0
    ) {
        $pesan_error = 'Pastikan nama barang, kategori, harga, dan stok valid.';
    } else {
        $upload = prosesUploadFoto(
            $_FILES['foto'] ?? [],
            $upload_dir,
            $barang['foto']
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
                'nama'  => $nama_barang,
                'kat'   => $kategori,
                'harga' => $harga,
                'stok'  => $stok,
                'foto'  => $upload['filename'],
                'id'    => $id,
            ]);

            // Menghapus foto lama jika diganti foto baru
            if (
                $upload['filename'] !== $barang['foto'] &&
                $barang['foto'] !== 'default.jpg'
            ) {
                $old_path = $upload_dir . basename($barang['foto']);

                if (is_file($old_path)) {
                    @unlink($old_path);
                }
            }

            $pesan_sukses = 'Data dan stok barang berhasil diperbarui.';

            // Mengambil ulang data setelah berhasil diperbarui
            $stmt = $pdo->prepare("SELECT * FROM barang WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            $barang = $stmt->fetch();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang | UK Stationery</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="admin-page">

<div class="admin-layout">

    <?php include 'sidebar.php'; ?>

    <main class="admin-main">

        <div class="admin-topbar">
            <h1>Edit Barang</h1>
            <span>
                Halo, <strong><?= htmlspecialchars($_SESSION['admin_username']); ?></strong>
            </span>
        </div>

        <div class="container">

            <?php if ($pesan_sukses !== ''): ?>
                <div class="alert-ok"><?= htmlspecialchars($pesan_sukses); ?></div>
            <?php endif; ?>

            <?php if ($pesan_error !== ''): ?>
                <div class="alert-err"><?= htmlspecialchars($pesan_error); ?></div>
            <?php endif; ?>

            <div class="panel">
                <h2>Edit Barang #<?= (int) $barang['id']; ?></h2>

                <form method="POST" action="edit.php?id=<?= (int) $barang['id']; ?>" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?= (int) $barang['id']; ?>">

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" value="<?= htmlspecialchars($barang['nama_barang']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" required>
                                <?php foreach ($daftar_kategori as $kat): ?>
                                    <option value="<?= htmlspecialchars($kat); ?>" <?= $barang['kategori'] === $kat ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($kat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" min="0" value="<?= (int) $barang['harga']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" min="0" value="<?= (int) $barang['stok']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="form-group form-actions">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="barang.php" class="btn btn-outline">Batal</a>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </main>
</div>

</body>
</html>