<?php
// Data pemesanan: daftar, tagihan, nota, dan pembatalan
class Booking extends Model
{
    protected string $tabel = 'bookings';

    public function jumlahMenunggu(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) AS n FROM bookings WHERE COALESCE(status, 'Menunggu') = 'Menunggu'")->fetch_assoc()['n'];
    }

    // $userId = null berarti semua pesanan (admin)
    private function syaratUser(?int $userId): string
    {
        return $userId === null ? '' : ' AND b.user_id = ' . (int)$userId;
    }

    // Data Penyewaan (masih berjalan) atau Riwayat (sudah selesai/ditolak)
    public function daftarPenyewaan(bool $riwayat, ?int $userId = null): array
    {
        $op = $riwayat ? 'NOT IN' : 'IN';
        $sql = "SELECT b.*, c.name AS kostum
                FROM bookings b LEFT JOIN costumes c ON c.id = b.costume_id
                WHERE COALESCE(b.status, 'Menunggu') $op ('Menunggu', 'Disetujui')"
             . $this->syaratUser($userId) . " ORDER BY b.id DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Harga per paket 3 hari, dibulatkan ke atas
    private const RUMUS_TOTAL = "c.price * b.quantity * CEIL(GREATEST(DATEDIFF(b.return_date, b.rental_date), 1) / 3)";

    public function daftarTagihan(?int $userId = null): array
    {
        $sql = "SELECT b.id, b.customer_name, b.quantity, b.payment_status, b.payment_method, b.payment_proof,
                       c.name AS kostum,
                       GREATEST(DATEDIFF(b.return_date, b.rental_date), 1) AS hari,
                       " . self::RUMUS_TOTAL . " AS total
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE COALESCE(b.status, 'Menunggu') <> 'Ditolak'"
             . $this->syaratUser($userId) . " ORDER BY b.id DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function nota(int $id, ?int $userId = null): ?array
    {
        $sql = "SELECT b.*, c.name AS kostum, c.anime, c.price,
                       GREATEST(DATEDIFF(b.return_date, b.rental_date), 1) AS hari,
                       " . self::RUMUS_TOTAL . " AS total
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE b.id = " . (int)$id . $this->syaratUser($userId);
        return $this->db->query($sql)->fetch_assoc() ?: null;
    }

    // Semua pesanan beserta nama kostum (untuk halaman admin)
    public function daftarAdmin(): array
    {
        $sql = "SELECT b.*, c.name AS costume_name, c.anime
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                ORDER BY b.created_at DESC, b.id DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function pendapatanLunas(): float
    {
        $sql = "SELECT COALESCE(SUM(" . self::RUMUS_TOTAL . "), 0) AS total
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE b.payment_status = 'Lunas'";
        return (float)$this->db->query($sql)->fetch_assoc()['total'];
    }

    // ---------- Pencarian dan pembagian halaman (admin) ----------
    private function bangunFilter(array $f): array
    {
        $where = ''; $tipe = ''; $param = [];
        $q = trim($f['q'] ?? '');
        if ($q !== '') {
            $where .= " AND (b.customer_name LIKE ? OR c.name LIKE ? OR b.phone LIKE ?)";
            $like = '%' . $q . '%';
            $tipe .= 'sss';
            array_push($param, $like, $like, $like);
        }
        $st = $f['status'] ?? '';
        if (in_array($st, ['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'], true)) {
            $where .= " AND COALESCE(b.status, 'Menunggu') = ?";
            $tipe .= 's';
            $param[] = $st;
        }
        return [$where, $tipe, $param];
    }

    public function cariAdmin(array $f, int $limit, int $offset): array
    {
        [$w, $t, $p] = $this->bangunFilter($f);
        $sql = "SELECT b.*, c.name AS costume_name, c.anime
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE 1 = 1 $w ORDER BY b.created_at DESC, b.id DESC LIMIT ? OFFSET ?";
        $t .= 'ii'; $p[] = $limit; $p[] = $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($t, ...$p);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function hitungAdmin(array $f): int
    {
        [$w, $t, $p] = $this->bangunFilter($f);
        $stmt = $this->db->prepare("SELECT COUNT(*) AS n FROM bookings b JOIN costumes c ON c.id = b.costume_id WHERE 1 = 1 $w");
        if ($t !== '') { $stmt->bind_param($t, ...$p); }
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['n'];
    }

    // ---------- Data laporan ----------
    public function pendapatanPerBulan(int $n = 6): array
    {
        $sql = "SELECT DATE_FORMAT(b.created_at, '%Y-%m') AS bulan, SUM(" . self::RUMUS_TOTAL . ") AS total
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE b.payment_status = 'Lunas' GROUP BY bulan ORDER BY bulan DESC LIMIT " . (int)$n;
        return array_reverse($this->db->query($sql)->fetch_all(MYSQLI_ASSOC));
    }

    public function kostumTerlaris(int $n = 5): array
    {
        $sql = "SELECT c.name, SUM(b.quantity) AS jumlah
                FROM bookings b JOIN costumes c ON c.id = b.costume_id
                WHERE COALESCE(b.status, 'Menunggu') <> 'Ditolak'
                GROUP BY c.id, c.name ORDER BY jumlah DESC LIMIT " . (int)$n;
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function jumlahPerStatus(): array
    {
        $sql = "SELECT COALESCE(status, 'Menunggu') AS status, COUNT(*) AS n FROM bookings GROUP BY status";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function semuaUntukCsv(): array
    {
        $sql = "SELECT b.id, b.created_at, b.customer_name, b.phone, c.name AS kostum, b.quantity,
                       b.rental_date, b.return_date, COALESCE(b.status, 'Menunggu') AS status, b.payment_status,
                       " . self::RUMUS_TOTAL . " AS total
                FROM bookings b JOIN costumes c ON c.id = b.costume_id ORDER BY b.id DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Pelanggan membatalkan pesanannya sendiri selama masih Menunggu; stok dikembalikan
    public function batalkan(int $id, int $userId): bool
    {
        $this->db->begin_transaction();
        $stmt = $this->db->prepare("SELECT costume_id, quantity, stock_held, status FROM bookings WHERE id = ? AND user_id = ? FOR UPDATE");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        $b = $stmt->get_result()->fetch_assoc();

        if (!$b || ($b['status'] ?? 'Menunggu') !== 'Menunggu') {
            $this->db->rollback();
            return false;
        }
        if ((int)$b['stock_held'] === 1) {
            $naik = $this->db->prepare("UPDATE costumes SET stock = stock + ? WHERE id = ?");
            $naik->bind_param("ii", $b['quantity'], $b['costume_id']);
            $naik->execute();
        }
        $ubah = $this->db->prepare("UPDATE bookings SET status = 'Ditolak', stock_held = 0 WHERE id = ?");
        $ubah->bind_param("i", $id);
        $ubah->execute();
        $this->db->commit();
        return true;
    }
}
