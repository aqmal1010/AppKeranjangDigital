<?php
require_once "./config/db.php";

class User
{
    private $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Create user baru
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (nama, email, password, role, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");

        return $stmt->execute([
            $data['nama'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role'] ?? 'pelanggan'
        ]);
    }

    /**
     * Get user by email
     */
    public function getByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get user by ID
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get semua users (hanya untuk admin)
     */
    public function getAll($role = null)
    {
        if ($role) {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC");
            $stmt->execute([$role]);
        } else {
            $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update user
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET nama = ?, email = ?, role = ?
            WHERE id_user = ?
        ");

        return $stmt->execute([
            $data['nama'],
            $data['email'],
            $data['role'],
            $id
        ]);
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id_user = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check apakah email sudah terdaftar
     */
    public function emailExists($email, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id_user FROM users WHERE email = ? AND id_user != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id_user FROM users WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }
}
?>
