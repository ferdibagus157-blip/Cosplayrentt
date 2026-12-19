<?php
// Memuat class otomatis dari folder classes/
spl_autoload_register(function ($nama) {
    $berkas = __DIR__ . '/' . $nama . '.php';
    if (is_file($berkas)) { require_once $berkas; }
});
