<?php
require_once "./config/db.php";

class Pesanan
{
    private $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Create pesanan dari keranjang
     */
    public function create($id_user, $data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO pesanan (id_user, id_kasir, tanggal_pesan, total, status, metode_pembayaran, alamat_pengiriman, catatan)
            VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)
        ");

        $success = $stmt->execute([
            $id_user,
            $data['id_kasir'] ?? null,
            $data['total'],
            'Menunggu',
            $data['metode_pembayaran'] ?? 'Cash',
            $data['alamat_pengiriman'] ?? '',
            $data['catatan'] ?? ''
        ]);

        if ($success) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get semua pesanan
     */
    public function getAll($filters = [])
    {
        $query = "
            SELECT p.*, u.nama as nama_user, k.nama as nama_kasir
            FROM pesanan p
            JOIN users u ON p.id_user = u.id_user
            LEFT JOIN users k ON p.id_kasir = k.id_user
            WHERE 1=1
        ";

        $params = [];

        if (isset($filters['status'])) {
            $query .= " AND p.status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['id_user'])) {
            $query .= " AND p.id_user = ?";
            $params[] = $filters['id_user'];
        }

        $query .= " ORDER BY p.tanggal_pesan DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get pesanan by ID
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nama as nama_user, u.email, k.nama as nama_kasir
            FROM pesanan p
            JOIN users u ON p.id_user = u.id_user
            LEFT JOIN users k ON p.id_kasir = k.id_user
            WHERE p.id_pesanan = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get pesanan untuk user
     */
    public function getByUserId($id_user)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nama as nama_user
            FROM pesanan p
            JOIN users u ON p.id_user = u.id_user
            WHERE p.id_user = ?
            ORDER BY p.tanggal_pesan DESC
        ");
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update status pesanan
     */
    public function updateStatus($id, $status, $id_kasir = null)
    {
        $stmt = $this->db->prepare("
            UPDATE pesanan
            SET status = ?, id_kasir = ?
            WHERE id_pesanan = ?
        ");
        return $stmt->execute([$status, $id_kasir, $id]);
    }

    /**
     * Confirm pembayaran (untuk kasir)
     */
    public function confirmPayment($id, $id_kasir)
    {
        $stmt = $this->db->prepare("
            UPDATE pesanan
            SET status = 'Diproses', id_kasir = ?
            WHERE id_pesanan = ?
        ");
        return $stmt->execute([$id_kasir, $id]);
    }

    /**
     * Complete pesanan
     */
    public function complete($id)
    {
        $stmt = $this->db->prepare("
            UPDATE pesanan
            SET status = 'Selesai'
            WHERE id_pesanan = ?
        ");
        return $stmt->execute([$id]);
    }

    /**
     * Cancel pesanan
     */
    public function cancel($id)
    {
        $stmt = $this->db->prepare("
            UPDATE pesanan
            SET status = 'Batal'
            WHERE id_pesanan = ?
        ");
        return $stmt->execute([$id]);
    }
}
?>
