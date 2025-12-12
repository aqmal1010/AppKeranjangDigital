<?php
require_once "./config/db.php";
require_once "./models/Kategori.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class KategoriController
{
    private $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new Kategori();
    }

    /**
     * Get semua kategori (publik)
     */
    public function getAll()
    {
        try {
            $kategoris = $this->kategoriModel->getAll();
            return successResponse("Success", $kategoris);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get kategori by ID
     */
    public function getById($id)
    {
        try {
            $kategori = $this->kategoriModel->getById($id);

            if (!$kategori) {
                return errorResponse("Kategori tidak ditemukan", [], 404);
            }

            return successResponse("Success", $kategori);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Create kategori (admin only)
     */
    public function create($data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['nama_kategori']);

            if ($this->kategoriModel->nameExists($data['nama_kategori'])) {
                return errorResponse("Nama kategori sudah ada", [], 400);
            }

            $this->kategoriModel->create($data);

            return successResponse("Kategori berhasil dibuat", [], 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update kategori (admin only)
     */
    public function update($id, $data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['nama_kategori']);

            $kategori = $this->kategoriModel->getById($id);
            if (!$kategori) {
                return errorResponse("Kategori tidak ditemukan", [], 404);
            }

            if ($this->kategoriModel->nameExists($data['nama_kategori'], $id)) {
                return errorResponse("Nama kategori sudah ada", [], 400);
            }

            $this->kategoriModel->update($id, $data);

            return successResponse("Kategori berhasil diubah", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete kategori (admin only)
     */
    public function delete($id)
    {
        try {
            RoleMiddleware::check(['admin']);

            $kategori = $this->kategoriModel->getById($id);
            if (!$kategori) {
                return errorResponse("Kategori tidak ditemukan", [], 404);
            }

            $this->kategoriModel->delete($id);

            return successResponse("Kategori berhasil dihapus", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
