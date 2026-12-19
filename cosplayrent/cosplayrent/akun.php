<?php
require 'akun_helper.php';
require 'config.php';

// Siapkan tabel akun. Struktur ini juga kompatibel dengan db.sql versi awal
// yang menggunakan kolom username dan role admin/customer.
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL DEFAULT '',
    username VARCHAR(150) NOT NULL UNIQUE,
    email VARCHAR(150) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Tambahkan kolom yang mungkin belum ada pada database versi lama.
$kolom = [];
$hasilKolom = $conn->query("SHOW COLUMNS FROM users");
while ($barisKolom = $hasilKolom->fetch_assoc()) {
    $kolom[] = $barisKolom['Field'];
}
if (!in_array('nama', $kolom, true)) {
    $conn->query("ALTER TABLE users ADD nama VARCHAR(120) NOT NULL DEFAULT ''");
}
if (!in_array('username', $kolom, true)) {
    $conn->query("ALTER TABLE users ADD username VARCHAR(150) NULL");
}
if (!in_array('email', $kolom, true)) {
    $conn->query("ALTER TABLE users ADD email VARCHAR(150) NULL");
}
if (!in_array('role', $kolom, true)) {
    $conn->query("ALTER TABLE users ADD role ENUM('admin','customer') NOT NULL DEFAULT 'customer'");
} else {
    // Samakan nilai role dari versi sebelumnya sebelum mengubah tipe kolom.
    $conn->query("UPDATE users SET role = 'customer' WHERE role = 'pelanggan'");
    $conn->query("ALTER TABLE users MODIFY role ENUM('admin','customer') NOT NULL DEFAULT 'customer'");
}

// Isi nama kosong dari username pada akun yang sudah ada.
$conn->query("UPDATE users SET nama = username WHERE (nama = '' OR nama IS NULL) AND username IS NOT NULL");

$aksi = $_GET['aksi'] ?? 'masuk';

if ($aksi === 'keluar') {
    unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_role']);
    header('Location: index.php');
    exit;
}

$aksi = $aksi === 'daftar' ? 'daftar' : 'masuk';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($aksi === 'daftar') {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Isi nama dan email dengan benar.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } elseif ($password !== ($_POST['ulang'] ?? '')) {
            $error = 'Ulangi password tidak sama.';
        } else {
            $cek = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
            $cek->bind_param("ss", $email, $email);
            $cek->execute();
            if ($cek->get_result()->num_rows > 0) {
                $error = 'Email sudah terdaftar. Silakan masuk.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (nama, username, email, password_hash, role) VALUES (?, ?, ?, ?, 'customer')");
                $ins->bind_param("ssss", $nama, $email, $email, $hash);
                $ins->execute();
                session_regenerate_id(true);
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_nama'] = $nama;
                $_SESSION['user_role'] = 'pelanggan';
                header('Location: index.php');
                exit;
            }
        }
    } else {
        $stmt = $conn->prepare("SELECT id, nama, username, email, password_hash, role FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = ($user['role'] === 'admin') ? 'admin' : 'pelanggan';
            header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
            exit;
        }
        $error = 'Email atau password salah.';
    }
}

function e($t) { return htmlspecialchars((string)$t); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $aksi === 'daftar' ? 'Daftar' : 'Masuk' ?> | Ferdi4nncos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: linear-gradient(135deg, #1d1742, #3b2f85); min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif; }
        .kartu-akun { width: 100%; max-width: 380px; box-sizing: border-box; padding: 32px; background: #fff; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,.3); }
        .kartu-akun h1 { margin: 0 0 4px; color: #2b2358; font-size: 26px; }
        .kartu-akun p.sub { margin: 0 0 20px; color: #7a74a0; }
        .kartu-akun label { display: block; margin-bottom: 14px; font-size: 14px; color: #2b2358; }
        .kartu-akun input { display: block; width: 100%; box-sizing: border-box; margin-top: 6px; padding: 12px; border: 1px solid #d8d4ef; border-radius: 10px; font-size: 15px; }
        .kartu-akun button { width: 100%; padding: 13px; border: 0; border-radius: 999px; background: #6c63d9; color: #fff; font-size: 15px; cursor: pointer; }
        .kartu-akun .galat { padding: 10px 12px; margin-bottom: 14px; border-radius: 10px; background: #fdecec; color: #a12626; font-size: 14px; }
        .kartu-akun .ganti { margin-top: 16px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <form class="kartu-akun" method="POST">
        <h1><?= $aksi === 'daftar' ? 'Buat akun' : 'Selamat datang' ?></h1>
        <p class="sub"><?= $aksi === 'daftar' ? 'Daftar untuk menyewa kostum.' : 'Masuk ke akun Ferdi4nncos kamu.' ?></p>

        <?php if ($error): ?><div class="galat"><?= e($error) ?></div><?php endif; ?>

        <?php if ($aksi === 'daftar'): ?>
            <label>Nama lengkap<input name="nama" maxlength="120" value="<?= e($_POST['nama'] ?? '') ?>" required></label>
        <?php endif; ?>
        <label>Email / Username<input type="text" name="email" maxlength="150" value="<?= e($_POST['email'] ?? '') ?>" required></label>
        <label>Password<input type="password" name="password" required></label>
        <?php if ($aksi === 'daftar'): ?>
            <label>Ulangi password<input type="password" name="ulang" required></label>
        <?php endif; ?>

        <button type="submit"><?= $aksi === 'daftar' ? 'Daftar' : 'Masuk' ?></button>

        <p class="ganti">
            <?php if ($aksi === 'daftar'): ?>
                Sudah punya akun? <a href="akun.php?aksi=masuk">Masuk</a>
            <?php else: ?>
                Belum punya akun? <a href="akun.php?aksi=daftar">Daftar</a>
            <?php endif; ?>
            · <a href="index.php">Kembali</a>
        </p>
    </form>
</body>
</html>
