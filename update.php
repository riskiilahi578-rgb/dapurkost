<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $nama = trim($_POST['nama'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $bahan = trim($_POST['bahan'] ?? '');
    $langkah = trim($_POST['langkah'] ?? '');
    $populer = isset($_POST['populer']) ? 1 : 0;
    $tanpaKompor = isset($_POST['tanpa_kompor']) ? 1 : 0;
    $waktu = $_POST['waktu_menit'] !== '' ? (int)$_POST['waktu_menit'] : null;
    $porsi = $_POST['porsi'] !== '' ? (int)$_POST['porsi'] : null;
    $biaya = $_POST['biaya'] !== '' ? (int)$_POST['biaya'] : null;
    $foto = uploadFoto($_FILES['foto'] ?? null); // null kalau tidak upload foto baru

    if ($id && $nama && in_array($kategori, ['makanan', 'minuman']) && $bahan && $langkah) {
        updateRecipe($id, $nama, $kategori, $bahan, $langkah, $foto, $populer, $waktu, $porsi, $biaya, $tanpaKompor);
        $_SESSION['success'] = 'Resep berhasil diperbarui.';
    }
}

header('Location: index.php');
exit;
