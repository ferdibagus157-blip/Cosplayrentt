<?php
// Halaman admin hanya untuk akun dengan role 'admin' (login lewat halaman Masuk biasa)
require_once 'akun_helper.php';

if (isset($_GET['keluar'])) {
    unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_role']);
    header('Location: index.php');
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate');

if (empty($_SESSION['user_id'])) {
    header('Location: akun.php?aksi=masuk');
    exit;
}
if (!adalahAdmin()) {
    header('Location: index.php');
    exit;
}
