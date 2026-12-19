<?php
// Class induk: perilaku umum semua tabel (pewarisan)
abstract class Model
{
    protected mysqli $db;
    protected string $tabel;

    public function __construct()
    {
        $this->db = Database::koneksi();
    }

    public function semua(): array
    {
        $hasil = $this->db->query("SELECT * FROM {$this->tabel} ORDER BY id DESC");
        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabel} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function jumlah(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) AS n FROM {$this->tabel}")->fetch_assoc()['n'];
    }
}
