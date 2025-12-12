<?php
require_once "./config/db.php";

class Kategori
{
    private $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Create kategori baru
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO kategori (nama_kategori)
            VALUES (?)
        ");
        return $stmt->execute([$data['nama_kategori']]);
    }

    /**
     * Get semua kategori
     */
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get kategori by ID
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update kategori
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE kategori
            SET nama_kategori = ?
            WHERE id_kategori = ?
        ");
        return $stmt->execute([$data['nama_kategori'], $id]);
    }

    /**
     * Delete kategori
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check apakah nama kategori sudah ada
     */
    public function nameExists($name, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id_kategori FROM kategori WHERE nama_kategori = ? AND id_kategori != ?");
            $stmt->execute([$name, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id_kategori FROM kategori WHERE nama_kategori = ?");
            $stmt->execute([$name]);
        }
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }
}
?>
