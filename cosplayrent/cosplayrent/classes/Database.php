<?php
// Pembungkus koneksi database (memakai $conn dari config.php)
class Database
{
    public static function koneksi(): mysqli
    {
        return $GLOBALS['conn'];
    }
}
