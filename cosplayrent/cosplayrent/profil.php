<?php
require 'akun_helper.php';
require 'config.php';
require 'classes/autoload.php';

if (empty($_SESSION['user_id'])) {
    header('Location: akun.php?aksi=masuk');
    exit;
}

$user = new User();
$id = (int)$_SESSION['user_id'];
$data = $user->cari($id);
if (!$data) { header('Location: akun.php?aksi=keluar'); exit; }

$pesan = '';
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['aksi'] ?? '') === 'nama') {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '') {
            $galat = 'Nama tidak boleh kosong.';
        } else {
            $user->ubahNama($id, $nama);
            $_SESSION['user_nama'] = $nama;
            $data['nama'] = $nama;
            $pesan = 'Nama berhasil diubah.';
        }
    } elseif (($_POST['aksi'] ?? '') === 'sandi') {
        $lama = (string)($_POST['lama'] ?? '');
        $baru = (string)($_POST['baru'] ?? '');
        if (!$user->passwordCocok($id, $lama)) {
            $galat = 'Password lama salah.';
        } elseif (strlen($baru) < 6) {
            $galat = 'Password baru minimal 6 karakter.';
        } elseif ($baru !== ($_POST['ulang'] ?? '')) {
            $galat = 'Ulangi password baru tidak sama.';
        } else {
            $user->ubahPassword($id, $baru);
            $pesan = 'Password berhasil diubah.';
        }
    }
}

function e($t) { return htmlspecialchars((string)$t); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <style>
        .pf { max-width: 520px; margin: 0 auto; padding: 24px; }
        .pf form { margin-top: 20px; padding: 22px; background: #fff; border-radius: 16px; }
        .pf label { display: block; margin-bottom: 12px; }
        .pf input { display: block; width: 100%; box-sizing: border-box; margin-top: 6px; padding: 10px; }
        .pf button { padding: 10px 20px; border: 0; border-radius: 999px; background: #6c63d9; color: #fff; cursor: pointer; }
        .pf .ok { padding: 10px 14px; border-radius: 10px; background: #e1f5ec; color: #1f7353; }
        .pf .no { padding: 10px 14px; border-radius: 10px; background: #fdecec; color: #a12626; }
    </style>
</head>
<body>
<header class="navbar"><a class="brand" href="index.php">✦ Ferdi4nncos</a><nav><a href="index.php">Beranda</a><a href="penyewaan.php">Pesanan saya</a><a href="akun.php?aksi=keluar">Keluar</a></nav></header>
<main class="pf">
    <h1>Profil saya</h1>
    <p>Email: <b><?= e($data['email']) ?></b></p>
    <?php if ($pesan): ?><p class="ok"><?= e($pesan) ?></p><?php endif; ?>
    <?php if ($galat): ?><p class="no"><?= e($galat) ?></p><?php endif; ?>

    <form method="POST">
        <h2>Ubah nama</h2>
        <input type="hidden" name="aksi" value="nama">
        <label>Nama lengkap<input name="nama" maxlength="120" required value="<?= e($data['nama']) ?>"></label>
        <button type="submit">Simpan nama</button>
    </form>

    <form method="POST">
        <h2>Ganti password</h2>
        <input type="hidden" name="aksi" value="sandi">
        <label>Password lama<input type="password" name="lama" required></label>
        <label>Password baru (min. 6 karakter)<input type="password" name="baru" required></label>
        <label>Ulangi password baru<input type="password" name="ulang" required></label>
        <button type="submit">Ganti password</button>
    </form>
</main>
</body>
</html>
