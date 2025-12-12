<?php
require_once "./config/db.php";
require_once "./models/User.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./middleware/RoleMiddleware.php";
require_once "./helpers/Response.php";

class PenggunaController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Get semua pengguna (admin only)
     */
    public function getAll()
    {
        try {
            RoleMiddleware::check(['admin']);

            $users = $this->userModel->getAll();

            // Remove password dari response
            foreach ($users as &$user) {
                unset($user['password']);
            }

            return successResponse("Success", $users);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pengguna by role (admin only)
     */
    public function getByRole($role)
    {
        try {
            RoleMiddleware::check(['admin']);

            $users = $this->userModel->getAll($role);

            // Remove password dari response
            foreach ($users as &$user) {
                unset($user['password']);
            }

            return successResponse("Success", $users);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get pengguna by ID (admin only)
     */
    public function getById($id)
    {
        try {
            RoleMiddleware::check(['admin']);

            $user = $this->userModel->getById($id);

            if (!$user) {
                return errorResponse("Pengguna tidak ditemukan", [], 404);
            }

            unset($user['password']);

            return successResponse("Success", $user);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Create pengguna baru (admin only)
     */
    public function create($data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['nama', 'email', 'password', 'role']);

            validateEmail($data['email']);

            if (strlen($data['password']) < 6) {
                return errorResponse("Password minimal 6 karakter", [], 400);
            }

            if (!in_array($data['role'], ['pelanggan', 'kasir', 'admin'])) {
                return errorResponse("Role tidak valid", [], 400);
            }

            if ($this->userModel->emailExists($data['email'])) {
                return errorResponse("Email sudah terdaftar", [], 400);
            }

            $this->userModel->create($data);

            return successResponse("Pengguna berhasil dibuat", [], 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update pengguna (admin only)
     */
    public function update($id, $data)
    {
        try {
            RoleMiddleware::check(['admin']);
            validateRequired($data, ['nama', 'email', 'role']);

            $user = $this->userModel->getById($id);
            if (!$user) {
                return errorResponse("Pengguna tidak ditemukan", [], 404);
            }

            validateEmail($data['email']);

            if (!in_array($data['role'], ['pelanggan', 'kasir', 'admin'])) {
                return errorResponse("Role tidak valid", [], 400);
            }

            if ($data['email'] !== $user['email'] && $this->userModel->emailExists($data['email'])) {
                return errorResponse("Email sudah terdaftar", [], 400);
            }

            $this->userModel->update($id, $data);

            return successResponse("Pengguna berhasil diubah", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete pengguna (admin only)
     */
    public function delete($id)
    {
        try {
            RoleMiddleware::check(['admin']);

            $user = $this->userModel->getById($id);
            if (!$user) {
                return errorResponse("Pengguna tidak ditemukan", [], 404);
            }

            $this->userModel->delete($id);

            return successResponse("Pengguna berhasil dihapus", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}
?>
