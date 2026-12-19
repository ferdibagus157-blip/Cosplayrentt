<?php
require 'kunci_admin.php';
require 'config.php';
require 'classes/autoload.php';

// Siapkan kolom pembayaran kalau belum ada
$kolomBaru = [
    'payment_status' => "VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar'",
    'payment_method' => "VARCHAR(150) NULL",
    'payment_proof'  => "VARCHAR(150) NULL",
    'stock_held'     => "TINYINT(1) NOT NULL DEFAULT 0",
    'id_type'        => "VARCHAR(20) NULL",
    'id_number'      => "VARCHAR(30) NULL",
    'address'        => "TEXT NULL",
];
foreach ($kolomBaru as $nama => $tipe) {
    if ($conn->query("SHOW COLUMNS FROM bookings LIKE '$nama'")->num_rows === 0) {
        $conn->query("ALTER TABLE bookings ADD $nama $tipe");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $allowed = ['Menunggu','Disetujui','Selesai','Ditolak'];
    $status = $_POST['status'];
    $bookingId = (int)$_POST['booking_id'];
    $galat = '';
    if (in_array($status, $allowed, true)) {
        $menahan = in_array($status, ['Menunggu', 'Disetujui'], true);
        $conn->begin_transaction();
        $cari = $conn->prepare("SELECT costume_id, quantity, stock_held FROM bookings WHERE id = ? FOR UPDATE");
        $cari->bind_param("i", $bookingId);
        $cari->execute();
        $b = $cari->get_result()->fetch_assoc();

        if ($b) {
            $held = (int)$b['stock_held'];
            if ($held === 1 && !$menahan) {
                // Selesai / Ditolak: stok dikembalikan
                $naik = $conn->prepare("UPDATE costumes SET stock = stock + ? WHERE id = ?");
                $naik->bind_param("ii", $b['quantity'], $b['costume_id']);
                $naik->execute();
                $held = 0;
            } elseif ($held === 0 && $menahan) {
                // Aktif lagi: stok dikurangi kalau masih cukup
                $turun = $conn->prepare("UPDATE costumes SET stock = stock - ? WHERE id = ? AND stock >= ?");
                $turun->bind_param("iii", $b['quantity'], $b['costume_id'], $b['quantity']);
                $turun->execute();
                if ($turun->affected_rows === 1) { $held = 1; } else { $galat = 'stok'; }
            }
            if ($galat === '') {
                $update = $conn->prepare("UPDATE bookings SET status = ?, stock_held = ? WHERE id = ?");
                $update->bind_param("sii", $status, $held, $bookingId);
                $update->execute();
            }
        }
        if ($galat === '') { $conn->commit(); } else { $conn->rollback(); }
    }
    header("Location: admin.php" . ($galat ? "?galat=stok" : "")); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['bayar'])) {
    $bayar = $_POST['bayar'] === 'Lunas' ? 'Lunas' : 'Belum Bayar';
    $bookingId = (int)$_POST['booking_id'];
    $update = $conn->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
    $update->bind_param("si", $bayar, $bookingId);
    $update->execute();
    header("Location: admin.php"); exit;
}

$booking = new Booking();
$filter = ['q' => trim($_GET['q'] ?? ''), 'status' => $_GET['status'] ?? ''];
$perHalaman = 10;
$totalData = $booking->hitungAdmin($filter);
$totalHalaman = max(1, (int)ceil($totalData / $perHalaman));
$halaman = min(max(1, (int)($_GET['hal'] ?? 1)), $totalHalaman);
$rows = $booking->cariAdmin($filter, $perHalaman, ($halaman - 1) * $perHalaman);
$urlDasar = 'admin.php?' . http_build_query(array_filter($filter, 'strlen'));
$totalKostum = (new Costume())->jumlah();

function e($t) { return htmlspecialchars((string)$t); }
function rupiah($a) { return 'Rp' . number_format((float)$a, 0, ',', '.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .ringkasan { display: flex; flex-wrap: wrap; gap: 16px; margin: 32px 32px 0; }
        .kartu { flex: 1; min-width: 180px; padding: 20px; border-radius: 16px; color: #fff; background: #6c63d9; }
        .kartu strong { display: block; margin-top: 8px; font-size: 26px; }
        .kartu.hijau { background: #2f9e75; }
        .kartu.oranye { background: #d9822b; }
        .kartu.biru { background: #3b82c4; }
        .tabel-wrap { margin: 24px 32px 32px; overflow-x: auto; background: #fff; border-radius: 12px; }
        .tabel-wrap table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tabel-wrap th, .tabel-wrap td { padding: 12px; text-align: left; border-bottom: 1px solid #e8e5f5; vertical-align: top; }
        .tabel-wrap th { background: #eeecfc; color: #2b2358; }
        .tabel-wrap select { padding: 6px; }
        .tabel-wrap button { padding: 6px 12px; border: 0; border-radius: 8px; background: #6c63d9; color: #fff; cursor: pointer; }
        .kecil { display: block; color: #7a74a0; font-size: 12px; }
        .badge { padding: 4px 10px; border-radius: 999px; white-space: nowrap; background: #fdf0e0; color: #9a560f; }
        .badge.lunas { background: #e1f5ec; color: #1f7353; }
        .saring { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin: 24px 32px 0; }
        .saring input[type=search] { flex: 1; min-width: 200px; padding: 10px 14px; border: 1px solid #d8d4ef; border-radius: 999px; }
        .saring select { padding: 10px; border-radius: 10px; }
        .saring button { padding: 10px 18px; border: 0; border-radius: 999px; background: #6c63d9; color: #fff; cursor: pointer; }
        .halaman { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; margin: 0 32px 32px; font-size: 14px; }
        .galat { margin: 24px 32px 0; padding: 12px 16px; border-radius: 12px; background: #fdecec; color: #a12626; }
    </style>
</head>
<body class="dashboard-layout">

<aside class="sidebar">
    <div class="sidebar-logo"><img src="assets/img/favicon.png" alt="" style="width:32px;height:32px;border-radius:8px"><span>Ferdi4nncos</span></div>
    <p class="sidebar-label">ADMIN</p>
    <nav class="sidebar-menu">
        <a href="admin.php" class="sidebar-link active"><span class="menu-icon">▦</span>Pesanan</a>
        <a href="laporan.php" class="sidebar-link"><span class="menu-icon">▤</span>Laporan</a>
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
    <header class="dashboard-topbar">
        <h2>Dashboard admin</h2>
    </header>

    <main>
        <?php if (($_GET['galat'] ?? '') === 'stok'): ?>
            <div class="galat">Stok kostum tidak cukup untuk mengaktifkan pesanan ini.</div>
        <?php endif; ?>

        <div class="ringkasan">
            <div class="kartu">Total pesanan<strong><?= $booking->jumlah() ?></strong></div>
            <div class="kartu oranye">Menunggu konfirmasi<strong><?= $booking->jumlahMenunggu() ?></strong></div>
            <div class="kartu hijau">Pendapatan (lunas)<strong><?= rupiah($booking->pendapatanLunas()) ?></strong></div>
            <div class="kartu biru">Jumlah kostum<strong><?= $totalKostum ?></strong></div>
        </div>

        <form method="GET" class="saring">
            <input type="search" name="q" placeholder="Cari nama, kostum, atau telepon..." value="<?= e($filter['q']) ?>">
            <select name="status">
                <option value="">Semua status</option>
                <?php foreach (['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'] as $st): ?>
                    <option <?= $filter['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari</button>
            <?php if ($filter['q'] !== '' || $filter['status'] !== ''): ?><a href="admin.php">Reset</a><?php endif; ?>
        </form>

        <div class="tabel-wrap">
            <table>
                <tr>
                    <th>Penyewa</th><th>Kostum</th><th>Tanggal sewa</th><th>Jumlah</th>
                    <th>Kontak</th><th>Status</th><th>Ubah status</th><th>Pembayaran</th>
                </tr>
                <?php if (!$rows): ?>
                    <tr><td colspan="8">Belum ada pemesanan.</td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $r): ?>
                    <?php $lunas = ($r['payment_status'] ?? '') === 'Lunas'; ?>
                    <tr>
                        <td><?= e($r['customer_name']) ?>
                            <?php if (!empty($r['id_number'])): ?><span class="kecil"><?= e($r['id_type']) ?>: <?= e($r['id_number']) ?></span><?php endif; ?>
                            <?php if (!empty($r['address'])): ?><span class="kecil"><?= e($r['address']) ?></span><?php endif; ?></td>
                        <td><?= e($r['costume_name']) ?><span class="kecil"><?= e($r['anime']) ?></span></td>
                        <td><?= e($r['rental_date']) ?> s/d <?= e($r['return_date']) ?></td>
                        <td><?= (int)$r['quantity'] ?></td>
                        <td><?= e($r['phone']) ?></td>
                        <td><span class="badge"><?= e($r['status']) ?></span></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="booking_id" value="<?= (int)$r['id'] ?>">
                                <select name="status">
                                    <?php foreach (['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'] as $st): ?>
                                        <option <?= $r['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <span class="badge <?= $lunas ? 'lunas' : '' ?>"><?= e($r['payment_status']) ?></span>
                            <?php if ($r['payment_method']): ?><span class="kecil"><?= e($r['payment_method']) ?></span><?php endif; ?>
                            <?php if ($r['payment_proof']): ?><a href="<?= e($r['payment_proof']) ?>" target="_blank">Lihat bukti</a><?php endif; ?>
                            <form method="POST" style="margin-top:6px">
                                <input type="hidden" name="booking_id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="bayar" value="<?= $lunas ? 'Belum Bayar' : 'Lunas' ?>">
                                <button type="submit"><?= $lunas ? 'Batalkan' : 'Tandai Lunas' ?></button>
                            </form>
                            <a href="nota.php?id=<?= (int)$r['id'] ?>" target="_blank">Nota</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="halaman">
            <span>Menampilkan <?= count($rows) ?> dari <?= $totalData ?> pesanan</span>
            <?php if ($halaman > 1): ?><a href="<?= e($urlDasar) ?>&hal=<?= $halaman - 1 ?>">‹ Sebelumnya</a><?php endif; ?>
            <b>Halaman <?= $halaman ?> / <?= $totalHalaman ?></b>
            <?php if ($halaman < $totalHalaman): ?><a href="<?= e($urlDasar) ?>&hal=<?= $halaman + 1 ?>">Berikutnya ›</a><?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>
