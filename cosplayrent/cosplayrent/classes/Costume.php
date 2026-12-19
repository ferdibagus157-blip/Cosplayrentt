<?php
// Data kostum: tambah, ubah, hapus
class Costume extends Model
{
    protected string $tabel = 'costumes';

    public function tambah(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO costumes (name, anime, size, price, stock, image, description) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssdiss", $d['name'], $d['anime'], $d['size'], $d['price'], $d['stock'], $d['image'], $d['description']);
        return $stmt->execute();
    }

    public function ubah(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE costumes SET name = ?, anime = ?, size = ?, price = ?, stock = ?, image = ?, description = ? WHERE id = ?"
        );
        $stmt->bind_param("sssdissi", $d['name'], $d['anime'], $d['size'], $d['price'], $d['stock'], $d['image'], $d['description'], $id);
        return $stmt->execute();
    }

    // Kostum yang pernah dipesan tidak boleh dihapus
    public function sudahDipesan(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS n FROM bookings WHERE costume_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['n'] > 0;
    }

    public function hapus(int $id): bool
    {
        if ($this->sudahDipesan($id)) { return false; }
        $stmt = $this->db->prepare("DELETE FROM costumes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
