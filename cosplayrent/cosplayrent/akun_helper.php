<?php
// Memulai sesi dan menampilkan tombol akun di pojok kanan atas
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

// Admin = akun dengan role 'admin' (diatur di tabel users)
function adalahAdmin(): bool {
    return !empty($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin';
}

function tampilAkun() {
    if (!empty($_SESSION['user_id'])) {
        $nama = htmlspecialchars($_SESSION['user_nama'] ?? 'Pelanggan');
        echo '<div style="display:flex;gap:8px;align-items:center">';
        echo '<a href="profil.php" class="profile-button" title="Ubah profil">👤 ' . $nama . '</a>';
        if (adalahAdmin()) {
            echo '<a href="admin.php" class="profile-button">Panel admin</a>';
        }
        echo '<a href="akun.php?aksi=keluar" class="profile-button">Keluar</a>';
        echo '</div>';
    } else {
        echo '<div style="display:flex;gap:8px;align-items:center">';
        echo '<a href="akun.php?aksi=masuk" class="profile-button">Masuk</a>';
        echo '<a href="akun.php?aksi=daftar" class="profile-button">Daftar</a>';
        echo '</div>';
    }
}
