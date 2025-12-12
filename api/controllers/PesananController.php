<?php
require_once "./config/db.php";
require_once "./models/Pesanan.php";
require_once "./models/Keranjang.php";
require_once "./models/Produk.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class PesananController
{
    private $pesananModel;
    private $keranjangModel;
    private $produkModel;

    public function __construct()
    {
        $this->pesananModel = new Pesanan();
        $this->keranjangModel = new Keranjang();
        $this->produkModel = new Produk();
    }

    /**
     * Get semua pesanan (admin & kasir)
     */
    public function getAll($filters = [])
    {
        try {
            RoleMiddleware::check(['admin', 'kasir']);

            $pesanans = $this->pesananModel->getAll($filters);
            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pesanan berdasarkan status (kasir)
     */
    public function getByStatus($status)
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanans = $this->pesananModel->getAll(['status' => $status]);
            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pesanan by ID
     */
    public function getById($id)
    {
        try {
            $pesanan = $this->pesananModel->getById($id);

            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            // Check auth - customer hanya bisa lihat pesanan sendiri
            $user = getCurrentUser();
            if ($user['role'] === 'pelanggan' && $pesanan['id_user'] !== $user['id_user']) {
                return errorResponse("Anda tidak memiliki akses ke pesanan ini", [], 403);
            }

            return successResponse("Success", $pesanan);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pesanan user (customer only)
     */
    public function getMyOrders()
    {
        try {
            RoleMiddleware::check(['pelanggan']);

            $user = getCurrentUser();
            $pesanans = $this->pesananModel->getByUserId($user['id_user']);

            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Create pesanan dari keranjang (customer only - checkout)
     */
    public function checkout($data)
    {
        try {
            RoleMiddleware::check(['pelanggan']);
            validateRequired($data, ['metode_pembayaran']);

            $user = getCurrentUser();

            // Get keranjang
            $keranjang = $this->keranjangModel->getWithItems($user['id_user']);

            if (!$keranjang || empty($keranjang['items'])) {
                return errorResponse("Keranjang kosong", [], 400);
            }

            // Create pesanan
            $pesanan_id = $this->pesananModel->create($user['id_user'], [
                'total' => $keranjang['total_price'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'alamat_pengiriman' => $data['alamat_pengiriman'] ?? '',
                'catatan' => $data['catatan'] ?? ''
            ]);

            if (!$pesanan_id) {
                return errorResponse("Gagal membuat pesanan", [], 500);
            }

            // Kurangi stok produk
            foreach ($keranjang['items'] as $item) {
                $this->produkModel->reduceStock($item['id_produk'], $item['qty']);
            }

            // Clear keranjang
            $this->keranjangModel->clear($user['id_user']);

            $pesanan = $this->pesananModel->getById($pesanan_id);

            return successResponse("Pesanan berhasil dibuat", $pesanan, 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Confirm pembayaran (kasir only)
     */
    public function confirmPayment($id)
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanan = $this->pesananModel->getById($id);
            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            if ($pesanan['status'] !== 'Menunggu') {
                return errorResponse("Status pesanan tidak sesuai untuk dikonfirmasi", [], 400);
            }

            $user = getCurrentUser();
            $this->pesananModel->confirmPayment($id, $user['id_user']);

            $pesanan = $this->pesananModel->getById($id);

            return successResponse("Pembayaran berhasil dikonfirmasi", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Complete pesanan (kasir only)
     */
    public function complete($id)
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanan = $this->pesananModel->getById($id);
            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            if ($pesanan['status'] !== 'Diproses') {
                return errorResponse("Status pesanan harus 'Diproses' untuk diselesaikan", [], 400);
            }

            $this->pesananModel->complete($id);

            $pesanan = $this->pesananModel->getById($id);

            return successResponse("Pesanan berhasil diselesaikan", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Cancel pesanan (admin only atau customer untuk pesanan Menunggu)
     */
    public function cancel($id)
    {
        try {
            AuthMiddleware::check();

            $pesanan = $this->pesananModel->getById($id);
            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            $user = getCurrentUser();

            // Validasi akses
            if ($user['role'] === 'pelanggan') {
                if ($pesanan['id_user'] !== $user['id_user']) {
                    return errorResponse("Anda tidak memiliki akses ke pesanan ini", [], 403);
                }
                if ($pesanan['status'] !== 'Menunggu') {
                    return errorResponse("Hanya pesanan dengan status 'Menunggu' yang bisa dibatalkan", [], 400);
                }
            } else if ($user['role'] !== 'admin') {
                return errorResponse("Anda tidak memiliki akses untuk membatalkan pesanan", [], 403);
            }

            $this->pesananModel->cancel($id);

            $pesanan = $this->pesananModel->getById($id);

            return successResponse("Pesanan berhasil dibatalkan", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update status pesanan (admin only)
     */
    public function updateStatus($id, $data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['status']);

            $pesanan = $this->pesananModel->getById($id);
            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            $this->pesananModel->updateStatus($id, $data['status']);

            $pesanan = $this->pesananModel->getById($id);

            return successResponse("Status pesanan berhasil diubah", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
