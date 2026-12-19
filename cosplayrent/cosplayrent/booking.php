<?php
require 'akun_helper.php';
require 'config.php';

// Wajib login untuk menyewa
if (empty($_SESSION['user_id'])) {
    header('Location: akun.php?aksi=masuk');
    exit;
}

// Siapkan kolom user_id kalau belum ada
if ($conn->query("SHOW COLUMNS FROM bookings LIKE 'user_id'")->num_rows === 0) {
    $conn->query("ALTER TABLE bookings ADD user_id INT NULL");
}
if ($conn->query("SHOW COLUMNS FROM bookings LIKE 'stock_held'")->num_rows === 0) {
    $conn->query("ALTER TABLE bookings ADD stock_held TINYINT(1) NOT NULL DEFAULT 0");
}

foreach (['id_type' => 'VARCHAR(20) NULL', 'id_number' => 'VARCHAR(30) NULL', 'address' => 'TEXT NULL'] as $kolom => $tipeKolom) {
    if ($conn->query("SHOW COLUMNS FROM bookings LIKE '$kolom'")->num_rows === 0) {
        $conn->query("ALTER TABLE bookings ADD $kolom $tipeKolom");
    }
}

$id = (int)($_GET['id'] ?? $_POST['costume_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM costumes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
if (!$item || (int)$item['stock'] <= 0) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $start = $_POST['rental_date'] ?? '';
    $end = $_POST['return_date'] ?? '';
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $notes = trim($_POST['notes'] ?? '');
    $userId = (int)$_SESSION['user_id'];

    $idType = $_POST['id_type'] ?? '';
    $idNumber = trim($_POST['id_number'] ?? '');
    $alamat = trim($_POST['address'] ?? '');
    if ($idType === 'KTP' || $idType === 'SIM') { $idNumber = preg_replace('/\D/', '', $idNumber); }

    if ($name === '' || $phone === '' || $start === '' || $end === '' || $end < $start || $qty > (int)$item['stock']) {
        $error = 'Lengkapi data dengan benar. Tanggal kembali tidak boleh sebelum tanggal sewa dan jumlah tidak boleh melebihi stok.';
    } elseif (!in_array($idType, ['KTP', 'SIM', 'Kartu Pelajar'], true)) {
        $error = 'Pilih jenis identitas.';
    } elseif ($idType === 'KTP' && strlen($idNumber) !== 16) {
        $error = 'Nomor KTP harus 16 angka.';
    } elseif ($idType === 'SIM' && (strlen($idNumber) < 12 || strlen($idNumber) > 14)) {
        $error = 'Nomor SIM harus 12 sampai 14 angka.';
    } elseif ($idType === 'Kartu Pelajar' && !preg_match('/^[A-Za-z0-9\-\/]{5,25}$/', $idNumber)) {
        $error = 'Nomor kartu pelajar tidak valid (5 sampai 25 huruf atau angka).';
    } elseif (mb_strlen($alamat) < 10 || mb_strlen($alamat) > 500) {
        $error = 'Alamat lengkap wajib diisi (minimal 10 karakter).';
    } else {
        // Kurangi stok dulu; gagal kalau stok tidak cukup
        $conn->begin_transaction();
        $kurangi = $conn->prepare("UPDATE costumes SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $kurangi->bind_param("iii", $qty, $id, $qty);
        $kurangi->execute();

        if ($kurangi->affected_rows !== 1) {
            $conn->rollback();
            $error = 'Stok tidak cukup. Kostum ini mungkin baru saja disewa orang lain.';
        } else {
            $insert = $conn->prepare("INSERT INTO bookings (customer_name, phone, costume_id, rental_date, return_date, quantity, notes, user_id, stock_held, id_type, id_number, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)");
            $insert->bind_param("ssissisisss", $name, $phone, $id, $start, $end, $qty, $notes, $userId, $idType, $idNumber, $alamat);
            if ($insert->execute()) {
                $conn->commit();
                header("Location: index.php?status=success");
                exit;
            }
            $conn->rollback();
            $error = 'Terjadi kesalahan saat menyimpan pesanan.';
        }
    }
}

// Isi awal formulir: dari pesanan sebelumnya milik akun ini (kalau ada)
$terakhir = [];
$q = $conn->prepare("SELECT phone, id_type, id_number, address FROM bookings WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$uid = (int)$_SESSION['user_id'];
$q->bind_param("i", $uid);
$q->execute();
$terakhir = $q->get_result()->fetch_assoc() ?: [];
function awal($kunci, $cadangan = '') {
    global $terakhir;
    return $_POST[$kunci] ?? ($terakhir[$kunci] ?? $cadangan);
}
$namaAwal = $_POST['customer_name'] ?? ($_SESSION['user_nama'] ?? '');
$jenisAwal = awal('id_type', 'KTP');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kostum | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/tema.js"></script>
</head>
<body>
<header class="navbar">
    <a class="brand" href="index.php">✦ Ferdi4nncos</a>
    <nav><a href="index.php#katalog">Kembali ke katalog</a></nav>
</header>
<main class="form-wrap">
    <div class="form-intro">
        <p class="eyebrow">BOOK YOUR COSTUME</p>
        <h1>Formulir<br><span>penyewaan</span></h1>
        <p>Isi data berikut untuk mengajukan pemesanan kostum.</p>
        <div class="selected-costume">
            <img src="<?= htmlspecialchars($item['image'] ?: 'assets/img/placeholder.svg') ?>" alt="">
            <div>
                <b><?= htmlspecialchars($item['name']) ?></b>
                <small><?= htmlspecialchars($item['anime']) ?></small>
                <strong>Rp<?= number_format((float)$item['price'], 0, ',', '.') ?>/3 hari</strong>
            </div>
        </div>
    </div>
    <form class="booking-form" method="POST">
        <h2>Data penyewa</h2>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <input type="hidden" name="costume_id" value="<?= (int)$item['id'] ?>">
        <label>Nama lengkap<input required name="customer_name" maxlength="120" placeholder="Masukkan nama kamu" value="<?= htmlspecialchars($namaAwal) ?>"></label>
        <label>Nomor WhatsApp<input required name="phone" maxlength="30" placeholder="Contoh: 08xxxxxxxxxx" value="<?= htmlspecialchars(awal('phone')) ?>"></label>
        <div class="two-fields">
            <label>Jenis identitas
                <select required name="id_type">
                    <?php foreach (['KTP', 'SIM', 'Kartu Pelajar'] as $j): ?>
                        <option <?= $jenisAwal === $j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Nomor identitas<input required name="id_number" maxlength="30" inputmode="numeric" placeholder="KTP: 16 angka" value="<?= htmlspecialchars(awal('id_number')) ?>"></label>
        </div>
        <label>Alamat lengkap<textarea required name="address" rows="3" maxlength="500" placeholder="Jalan, RT/RW, desa/kelurahan, kecamatan, kota"><?= htmlspecialchars(awal('address')) ?></textarea></label>
        <div class="two-fields">
            <label>Tanggal sewa<input required type="date" name="rental_date" min="<?= date('Y-m-d') ?>"></label>
            <label>Tanggal kembali<input required type="date" name="return_date" min="<?= date('Y-m-d') ?>"></label>
        </div>
        <label>Jumlah kostum<input required type="number" name="quantity" min="1" max="<?= (int)$item['stock'] ?>" value="1"></label>
        <label>Catatan (opsional)<textarea name="notes" rows="3" placeholder="Ukuran pilihan atau catatan lainnya"></textarea></label>
        <button class="button primary full" type="submit">Kirim pemesanan →</button>
        <p class="form-note">Data identitas dan alamat hanya dipakai admin untuk keperluan penyewaan kostum.</p>
        <p class="form-note">Pemesanan berstatus menunggu sampai dikonfirmasi oleh admin.</p>
    </form>
</main>
</body>
</html>
