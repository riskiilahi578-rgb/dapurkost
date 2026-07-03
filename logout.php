<?php
session_start();
session_destroy();

session_start();
$_SESSION['success'] = 'Anda telah logout.';
header('Location: index.php');
exit;
