<?php
// Data kostum untuk jendela detail di halaman utama
require 'akun_helper.php';
require 'config.php';
require 'classes/autoload.php';

$daftar = [];
foreach ((new Costume())->semua() as $k) {
    $daftar[] = [
        'id'          => (int)$k['id'],
        'name'        => $k['name'],
        'anime'       => $k['anime'],
        'size'        => $k['size'],
        'price'       => (float)$k['price'],
        'stock'       => (int)$k['stock'],
        'image'       => $k['image'],
        'description' => $k['description'],
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['login' => !empty($_SESSION['user_id']), 'kostum' => $daftar], JSON_UNESCAPED_UNICODE);
