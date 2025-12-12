<?php
require_once "./config/db.php";

class Keranjang
{
    private $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Get atau buat keranjang untuk user
     */
    public function getOrCreate($id_user)
    {
        // Cek apakah sudah ada keranjang
        $stmt = $this->db->prepare("SELECT id_keranjang FROM keranjang WHERE id_user = ?");
        $stmt->execute([$id_user]);
        $keranjang = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$keranjang) {
            // Buat keranjang baru
            $stmt = $this->db->prepare("INSERT INTO keranjang (id_user, dibuat_pada) VALUES (?, NOW())");
            $stmt->execute([$id_user]);
            return $this->db->lastInsertId();
        }

        return $keranjang['id_keranjang'];
    }

    /**
     * Get keranjang dengan items
     */
    public function getWithItems($id_user)
    {
        // Get keranjang
        $stmt = $this->db->prepare("SELECT id_keranjang FROM keranjang WHERE id_user = ?");
        $stmt->execute([$id_user]);
        $keranjang = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$keranjang) {
            return null;
        }

        $id_keranjang = $keranjang['id_keranjang'];

        // Get items dengan detail produk
        $stmt = $this->db->prepare("
            SELECT ki.id_item, ki.id_produk, ki.qty, p.nama_produk, p.harga, p.gambar
            FROM keranjang_item ki
            JOIN produk p ON ki.id_produk = p.id_produk
            WHERE ki.id_keranjang = ?
            ORDER BY ki.id_item ASC
        ");
        $stmt->execute([$id_keranjang]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'id_keranjang' => $id_keranjang,
            'items' => $items,
            'total_items' => count($items),
            'total_price' => array_reduce($items, function ($carry, $item) {
                return $carry + ($item['harga'] * $item['qty']);
            }, 0)
        ];
    }

    /**
     * Add item ke keranjang
     */
    public function addItem($id_user, $id_produk, $qty = 1)
    {
        $id_keranjang = $this->getOrCreate($id_user);

        // Cek apakah produk sudah ada di keranjang
        $stmt = $this->db->prepare("
            SELECT id_item FROM keranjang_item
            WHERE id_keranjang = ? AND id_produk = ?
        ");
        $stmt->execute([$id_keranjang, $id_produk]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update qty
            $stmt = $this->db->prepare("
                UPDATE keranjang_item
                SET qty = qty + ?
                WHERE id_keranjang = ? AND id_produk = ?
            ");
            return $stmt->execute([$qty, $id_keranjang, $id_produk]);
        } else {
            // Insert item baru
            $stmt = $this->db->prepare("
                INSERT INTO keranjang_item (id_keranjang, id_produk, qty)
                VALUES (?, ?, ?)
            ");
            return $stmt->execute([$id_keranjang, $id_produk, $qty]);
        }
    }

    /**
     * Update qty item
     */
    public function updateItemQty($id_item, $qty)
    {
        if ($qty <= 0) {
            // Hapus item jika qty <= 0
            return $this->removeItem($id_item);
        }

        $stmt = $this->db->prepare("UPDATE keranjang_item SET qty = ? WHERE id_item = ?");
        return $stmt->execute([$qty, $id_item]);
    }

    /**
     * Remove item dari keranjang
     */
    public function removeItem($id_item)
    {
        $stmt = $this->db->prepare("DELETE FROM keranjang_item WHERE id_item = ?");
        return $stmt->execute([$id_item]);
    }

    /**
     * Clear keranjang
     */
    public function clear($id_user)
    {
        $id_keranjang = $this->getOrCreate($id_user);
        $stmt = $this->db->prepare("DELETE FROM keranjang_item WHERE id_keranjang = ?");
        return $stmt->execute([$id_keranjang]);
    }
}
?>
