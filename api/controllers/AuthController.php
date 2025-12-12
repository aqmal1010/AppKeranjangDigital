<?php
require_once "./config/db.php";
require_once "./models/User.php";
require_once "./middleware/AuthMiddleware.php";
require_once "./helpers/Response.php";

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Register user baru
     */
    public function register($data)
    {
        try {
            validateRequired($data, ['nama', 'email', 'password', 'password_confirm']);

            // Validasi email format
            validateEmail($data['email']);

            // Check password match
            if ($data['password'] !== $data['password_confirm']) {
                return errorResponse("Password tidak cocok", [], 400);
            }

            // Check password min 6 karakter
            if (strlen($data['password']) < 6) {
                return errorResponse("Password minimal 6 karakter", [], 400);
            }

            // Check email sudah terdaftar
            if ($this->userModel->emailExists($data['email'])) {
                return errorResponse("Email sudah terdaftar", [], 400);
            }

            // Determine role (only allow specific roles)
            $allowedRoles = ['pelanggan', 'kasir', 'admin'];
            $role = 'pelanggan';
            if (isset($data['role']) && in_array($data['role'], $allowedRoles)) {
                $role = $data['role'];
            }

            // Create user
            $this->userModel->create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $role
            ]);

            return successResponse("Registrasi berhasil. Silakan login.", [], 201);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    public function login($data)
    {
        try {
            validateRequired($data, ['email', 'password']);

            // Get user
            $user = $this->userModel->getByEmail($data['email']);

            if (!$user || !verifyPassword($data['password'], $user['password'])) {
                return errorResponse("Email atau password salah", [], 401);
            }

            AuthMiddleware::generateToken($user);

            unset($user['password']);

            return successResponse("Login berhasil", $user, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    public function getCurrentUser()
    {
        try {
            AuthMiddleware::check();

            $user = getCurrentUser();

            if (!$user['id_user']) {
                return errorResponse("User tidak ditemukan", [], 404);
            }

            $fullUser = $this->userModel->getById($user['id_user']);
            unset($fullUser['password']);

            return successResponse("Success", $fullUser, 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    public function logout()
    {
        try {
            AuthMiddleware::logout();
            return successResponse("Logout berhasil", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    public function updateProfile($data)
    {
        try {
            AuthMiddleware::check();

            $user = getCurrentUser();
            validateRequired($data, ['nama', 'email']);

            // Check email sudah digunakan user lain
            if ($data['email'] !== $user['email'] && $this->userModel->emailExists($data['email'])) {
                return errorResponse("Email sudah terdaftar", [], 400);
            }

            $this->userModel->update($user['id_user'], [
                'nama' => $data['nama'],
                'email' => $data['email'],
                'role' => $user['role']
            ]);

            // Update session
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['email'] = $data['email'];

            return successResponse("Profile berhasil diubah", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }

    public function changePassword($data)
    {
        try {
            AuthMiddleware::check();

            $user = getCurrentUser();
            validateRequired($data, ['password_lama', 'password_baru', 'password_confirm']);

            // Get full user untuk verify password
            $fullUser = $this->userModel->getById($user['id_user']);

            if (!verifyPassword($data['password_lama'], $fullUser['password'])) {
                return errorResponse("Password lama salah", [], 401);
            }

            if ($data['password_baru'] !== $data['password_confirm']) {
                return errorResponse("Password tidak cocok", [], 400);
            }

            if (strlen($data['password_baru']) < 6) {
                return errorResponse("Password minimal 6 karakter", [], 400);
            }

            // Update password di database
            $db = DB::connect();
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id_user = ?");
            $stmt->execute([hashPassword($data['password_baru']), $user['id_user']]);

            return successResponse("Password berhasil diubah", [], 200);
        } catch (Exception $e) {
            return errorResponse("Terjadi kesalahan: " . $e->getMessage(), [], 500);
        }
    }
}