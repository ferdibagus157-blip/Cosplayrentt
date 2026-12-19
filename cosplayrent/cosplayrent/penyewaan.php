<?php
require 'config.php';
require 'akses.php';
require 'classes/autoload.php';

$booking = new Booking();
$riwayat = ($_GET['tab'] ?? '') === 'riwayat';
$judul = $riwayat ? 'Riwayat Penyewaan' : 'Data Penyewaan';
$pesan = '';

// Pelanggan membatalkan pesanan miliknya
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batal']) && !$admin) {
    $pesan = $booking->batalkan((int)$_POST['batal'], $uid)
        ? 'Pesanan dibatalkan dan stok dikembalikan.'
        : 'Pesanan tidak bisa dibatalkan.';
}

$rows = $booking->daftarPenyewaan($riwayat, $admin ? null : $uid);

function e($teks) {
    return htmlspecialchars((string)$teks);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferdi4nncos | <?= $judul ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .tabel-wrap { margin: 32px; overflow-x: auto; background: #fff; border-radius: 12px; }
        .tabel-wrap table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tabel-wrap th, .tabel-wrap td { padding: 12px; text-align: left; border-bottom: 1px solid #e8e5f5; }
        .tabel-wrap button { padding: 6px 12px; border: 0; border-radius: 8px; background: #d64545; color: #fff; cursor: pointer; }
        .info-atas { margin: 24px 32px 0; }
    </style>
</head>
<body class="dashboard-layout">

<aside class="sidebar">
    <div class="sidebar-logo"><img src="assets/img/favicon.png" alt="" style="width:32px;height:32px;border-radius:8px"><span>Ferdi4nncos</span></div>
    <p class="sidebar-label">MENU UTAMA</p>
    <nav class="sidebar-menu">
        <a href="index.php" class="sidebar-link"><span class="menu-icon">▦</span>Dashboard</a>
        <a href="index.php#katalog" class="sidebar-link"><span class="menu-icon">♡</span>Katalog Kostum</a>
        <a href="penyewaan.php" class="sidebar-link <?= $riwayat ? '' : 'active' ?>"><span class="menu-icon">♧</span>Data Penyewaan</a>
        <a href="penyewaan.php?tab=riwayat" class="sidebar-link <?= $riwayat ? 'active' : '' ?>"><span class="menu-icon">◷</span>Riwayat Penyewaan</a>
        <a href="pembayaran.php" class="sidebar-link"><span class="menu-icon">▣</span>Pembayaran</a>
    </nav>
    <?php if ($admin): ?>
    <p class="sidebar-label sidebar-label-bottom">LAINNYA</p>
    <nav class="sidebar-menu">
        <a href="admin.php" class="sidebar-link"><span class="menu-icon">⚙</span>Admin</a>
    </nav>
    <?php endif; ?>
    <div class="sidebar-footer">✦ Ferdi4nncos rental</div>
</aside>

<div class="main-wrapper">
    <header class="dashboard-topbar">
        <h2><?= $judul ?></h2>
    </header>

    <main>
        <?php if ($pesan): ?><div class="alert success info-atas"><?= e($pesan) ?></div><?php endif; ?>
        <div class="tabel-wrap">
            <table>
                <tr>
                    <th>No</th><th>Nama</th><th>Telepon</th><th>Kostum</th>
                    <th>Tgl Sewa</th><th>Tgl Kembali</th><th>Jumlah</th><th>Status</th><th>Aksi</th>
                </tr>
                <?php if (!$rows): ?>
                    <tr><td colspan="9">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $no => $row): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td><?= e($row['customer_name']) ?></td>
                            <td><?= e($row['phone']) ?></td>
                            <td><?= e($row['kostum'] ?? '-') ?></td>
                            <td><?= e($row['rental_date']) ?></td>
                            <td><?= e($row['return_date']) ?></td>
                            <td><?= (int)$row['quantity'] ?></td>
                            <td><?= e($row['status'] ?? 'Menunggu') ?></td>
                            <td>
                                <a href="nota.php?id=<?= (int)$row['id'] ?>" target="_blank">Nota</a>
                                <?php if (!$admin && !$riwayat && ($row['status'] ?? 'Menunggu') === 'Menunggu'): ?>
                                    <form method="POST" style="display:inline" data-judul="Batalkan pesanan?" data-konfirmasi="Pesanan akan dibatalkan dan stok kostum dikembalikan." data-tombol="Ya, batalkan">
                                        <input type="hidden" name="batal" value="<?= (int)$row['id'] ?>">
                                        <button type="submit">Batalkan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </main>
</div>

</body>
</html>
