<?php
class AuthMiddleware
{
    /**
     * Cek apakah user sudah login
     */
    public static function check()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized. Silakan login terlebih dahulu."
            ]);
            exit;
        }

        return $_SESSION;
    }

    /**
     * Get current user dari session
     */
    public static function user()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        return [
            'id_user' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'nama' => $_SESSION['nama'],
            'role' => $_SESSION['role']
        ];
    }

    /**
     * Generate JWT token (optional, untuk future implementation)
     */
    public static function generateToken($user)
    {
        // Implementasi JWT jika diperlukan di masa depan
        // Untuk sekarang menggunakan session
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        return [
            'token' => session_id(),
            'user' => $user
        ];
    }

    /**
     * Logout
     */
    public static function logout()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        session_destroy();

        return [
            "status" => true,
            "message" => "Logout berhasil"
        ];
    }
}
