<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    if ($id) {
        toggleFavorite($id, $_SESSION['user_id']);
    }
}

header('Location: show.php?id=' . (int)$id);
exit;
