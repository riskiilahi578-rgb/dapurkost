<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    if ($id) {
        deleteRecipe($id);
        $_SESSION['success'] = 'Resep berhasil dihapus.';
    }
}

header('Location: index.php');
exit;
