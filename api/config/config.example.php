<?php
/**
 * Contoh Konfigurasi Database
 * Sesuaikan dengan environment Anda
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'keranjangku_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// App Configuration
define('APP_URL', 'http://localhost/');
define('APP_NAME', 'AplikasiKeranjangku');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'keranjangku_session');

// Upload Configuration
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('UPLOAD_DIRECTORY', __DIR__ . '/../../public/img/');

// Email Configuration (optional)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_FROM', 'noreply@keranjangku.com');

// Payment Configuration (optional)
define('MIDTRANS_MERCHANT_ID', 'your-merchant-id');
define('MIDTRANS_API_KEY', 'your-api-key');
define('MIDTRANS_MODE', 'sandbox'); // sandbox or production

// Error Reporting
if ($_ENV['APP_DEBUG'] ?? false) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>
