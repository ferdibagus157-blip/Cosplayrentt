<?php
// Menampilkan foto identitas. Hanya admin yang boleh melihat.
require 'akun_helper.php';
require 'config.php';

if (!adalahAdmin()) {
    http_response_code(403);
    exit('Akses ditolak.');
}

$kolom = ($_GET['jenis'] ?? '') === 'selfie' ? 'id_selfie' : 'id_foto';
$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT $kolom AS berkas FROM bookings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$baris = $stmt->get_result()->fetch_assoc();

$jalur = $baris && $baris['berkas'] ? __DIR__ . '/private_identitas/' . basename($baris['berkas']) : '';
if ($jalur === '' || !is_file($jalur)) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$info = getimagesize($jalur);
header('Content-Type: ' . ($info['mime'] ?? 'image/jpeg'));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($jalur);
