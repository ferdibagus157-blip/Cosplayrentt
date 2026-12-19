<?php
// Dipakai penyewaan.php dan pembayaran.php.
// Admin melihat semua pesanan, pelanggan hanya melihat pesanannya sendiri.
require_once 'akun_helper.php';

if ($conn->query("SHOW COLUMNS FROM bookings LIKE 'user_id'")->num_rows === 0) {
    $conn->query("ALTER TABLE bookings ADD user_id INT NULL");
}

$admin = adalahAdmin();
$uid = (int)($_SESSION['user_id'] ?? 0);

if (!$admin && $uid === 0) {
    header('Location: akun.php?aksi=masuk');
    exit;
}

$saring = $admin ? '' : " AND b.user_id = $uid";
