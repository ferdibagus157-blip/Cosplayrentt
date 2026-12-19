<?php
require 'config.php';
require 'akses.php';
require 'classes/autoload.php';

// Tambah kolom payment_status sekali saja kalau belum ada
if ($conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_status'")->num_rows === 0) {
    $conn->query("ALTER TABLE bookings ADD payment_status VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar'");
}

foreach (['payment_method', 'payment_proof'] as $kolom) {
    if ($conn->query("SHOW COLUMNS FROM bookings LIKE '$kolom'")->num_rows === 0) {
        $conn->query("ALTER TABLE bookings ADD $kolom VARCHAR(150) NULL");
    }
}

// ===== Tujuan pembayaran (ganti dengan data asli) =====
$TUJUAN = [
    'bank'         => 'DANA',
    'rekening'     => '088227811181',
    'atas_nama'    => 'Ferdiansyah bagus saputra',
    'qris'         => 'assets/img/qris.png',
    'alamat_tunai' => 'Purbalingga, Jawa Tengah',
];

$pesan = '';

// Pelanggan mengirim pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metode'])) {
    $id = (int)($_POST['booking_id'] ?? 0);
    $metode = $_POST['metode'];
    $bukti = null;

    $file = $_FILES['bukti'] ?? null;
    if ($file && $file['error'] === UPLOAD_ERR_OK && $file['size'] <= 2 * 1024 * 1024) {
        $info = getimagesize($file['tmp_name']);
        $tipe = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if ($info && isset($tipe[$info['mime']])) {
            if (!is_dir('assets/bukti')) { mkdir('assets/bukti', 0755, true); }
            $tujuan = 'assets/bukti/' . bin2hex(random_bytes(8)) . '.' . $tipe[$info['mime']];
            if (move_uploaded_file($file['tmp_name'], $tujuan)) { $bukti = $tujuan; }
        }
    }

    if (!in_array($metode, ['Transfer Bank', 'QRIS', 'Tunai'], true) || ($metode !== 'Tunai' && !$bukti)) {
        $pesan = 'Pilih metode dan unggah bukti JPG/PNG (maksimal 2 MB).';
        $_GET['bayar'] = $id;
    } else {
        $syarat = $admin ? '' : " AND user_id = $uid";
        $stmt = $conn->prepare("UPDATE bookings SET payment_method = ?, payment_proof = ?, payment_status = 'Menunggu Konfirmasi' WHERE id = ? AND payment_status <> 'Lunas'" . $syarat);
        $stmt->bind_param("ssi", $metode, $bukti, $id);
        $stmt->execute();
        header("Location: pembayaran.php");
        exit;
    }
}

// Daftar tagihan diambil lewat class Booking (harga per paket 3 hari)
$rows = (new Booking())->daftarTagihan($admin ? null : $uid);
$sudah = 0;
$belum = 0;
foreach ($rows as $r) {
    if ($r['payment_status'] === 'Lunas') { $sudah += $r['total']; }
    else { $belum += $r['total']; }
}

function rupiah($angka) {
    return 'Rp' . number_format((float)$angka, 0, ',', '.');
}

function e($teks) {
    return htmlspecialchars((string)$teks);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferdi4nncos | Pembayaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .ringkasan { display: flex; flex-wrap: wrap; gap: 16px; margin: 32px 32px 0; }
        .kartu { flex: 1; min-width: 180px; padding: 20px; border-radius: 16px; color: #fff; background: #6c63d9; }
        .kartu strong { display: block; margin-top: 8px; font-size: 26px; }
        .kartu.hijau { background: #2f9e75; }
        .kartu.oranye { background: #d9822b; }
        .badge { padding: 5px 10px; border-radius: 999px; white-space: nowrap; background: #fdf0e0; color: #9a560f; }
        .badge.lunas { background: #e1f5ec; color: #1f7353; }
        .form-bayar { margin: 24px 32px 0; max-width: 420px; padding: 20px; background: #fff; border-radius: 16px; }
        .form-bayar label { display: block; margin-bottom: 12px; }
        .form-bayar select, .form-bayar input[type=file] { display: block; width: 100%; margin-top: 6px; }
        .tujuan { margin: 4px 0 14px; padding: 14px; border-radius: 12px; background: #eeecfc; color: #2b2358; font-size: 14px; line-height: 1.6; }
        .tujuan .rek { display: block; font-size: 22px; font-weight: 700; letter-spacing: 1px; }
        .tujuan img { display: block; max-width: 220px; width: 100%; margin: 8px auto 0; border-radius: 10px; background: #fff; }
        .tujuan button { margin-top: 6px; padding: 6px 12px; }
        .form-bayar button { padding: 10px 16px; border: 0; border-radius: 8px; background: #6c63d9; color: #fff; }
        .tabel-wrap th { background: #eeecfc; color: #2b2358; }
        .tabel-wrap { margin: 32px; overflow-x: auto; background: #fff; border-radius: 12px; }
        .tabel-wrap table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tabel-wrap th, .tabel-wrap td { padding: 12px; text-align: left; border-bottom: 1px solid #e8e5f5; }
        .tabel-wrap button { padding: 8px 12px; border: 0; border-radius: 8px; background: #6c63d9; color: #fff; cursor: pointer; }
    </style>
</head>
<body class="dashboard-layout">

<aside class="sidebar">
    <div class="sidebar-logo"><img src="assets/img/favicon.png" alt="" style="width:32px;height:32px;border-radius:8px"><span>Ferdi4nncos</span></div>
    <p class="sidebar-label">MENU UTAMA</p>
    <nav class="sidebar-menu">
        <a href="index.php" class="sidebar-link"><span class="menu-icon">▦</span>Dashboard</a>
        <a href="index.php#katalog" class="sidebar-link"><span class="menu-icon">♡</span>Katalog Kostum</a>
        <a href="penyewaan.php" class="sidebar-link"><span class="menu-icon">♧</span>Data Penyewaan</a>
        <a href="penyewaan.php?tab=riwayat" class="sidebar-link"><span class="menu-icon">◷</span>Riwayat Penyewaan</a>
        <a href="pembayaran.php" class="sidebar-link active"><span class="menu-icon">▣</span>Pembayaran</a>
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
        <h2>Pembayaran</h2>
    </header>

    <main>
        <div class="ringkasan">
            <div class="kartu">Jumlah tagihan<strong><?= count($rows) ?></strong></div>
            <div class="kartu hijau">Sudah dibayar<strong><?= rupiah($sudah) ?></strong></div>
            <div class="kartu oranye">Belum dibayar<strong><?= rupiah($belum) ?></strong></div>
        </div>

        <?php
        $dipilih = null;
        foreach ($rows as $r) {
            if ((int)$r['id'] === (int)($_GET['bayar'] ?? 0) && $r['payment_status'] !== 'Lunas') { $dipilih = $r; }
        }
        ?>
        <?php if ($dipilih): ?>
            <form class="form-bayar" method="POST" enctype="multipart/form-data">
                <h3>Bayar: <?= e($dipilih['kostum']) ?> (<?= e($dipilih['customer_name']) ?>)</h3>
                <p>Total: <b><?= rupiah($dipilih['total']) ?></b></p>
                <?php if ($pesan): ?><p class="badge"><?= e($pesan) ?></p><?php endif; ?>
                <input type="hidden" name="booking_id" value="<?= (int)$dipilih['id'] ?>">
                <label>Metode pembayaran
                    <select name="metode">
                        <option>Transfer Bank</option>
                        <option>QRIS</option>
                        <option>Tunai</option>
                    </select>
                </label>
                <div class="tujuan" data-metode="Transfer Bank">
                    <b>Transfer ke:</b><br>
                    <?= e($TUJUAN['bank']) ?> a.n. <?= e($TUJUAN['atas_nama']) ?>
                    <span class="rek" id="no-rek"><?= e($TUJUAN['rekening']) ?></span>
                    <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('no-rek').textContent); this.textContent='Tersalin ✓'">Salin nomor</button>
                    <br>Nominal: <b><?= rupiah($dipilih['total']) ?></b>
                </div>
                <div class="tujuan" data-metode="QRIS" style="display:none">
                    <b>Scan QRIS untuk membayar</b> <?= rupiah($dipilih['total']) ?>
                    <?php if (is_file($TUJUAN['qris'])): ?>
                        <img src="<?= e($TUJUAN['qris']) ?>?v=<?= @filemtime($TUJUAN['qris']) ?>" alt="QRIS">
                    <?php else: ?>
                        <br><i>Kode QRIS belum dipasang oleh admin.</i>
                    <?php endif; ?>
                </div>
                <div class="tujuan" data-metode="Tunai" style="display:none">
                    <b>Bayar tunai</b> sebesar <?= rupiah($dipilih['total']) ?> langsung di lokasi kami:<br>
                    <?= e($TUJUAN['alamat_tunai']) ?>
                </div>
                <label>Bukti bayar (tidak wajib untuk Tunai)
                    <input type="file" name="bukti" accept="image/jpeg,image/png">
                </label>
                <button type="submit">Kirim pembayaran</button>
                <script>
                    (function () {
                        var pilih = document.querySelector('.form-bayar select[name=metode]');
                        function tukar() {
                            document.querySelectorAll('.form-bayar .tujuan').forEach(function (k) {
                                k.style.display = k.getAttribute('data-metode') === pilih.value ? '' : 'none';
                            });
                        }
                        pilih.addEventListener('change', tukar);
                        tukar();
                    })();
                </script>
            </form>
        <?php endif; ?>

        <div class="tabel-wrap">
            <table>
                <tr>
                    <th>Nama</th><th>Kostum</th><th>Jumlah</th><th>Lama</th>
                    <th>Total</th><th>Status</th><th>Aksi</th>
                </tr>
                <?php if (!$rows): ?>
                    <tr><td colspan="7">Belum ada tagihan.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <?php $lunas = $row['payment_status'] === 'Lunas'; ?>
                        <tr>
                            <td><?= e($row['customer_name']) ?></td>
                            <td><?= e($row['kostum']) ?></td>
                            <td><?= (int)$row['quantity'] ?></td>
                            <td><?= (int)$row['hari'] ?> hari (<?= (int)ceil($row['hari'] / 3) ?> paket)</td>
                            <td><?= rupiah($row['total']) ?></td>
                            <td><span class="badge <?= $lunas ? 'lunas' : '' ?>"><?= e($row['payment_status']) ?></span>
                                <?php if ($row['payment_method']): ?><br><small><?= e($row['payment_method']) ?></small><?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$lunas): ?><p><a href="pembayaran.php?bayar=<?= (int)$row['id'] ?>">Bayar</a></p><?php endif; ?>
                                <p><a href="nota.php?id=<?= (int)$row['id'] ?>" target="_blank">Nota</a></p>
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
