<?php

function response($status = true, $message = "", $data = [], $code = 200)
{
    http_response_code($code);
    return json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
}

function errorResponse($message = "", $data = [], $code = 400)
{
    return response(false, $message, $data, $code);
}


function successResponse($message = "", $data = [], $code = 200)
{
    return response(true, $message, $data, $code);
}

function validateRequired($data, $fields)
{
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            echo errorResponse("Field '$field' harus diisi", [], 400);
            exit;
        }
    }
}

function validateEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo errorResponse("Format email tidak valid", [], 400);
        exit;
    }
}

function hashPassword($password)
{
    return password_hash($password, PASSWORD_BCRYPT);
}


function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

function getCurrentUserId()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUser()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return [
        'id_user' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'nama' => $_SESSION['nama'] ?? null,
        'role' => $_SESSION['role'] ?? null
    ];
}
