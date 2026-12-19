
<?php
require 'akun_helper.php';
require 'config.php';
require 'classes/autoload.php';

$daftarKostum = (new Costume())->semua();
$notice = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ferdi4nncos | Rental Kostum Anime</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" type="image/png" href="assets/img/favicon.png?v=3">
  <script src="assets/tema.js"></script>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/tampilan.css?v=4">
  <link rel="stylesheet" href="assets/css/hero.css?v=1">
</head>

<body class="dashboard-layout">

<!-- SIDEBAR -->
<aside class="sidebar">

  <div class="sidebar-logo">
   <img src="assets/img/favicon.png" alt="" style="width:34px;height:34px;border-radius:8px">
    <span>Ferdi4nncos</span>
  </div>

  <p class="sidebar-label">MENU UTAMA</p>

  <nav class="sidebar-menu">

    <a href="#dashboard" class="sidebar-link active">
      <span class="menu-icon">▦</span>
      <span>Dashboard</span>
    </a>

    <a href="#katalog" class="sidebar-link">
      <span class="menu-icon">♡</span>
      <span>Katalog Kostum</span>
    </a>

    <a href="penyewaan.php" class="sidebar-link">
      <span class="menu-icon">♧</span>
      <span>Data Penyewaan</span>
    </a>

    <a href="penyewaan.php?tab=riwayat" class="sidebar-link">
      <span class="menu-icon">◷</span>
      <span>Riwayat Penyewaan</span>
    </a>

    <a href="pembayaran.php" class="sidebar-link">
      <span class="menu-icon">▣</span>
      <span>Pembayaran</span>
    </a>

  </nav>
<?php if (adalahAdmin()): ?>
  <p class="sidebar-label sidebar-label-bottom">LAINNYA</p>

  <nav class="sidebar-menu">
    <a href="admin.php" class="sidebar-link">
      <span class="menu-icon">⚙</span>
      <span>Admin</span>
    </a>
  </nav>
<?php endif; ?>
  <div class="sidebar-footer">
    <span>✦</span> Ferdi4nncos rental
  </div>

</aside>

<!-- KONTEN WEBSITE -->
<div class="main-wrapper">

  <!-- TOPBAR -->
  <header class="dashboard-topbar">

    <div>
      <p class="topbar-subtitle"></p>
      <h2></h2>
    </div>

    <?php tampilAkun(); ?>
  </header>

  <main>

    <!-- DASHBOARD / HERO -->
    <section class="hero" id="dashboard">

    <div class="hero-art hero-art-kiri">
        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

        <div class="hero-card">
            <img src="assets/img/gits.png"
                 alt="Cosplayer memakai kostum sewa"
                 class="hero-image">
            <b>TIME TO COSPLAY!</b>
            <small>Find your character</small>
        </div>
    </div>

      <div class="hero-copy">

        <p class="eyebrow">YOUR FAVORITE CHARACTER, YOUR MOMENT</p>

        <h1>Sewa kostum<br>
          <span>anime terbaik!</span>
        </h1>

        <p class="hero-desc">
          Kostum character anime siap kamu pakai
          untuk event cosplay, festival, atau sesi foto.
        </p>

        <a class="button primary" href="#katalog">
          Lihat Katalog →
        </a>

      </div>

      <div class="hero-art hero-art-kanan">

        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

        <div class="hero-card">

          <img src="assets/img/gita.png"
               alt="Cosplayer memakai costume sewa"
               class="hero-image">

          <b>TIME TO COSPLAY!</b>
          <small>Find your character</small>

        </div>

      </div>

    </section>

    <!-- NOTIFIKASI -->
    <?php if ($notice === 'success'): ?>

      <div class="alert success">
        Pemesanan berhasil dikirim!
      </div>

    <?php elseif ($notice === 'error'): ?>

      <div class="alert error">
        Pemesanan belum berhasil.
      </div>

    <?php endif; ?>

    <!-- KATALOG -->
    <section class="section" id="katalog">

      <div class="section-heading">

        <div>
          <p class="eyebrow">PILIH KARAKTERMU</p>
          <h2>Katalog kostum</h2>
        </div>

        <p class="muted">
          Kostum pilihan untuk momen cosplay-mu.
        </p>

      </div>

<div class="catalog">
<?php foreach ($daftarKostum as $item): ?>
    <article class="costume-card">
        <div class="costume-image">
            <img src="<?= htmlspecialchars($item['image'] ?: 'assets/img/placeholder.svg') ?>?v=<?= @filemtime($item['image']) ?>"
                 alt="<?= htmlspecialchars($item['name']) ?>">
        </div>
        <div class="costume-info">
            <span class="anime-label"><?= htmlspecialchars($item['anime']) ?></span>
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p class="details">
                Ukuran: <?= htmlspecialchars($item['size']) ?> · Stok: <?= (int)$item['stock'] ?>
            </p>
            <div class="card-bottom">
                <strong>
                    Rp<?= number_format((float)$item['price'], 0, ',', '.') ?>
                    <small>/3 hari</small>
                </strong>
                <?php if ((int)$item['stock'] <= 0): ?>
                    <span class="button small" style="background:#c9c5dd;pointer-events:none">Stok habis</span>
                <?php elseif (empty($_SESSION['user_id'])): ?>
                    <a class="button small" href="akun.php?aksi=daftar">Daftar untuk sewa</a>
                <?php else: ?>
                    <a class="button small" href="booking.php?id=<?= (int)$item['id'] ?>">Sewa</a>
                <?php endif; ?>
            </div>
        </div>
    </article>
<?php endforeach; ?>
</div>

    </section>

    <!-- CARA SEWA -->
    <section class="how-section" id="cara-sewa">

      <p class="eyebrow">SIMPLE & EASY</p>
      <h2>Cara menyewa kostum</h2>

      <div class="steps">

        <div class="step">
          <span>01</span>
          <h3>Pilih kostum</h3>
          <p>Jelajahi katalog dan pilih kostum yang kamu suka.</p>
        </div>

        <div class="step">
          <span>02</span>
          <h3>Isi pemesanan</h3>
          <p>Masukkan identitas dan tanggal penyewaan.</p>
        </div>

        <div class="step">
          <span>03</span>
          <h3>Tunggu konfirmasi</h3>
          <p>Admin akan memeriksa pesanan dan menghubungimu.</p>
        </div>

      </div>

    </section>

  </main>

  <!-- FOOTER -->
  <footer class="dashboard-footer">

    <a class="brand" href="index.php">
      ✦ Ferdi4nncos
    </a>

    <p>Temukan kostum, ciptakan momen.</p>

    <small>
      © <?= date('Y') ?> Ferdi4nncos. Project pembelajaran.
    </small>

  </footer>

</div>
<script src="assets/cari.js"></script>
<script src="assets/beranda.js?v=2"></script>
</body>
</html>
