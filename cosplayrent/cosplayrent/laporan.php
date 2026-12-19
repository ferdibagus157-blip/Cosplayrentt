<?php
require 'akun_helper.php';
require 'config.php';
require 'classes/autoload.php';

// Hanya akun dengan role admin
if (!adalahAdmin()) {
    header('Location: ' . (empty($_SESSION['user_id']) ? 'akun.php?aksi=masuk' : 'index.php'));
    exit;
}

$booking = new Booking();

// Ekspor CSV (bisa dibuka di Excel)
if (isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-pesanan-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['No', 'Dibuat', 'Penyewa', 'Telepon', 'Kostum', 'Jumlah', 'Tgl sewa', 'Tgl kembali', 'Status', 'Pembayaran', 'Total']);
    foreach ($booking->semuaUntukCsv() as $r) {
        fputcsv($out, [$r['id'], $r['created_at'], $r['customer_name'], $r['phone'], $r['kostum'], $r['quantity'],
            $r['rental_date'], $r['return_date'], $r['status'], $r['payment_status'], (int)$r['total']]);
    }
    fclose($out);
    exit;
}

$bulanan = $booking->pendapatanPerBulan(6);
$terlaris = $booking->kostumTerlaris(5);
$status = $booking->jumlahPerStatus();
$maksBulan = max(array_merge([1], array_map(fn($b) => (float)$b['total'], $bulanan)));
$maksLaris = max(array_merge([1], array_map(fn($k) => (int)$k['jumlah'], $terlaris)));
$totalPesanan = max(1, array_sum(array_map(fn($s) => (int)$s['n'], $status)));

function e($t) { return htmlspecialchars((string)$t); }
function rupiah($a) { return 'Rp' . number_format((float)$a, 0, ',', '.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .isi { margin: 24px 32px 32px; display: grid; gap: 20px; }
        .panel { padding: 22px; background: #fff; border-radius: 16px; }
        .panel h3 { margin: 0 0 16px; color: #2b2358; }
        .baris { display: grid; grid-template-columns: 130px 1fr 110px; gap: 12px; align-items: center; margin-bottom: 10px; font-size: 14px; }
        .batang { height: 18px; border-radius: 999px; background: #eeecfc; overflow: hidden; }
        .batang span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #6c63d9, #3b2f85); }
        .batang.hijau span { background: linear-gradient(90deg, #2f9e75, #1f7353); }
        .aksi-atas { display: flex; flex-wrap: wrap; gap: 10px; margin: 24px 32px 0; }
        .aksi-atas a, .aksi-atas button { padding: 10px 18px; border: 0; border-radius: 999px; background: #6c63d9; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
        .kosong { color: #7a74a0; }
        @media print { .sidebar, .aksi-atas, .tombol-tema, .tombol-menu { display: none !important; } .main-wrapper { margin-left: 0 !important; } }
    </style>
</head>
<body class="dashboard-layout">

<aside class="sidebar">
    <div class="sidebar-logo"><img src="assets/img/favicon.png" alt="" style="width:32px;height:32px;border-radius:8px"><span>Ferdi4nncos</span></div>
    <p class="sidebar-label">ADMIN</p>
    <nav class="sidebar-menu">
        <a href="admin.php" class="sidebar-link"><span class="menu-icon">▦</span>Pesanan</a>
        <a href="laporan.php" class="sidebar-link active"><span class="menu-icon">▤</span>Laporan</a>
        <a href="kostum_admin.php" class="sidebar-link"><span class="menu-icon">♡</span>Kelola kostum</a>
        <a href="index.php" class="sidebar-link"><span class="menu-icon">↗</span>Lihat website</a>
    </nav>
    <p class="sidebar-label sidebar-label-bottom">AKUN</p>
    <nav class="sidebar-menu">
        <a href="admin.php?keluar=1" class="sidebar-link"><span class="menu-icon">⏻</span>Keluar</a>
    </nav>
    <div class="sidebar-footer">✦ Ferdi4nncos rental</div>
</aside>

<div class="main-wrapper">
    <header class="dashboard-topbar"><h2>Laporan</h2></header>
    <main>
        <div class="aksi-atas">
            <a href="laporan.php?csv=1">Unduh CSV (Excel)</a>
            <button type="button" onclick="window.print()">Cetak laporan</button>
        </div>

        <div class="isi">
            <section class="panel">
                <h3>Pendapatan per bulan (pembayaran lunas)</h3>
                <?php if (!$bulanan): ?><p class="kosong">Belum ada pembayaran lunas.</p><?php endif; ?>
                <?php foreach ($bulanan as $b): ?>
                    <div class="baris">
                        <span><?= e(date('M Y', strtotime($b['bulan'] . '-01'))) ?></span>
                        <div class="batang hijau"><span style="width:<?= round($b['total'] / $maksBulan * 100) ?>%"></span></div>
                        <b><?= rupiah($b['total']) ?></b>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="panel">
                <h3>Kostum paling sering disewa</h3>
                <?php if (!$terlaris): ?><p class="kosong">Belum ada pesanan.</p><?php endif; ?>
                <?php foreach ($terlaris as $k): ?>
                    <div class="baris">
                        <span><?= e($k['name']) ?></span>
                        <div class="batang"><span style="width:<?= round($k['jumlah'] / $maksLaris * 100) ?>%"></span></div>
                        <b><?= (int)$k['jumlah'] ?> kali</b>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="panel">
                <h3>Komposisi status pesanan</h3>
                <?php foreach ($status as $s): ?>
                    <div class="baris">
                        <span><?= e($s['status']) ?></span>
                        <div class="batang"><span style="width:<?= round($s['n'] / $totalPesanan * 100) ?>%"></span></div>
                        <b><?= (int)$s['n'] ?> pesanan</b>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>
    </main>
</div>

</body>
</html>
