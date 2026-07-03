<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $isi = trim($_POST['isi'] ?? '');

    if ($id && $isi) {
        addComment($id, $_SESSION['user_id'], $isi);
        $_SESSION['success'] = 'Komentar berhasil dikirim.';
    }
}

header('Location: show.php?id=' . (int)$id);
exit;
