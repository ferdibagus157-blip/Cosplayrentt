<?php
require 'akun_helper.php';
require 'config.php';
require 'classes/autoload.php';

// Hanya akun dengan role admin
if (!adalahAdmin()) {
    header('Location: ' . (empty($_SESSION['user_id']) ? 'akun.php?aksi=masuk' : 'index.php'));
    exit;
}

$kostum = new Costume();
$booking = new Booking();
$pesan = '';
$edit = null;

function e($t) { return htmlspecialchars((string)$t); }

// Simpan gambar JPG/PNG maksimal 2 MB, kembalikan alamat file atau null
function simpanGambar(array $f): ?string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) { return null; }
    $info = getimagesize($f['tmp_name']);
    $tipe = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    if (!$info || !isset($tipe[$info['mime']])) { return null; }
    $tujuan = 'assets/img/' . bin2hex(random_bytes(6)) . '.' . $tipe[$info['mime']];
    return move_uploaded_file($f['tmp_name'], $tujuan) ? $tujuan : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {
        $pesan = $kostum->hapus($id)
            ? 'Kostum dihapus.'
            : 'Kostum sudah pernah dipesan, jadi tidak bisa dihapus. Ubah stoknya jadi 0.';
    } elseif ($aksi === 'simpan') {
        $lama = $id ? $kostum->cari($id) : null;
        $gambar = simpanGambar($_FILES['gambar'] ?? []) ?? ($lama['image'] ?? 'assets/img/placeholder.svg');
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'anime'       => trim($_POST['anime'] ?? ''),
            'size'        => trim($_POST['size'] ?? ''),
            'price'       => max(0, (float)($_POST['price'] ?? 0)),
            'stock'       => max(0, (int)($_POST['stock'] ?? 0)),
            'image'       => $gambar,
            'description' => trim($_POST['description'] ?? ''),
        ];
        if ($data['name'] === '' || $data['anime'] === '') {
            $pesan = 'Nama kostum dan anime wajib diisi.';
        } else {
            $ok = $id ? $kostum->ubah($id, $data) : $kostum->tambah($data);
            $pesan = $ok ? 'Data kostum tersimpan.' : 'Gagal menyimpan data.';
        }
    }
}

if (isset($_GET['ubah'])) { $edit = $kostum->cari((int)$_GET['ubah']); }
$daftar = $kostum->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kostum | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
    <style>
        .kk { max-width: 1000px; margin: 0 auto; padding: 24px; }
        .kk-form, .kk-tabel { margin-top: 20px; padding: 20px; background: #fff; border-radius: 16px; }
        .kk-form label { display: block; margin-bottom: 12px; }
        .kk-form input, .kk-form textarea { display: block; width: 100%; box-sizing: border-box; margin-top: 6px; padding: 10px; }
        .kk-baris { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .kk-tabel { overflow-x: auto; }
        .kk-tabel table { width: 100%; border-collapse: collapse; }
        .kk-tabel th, .kk-tabel td { padding: 10px; text-align: left; border-bottom: 1px solid #e8e5f5; vertical-align: middle; }
        .kk-tabel img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
        .kk button, .kk .tombol { padding: 8px 14px; border: 0; border-radius: 8px; background: #6c63d9; color: #fff; cursor: pointer; text-decoration: none; display: inline-block; }
        .kk .merah { background: #d64545; }
    </style>
</head>
<body>
<header class="navbar"><a class="brand" href="index.php">✦ Ferdi4nncos</a><nav><a href="admin.php">Kembali ke admin</a></nav></header>
<main class="kk">
    <h1>Kelola kostum</h1>
    <p>Total <?= $kostum->jumlah() ?> kostum · <?= $booking->jumlahMenunggu() ?> pesanan menunggu.</p>
    <?php if ($pesan): ?><div class="alert success"><?= e($pesan) ?></div><?php endif; ?>

    <form class="kk-form" method="POST" enctype="multipart/form-data">
        <h2><?= $edit ? 'Ubah kostum' : 'Tambah kostum' ?></h2>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <label>Nama kostum<input name="name" required maxlength="120" value="<?= e($edit['name'] ?? '') ?>"></label>
        <label>Anime<input name="anime" required maxlength="120" value="<?= e($edit['anime'] ?? '') ?>"></label>
        <div class="kk-baris">
            <label>Ukuran (contoh: S, M, L)<input name="size" value="<?= e($edit['size'] ?? '') ?>"></label>
            <label>Harga per 3 hari<input type="number" name="price" min="0" step="1000" value="<?= e($edit['price'] ?? '') ?>"></label>
            <label>Stok<input type="number" name="stock" min="0" value="<?= e($edit['stock'] ?? 1) ?>"></label>
        </div>
        <label>Gambar (JPG/PNG, maks. 2 MB)<input type="file" name="gambar" accept="image/jpeg,image/png"></label>
        <label>Deskripsi<textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea></label>
        <button type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah kostum' ?></button>
        <?php if ($edit): ?><a class="tombol" href="kostum_admin.php">Batal</a><?php endif; ?>
    </form>

    <div class="kk-tabel">
        <table>
            <tr><th>Gambar</th><th>Nama</th><th>Anime</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
            <?php foreach ($daftar as $k): ?>
                <tr>
                    <td><img src="<?= e($k['image']) ?>" alt=""></td>
                    <td><?= e($k['name']) ?></td>
                    <td><?= e($k['anime']) ?></td>
                    <td>Rp<?= number_format((float)$k['price'], 0, ',', '.') ?></td>
                    <td><?= (int)$k['stock'] ?></td>
                    <td>
                        <a class="tombol" href="kostum_admin.php?ubah=<?= (int)$k['id'] ?>">Ubah</a>
                        <form method="POST" style="display:inline" data-judul="Hapus kostum?" data-konfirmasi="Kostum yang dihapus tidak bisa dikembalikan." data-tombol="Ya, hapus">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                            <button class="merah" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
</body>
</html>
