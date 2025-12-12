<?php
require_once "./config/db.php";
require_once "./models/Pesanan.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class PaymentController
{
    private $pesananModel;

    public function __construct()
    {
        $this->pesananModel = new Pesanan();
    }

    /**
     * Get pesanan yang belum bayar (kasir only)
     */
    public function getPending()
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanans = $this->pesananModel->getAll(['status' => 'Menunggu']);
            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pesanan yang sedang diproses (kasir only)
     */
    public function getProcessing()
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanans = $this->pesananModel->getAll(['status' => 'Diproses']);
            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Process pembayaran pesanan (kasir only)
     */
    public function processPayment($id_pesanan)
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanan = $this->pesananModel->getById($id_pesanan);

            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            if ($pesanan['status'] !== 'Menunggu') {
                return errorResponse("Status pesanan tidak sesuai untuk diproses", [], 400);
            }

            $user = getCurrentUser();

            // Update status menjadi Diproses
            $this->pesananModel->confirmPayment($id_pesanan, $user['id_user']);

            $pesanan = $this->pesananModel->getById($id_pesanan);

            return successResponse("Pembayaran berhasil diproses", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Complete pembayaran & pesanan (kasir only)
     */
    public function completePesanan($id_pesanan)
    {
        try {
            RoleMiddleware::check(['kasir', 'admin']);

            $pesanan = $this->pesananModel->getById($id_pesanan);

            if (!$pesanan) {
                return errorResponse("Pesanan tidak ditemukan", [], 404);
            }

            if ($pesanan['status'] !== 'Diproses') {
                return errorResponse("Status pesanan harus 'Diproses' untuk diselesaikan", [], 400);
            }

            $this->pesananModel->complete($id_pesanan);

            $pesanan = $this->pesananModel->getById($id_pesanan);

            return successResponse("Pesanan berhasil diselesaikan", $pesanan, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get semua riwayat pembayaran (admin only)
     */
    public function getHistory()
    {
        try {
            RoleMiddleware::check(['admin']);

            $pesanans = $this->pesananModel->getAll();
            return successResponse("Success", $pesanans);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
