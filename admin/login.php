<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | UK Stationery</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-visual" aria-label="UK Stationery">
            <a href="../index.php" class="login-logo">UK <span>Stationery</span></a>
            <div class="login-visual-copy">
                <span class="login-eyebrow">WELCOME BACK</span>
                <h1>Everything you need,<br>all in one place.</h1>
                <p>Kelola produk dan pantau persediaan UK Stationery dengan lebih mudah.</p>
            </div>
            <p class="login-visual-footer">MAKE EVERY LITTLE IDEA HAPPEN</p>
        </section>

        <section class="login-form-side">
            <div class="login-card">
                <div class="brand">
                    <h2>Selamat Datang Admin!</h2>
                    <p>Silakan login untuk mengelola toko</p>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Masukkan username admin" required autofocus autocomplete="username">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn-submit"> Login <span aria-hidden="true"></span></button>
                </form>

                <a href="../index.php" class="back-link"> Kembali ke Katalog Publik</a>
            </div>
            <p class="login-copyright">© <?= date('Y'); ?> UK Stationery. All rights reserved.</p>
        </section>
    </main>
</body>
</html>