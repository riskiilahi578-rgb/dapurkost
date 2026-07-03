<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

// kalau sudah login, langsung lempar ke halaman utama
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $kodeUnik = trim($_POST['kode_unik'] ?? '');

    if ($username && $password) {
        $hasil = loginUser($username, $password, $kodeUnik);
        if ($hasil === true) {
            $_SESSION['success'] = 'Login berhasil, selamat datang!';
            header('Location: index.php');
            exit;
        } else {
            $error = $hasil; // pesan error dari loginUser()
        }
    } else {
        $error = 'Username dan password wajib diisi.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="auth-card">
    <h1>Login</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Kode Unik (khusus admin)</label>
            <input type="text" name="kode_unik" placeholder="Kosongkan jika login sebagai user biasa">
            <div class="help-text">User biasa tidak perlu mengisi kode unik.</div>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <div class="auth-switch">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
