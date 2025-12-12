<?php
class RoleMiddleware
{
    /**
     * Cek apakah user memiliki role yang sesuai
     * @param array $allowedRoles - role yang diperbolehkan
     */
    public static function check($allowedRoles = [])
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Cek apakah user sudah login
        if (!isset($_SESSION['role'])) {
            http_response_code(401);
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized. Silakan login terlebih dahulu."
            ]);
            exit;
        }

        // Jika allowedRoles kosong, berarti semua role yang sudah login diizinkan
        if (empty($allowedRoles)) {
            return true;
        }

        // Cek apakah role user ada di allowedRoles
        if (!in_array($_SESSION['role'], $allowedRoles)) {
            http_response_code(403);
            echo json_encode([
                "status" => false,
                "message" => "Forbidden. Anda tidak memiliki akses ke fitur ini."
            ]);
            exit;
        }

        return true;
    }

    /**
     * Get user role dari session
     */
    public static function getRole()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        return $_SESSION['role'] ?? null;
    }

    /**
     * Check apakah user adalah pelanggan
     */
    public static function isCustomer()
    {
        return self::getRole() === 'pelanggan';
    }

    /**
     * Check apakah user adalah kasir
     */
    public static function isCashier()
    {
        return self::getRole() === 'kasir';
    }

    /**
     * Check apakah user adalah admin
     */
    public static function isAdmin()
    {
        return self::getRole() === 'admin';
    }
}
