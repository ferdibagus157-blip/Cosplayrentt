<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "cosplayrent";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database sudah diimpor.");
}
$conn->set_charset("utf8mb4");
?>
