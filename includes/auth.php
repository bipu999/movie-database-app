<?php
// Start secure session
session_set_cookie_params([
    'httponly' => true,
    'secure'   => isset($_SERVER['HTTPS']),
    'samesite' => 'Strict'
]);
if(session_status() === PHP_SESSION_NONE) session_start();

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Optional: check if admin is logged in
if (!empty($require_login) && empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
