<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (!$nama || !$username || !$password) {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $hasil = registerUser($nama, $username, $password);
        if ($hasil === true) {
            $_SESSION['success'] = 'Pendaftaran berhasil, silakan login.';
            header('Location: login.php');
            exit;
        } else {
            $error = $hasil; // pesan error dari registerUser()
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="auth-card">
    <h1>Daftar Akun</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="konfirmasi" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

    <div class="auth-switch">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
