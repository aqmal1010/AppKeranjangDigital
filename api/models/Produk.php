<?php
require_once "./config/db.php";

class Produk
{
    private $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Create produk baru
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['id_kategori'],
            $data['nama_produk'],
            $data['deskripsi'] ?? '',
            $data['harga'],
            $data['stok'],
            $data['gambar'] ?? 'default.jpg'
        ]);
    }

    /**
     * Get semua produk
     */
    public function getAll()
    {
        $stmt = $this->db->query("
            SELECT p.*, k.nama_kategori
            FROM produk p
            LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
            ORDER BY p.id_produk DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get produk by ID
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, k.nama_kategori
            FROM produk p
            LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
            WHERE p.id_produk = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get produk by kategori
     */
    public function getByKategori($id_kategori)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, k.nama_kategori
            FROM produk p
            LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
            WHERE p.id_kategori = ?
            ORDER BY p.id_produk DESC
        ");
        $stmt->execute([$id_kategori]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update produk
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE produk
            SET id_kategori = ?, nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, gambar = ?
            WHERE id_produk = ?
        ");

        return $stmt->execute([
            $data['id_kategori'],
            $data['nama_produk'],
            $data['deskripsi'] ?? '',
            $data['harga'],
            $data['stok'],
            $data['gambar'] ?? 'default.jpg',
            $id
        ]);
    }

    /**
     * Delete produk
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id_produk = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Search produk
     */
    public function search($keyword)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, k.nama_kategori
            FROM produk p
            LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
            WHERE p.nama_produk LIKE ? OR p.deskripsi LIKE ?
            ORDER BY p.id_produk DESC
        ");
        $keyword = "%{$keyword}%";
        $stmt->execute([$keyword, $keyword]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Kurangi stok
     */
    public function reduceStock($id, $qty)
    {
        $stmt = $this->db->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
        return $stmt->execute([$qty, $id]);
    }

    /**
     * Tambah stok
     */
    public function addStock($id, $qty)
    {
        $stmt = $this->db->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk = ?");
        return $stmt->execute([$qty, $id]);
    }
}
?>
