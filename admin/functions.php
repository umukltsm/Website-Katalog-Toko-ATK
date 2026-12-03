
<?php

/**
 * Helper unggah foto barang ke assets/img/
 */
function prosesUploadFoto(
    array $file,
    string $upload_dir,
    string $fallback = 'default.jpg'
): array {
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

    $nama_bersih = preg_replace(
        '/[^a-zA-Z0-9_-]/',
        '_',
        pathinfo($file['name'], PATHINFO_FILENAME)
    );

    $nama_file = ($nama_bersih ?: 'barang')
        . '_' . time()
        . '_' . random_int(100, 999)
        . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $upload_dir . $nama_file)) {
        return [
            'ok' => false,
            'error' => 'Tidak dapat menyimpan gambar ke folder assets/img/.'
        ];
    }

    return ['ok' => true, 'filename' => $nama_file];
}