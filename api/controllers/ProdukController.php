<?php
require_once "./config/db.php";
require_once "./models/Produk.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class ProdukController
{
    private $produkModel;

    public function __construct()
    {
        $this->produkModel = new Produk();
    }

    /**
     * Get semua produk (publik)
     */
    public function getAll()
    {
        try {
            $produks = $this->produkModel->getAll();
            return successResponse("Success", $produks);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get produk by ID
     */
    public function getById($id)
    {
        try {
            $produk = $this->produkModel->getById($id);

            if (!$produk) {
                return errorResponse("Produk tidak ditemukan", [], 404);
            }

            return successResponse("Success", $produk);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get produk by kategori
     */
    public function getByKategori($id_kategori)
    {
        try {
            $produks = $this->produkModel->getByKategori($id_kategori);
            return successResponse("Success", $produks);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Search produk
     */
    public function search($keyword)
    {
        try {
            if (!$keyword) {
                return errorResponse("Keyword tidak boleh kosong", [], 400);
            }

            $produks = $this->produkModel->search($keyword);
            return successResponse("Success", $produks);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Create produk (admin only)
     */
    public function create($data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['id_kategori', 'nama_produk', 'harga', 'stok']);

            // Validasi tipe data
            if (!is_numeric($data['harga']) || $data['harga'] <= 0) {
                return errorResponse("Harga harus angka positif", [], 400);
            }

            if (!is_numeric($data['stok']) || $data['stok'] < 0) {
                return errorResponse("Stok harus angka non-negatif", [], 400);
            }

            $this->produkModel->create($data);

            return successResponse("Produk berhasil dibuat", [], 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update produk (admin only)
     */
    public function update($id, $data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['id_kategori', 'nama_produk', 'harga', 'stok']);

            $produk = $this->produkModel->getById($id);
            if (!$produk) {
                return errorResponse("Produk tidak ditemukan", [], 404);
            }

            if (!is_numeric($data['harga']) || $data['harga'] <= 0) {
                return errorResponse("Harga harus angka positif", [], 400);
            }

            if (!is_numeric($data['stok']) || $data['stok'] < 0) {
                return errorResponse("Stok harus angka non-negatif", [], 400);
            }

            $this->produkModel->update($id, $data);

            return successResponse("Produk berhasil diubah", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete produk (admin only)
     */
    public function delete($id)
    {
        try {
            RoleMiddleware::check(['admin']);

            $produk = $this->produkModel->getById($id);
            if (!$produk) {
                return errorResponse("Produk tidak ditemukan", [], 404);
            }

            $this->produkModel->delete($id);

            return successResponse("Produk berhasil dihapus", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
