<?php
require_once "./config/db.php";
require_once "./models/Keranjang.php";
require_once "./models/Produk.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class KeranjangController
{
    private $keranjangModel;
    private $produkModel;

    public function __construct()
    {
        $this->keranjangModel = new Keranjang();
        $this->produkModel = new Produk();
    }

    /**
     * Get keranjang dengan items (customer only)
     */
    public function get()
    {
        try {
            RoleMiddleware::check(['pelanggan']);

            $user = getCurrentUser();
            $keranjang = $this->keranjangModel->getWithItems($user['id_user']);

            if (!$keranjang) {
                $keranjang = [
                    'id_keranjang' => $this->keranjangModel->getOrCreate($user['id_user']),
                    'items' => [],
                    'total_items' => 0,
                    'total_price' => 0
                ];
            }

            return successResponse("Success", $keranjang);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Add item ke keranjang (customer only)
     */
    public function addItem($data)
    {
        try {
            RoleMiddleware::check(['pelanggan']);
            validateRequired($data, ['id_produk']);

            $user = getCurrentUser();
            $qty = isset($data['qty']) ? max(1, (int)$data['qty']) : 1;

            // Check produk ada dan stok cukup
            $produk = $this->produkModel->getById($data['id_produk']);
            if (!$produk) {
                return errorResponse("Produk tidak ditemukan", [], 404);
            }

            if ($produk['stok'] < $qty) {
                return errorResponse("Stok tidak cukup", [], 400);
            }

            $this->keranjangModel->addItem($user['id_user'], $data['id_produk'], $qty);

            $keranjang = $this->keranjangModel->getWithItems($user['id_user']);

            return successResponse("Produk berhasil ditambahkan ke keranjang", $keranjang, 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update item quantity (customer only)
     */
    public function updateItem($id_item, $data)
    {
        try {
            RoleMiddleware::check(['pelanggan']);
            validateRequired($data, ['qty']);

            $qty = max(0, (int)$data['qty']);

            $this->keranjangModel->updateItemQty($id_item, $qty);

            $user = getCurrentUser();
            $keranjang = $this->keranjangModel->getWithItems($user['id_user']);

            return successResponse("Keranjang berhasil diubah", $keranjang, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Remove item dari keranjang (customer only)
     */
    public function removeItem($id_item)
    {
        try {
            RoleMiddleware::check(['pelanggan']);

            $this->keranjangModel->removeItem($id_item);

            $user = getCurrentUser();
            $keranjang = $this->keranjangModel->getWithItems($user['id_user']);

            return successResponse("Item berhasil dihapus dari keranjang", $keranjang, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Clear keranjang (customer only)
     */
    public function clear()
    {
        try {
            RoleMiddleware::check(['pelanggan']);

            $user = getCurrentUser();
            $this->keranjangModel->clear($user['id_user']);

            return successResponse("Keranjang berhasil dikosongkan", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
