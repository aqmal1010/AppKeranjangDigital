<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Start session (guarded)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Don't display PHP errors as HTML to the client — log them instead
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Convert PHP errors to exceptions so they are handled by the exception handler
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// Exception handler: return JSON with error message (short debug)
set_exception_handler(function ($e) {
    http_response_code(500);
    header('Content-Type: application/json');
    $msg = $e->getMessage();
    $debug = substr($e->getFile() . ':' . $e->getLine() . ' - ' . $msg, 0, 2000);
    echo json_encode(['status' => false, 'message' => 'Internal server error', 'debug' => $debug]);
    exit;
});

// Load required files
require_once "./helpers/Response.php";
require_once "./routes/api.php";
require_once "./helpers/Router.php";

// Initialize router
$router = new Router($routes);

// Dispatch request
$router->dispatch();
