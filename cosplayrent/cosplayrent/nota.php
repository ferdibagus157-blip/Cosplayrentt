<?php
require 'config.php';
require 'akses.php';
require 'classes/autoload.php';

// Admin boleh melihat semua nota, pelanggan hanya notanya sendiri
$n = (new Booking())->nota((int)($_GET['id'] ?? 0), $admin ? null : $uid);
if (!$n) {
    http_response_code(404);
    exit('Nota tidak ditemukan.');
}

function e($t) { return htmlspecialchars((string)$t); }
function rp($a) { return 'Rp' . number_format((float)$a, 0, ',', '.'); }
$paket = (int)ceil($n['hari'] / 3);
$status = $n['payment_status'] ?? 'Belum Bayar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota #<?= (int)$n['id'] ?> | Ferdi4nncos</title>
    <style>
        body { margin: 0; padding: 24px; background: #f1efff; font-family: 'Segoe UI', Arial, sans-serif; color: #2b2358; }
        .nota { max-width: 560px; margin: 0 auto; padding: 32px; background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(43,35,88,.15); }
        h1 { margin: 0; font-size: 24px; }
        .kecil { color: #7a74a0; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 8px 0; border-bottom: 1px solid #e8e5f5; vertical-align: top; }
        td:first-child { color: #7a74a0; width: 40%; }
        .total td { font-size: 18px; font-weight: 700; border-bottom: 0; color: #2b2358; }
        .lunas { display: inline-block; padding: 4px 12px; border-radius: 999px; background: #e1f5ec; color: #1f7353; }
        .belum { display: inline-block; padding: 4px 12px; border-radius: 999px; background: #fdf0e0; color: #9a560f; }
        .aksi { text-align: center; margin-top: 20px; }
        button { padding: 10px 24px; border: 0; border-radius: 999px; background: #6c63d9; color: #fff; cursor: pointer; font-size: 15px; }
        @media print { body { background: #fff; padding: 0; } .nota { box-shadow: none; } .aksi { display: none; } }
    </style>
</head>
<body>
<div class="nota">
    <h1>✦ Ferdi4nncos</h1>
    <p class="kecil">Nota penyewaan kostum · No. #<?= (int)$n['id'] ?> · Dicetak <?= date('d/m/Y H:i') ?></p>
    <table>
        <tr><td>Nama penyewa</td><td><?= e($n['customer_name']) ?></td></tr>
        <tr><td>Telepon</td><td><?= e($n['phone']) ?></td></tr>
        <tr><td>Kostum</td><td><?= e($n['kostum']) ?> (<?= e($n['anime']) ?>)</td></tr>
        <tr><td>Tanggal sewa</td><td><?= e($n['rental_date']) ?> s/d <?= e($n['return_date']) ?> (<?= (int)$n['hari'] ?> hari)</td></tr>
        <tr><td>Jumlah</td><td><?= (int)$n['quantity'] ?> kostum</td></tr>
        <tr><td>Harga</td><td><?= rp($n['price']) ?> per 3 hari × <?= $paket ?> paket</td></tr>
        <tr><td>Status pesanan</td><td><?= e($n['status'] ?? 'Menunggu') ?></td></tr>
        <tr><td>Pembayaran</td><td><span class="<?= $status === 'Lunas' ? 'lunas' : 'belum' ?>"><?= e($status) ?></span></td></tr>
        <tr class="total"><td>Total</td><td><?= rp($n['total']) ?></td></tr>
    </table>
    <p class="kecil" style="text-align:center;margin-top:24px">Terima kasih sudah menyewa di Ferdi4nncos.</p>
    <div class="aksi"><button onclick="window.print()">Cetak nota</button></div>
</div>
</body>
</html>
