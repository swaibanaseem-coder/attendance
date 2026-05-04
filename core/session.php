<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

// Auth Guard
$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['login.php', 'register.php'];

if (!isset($_SESSION['user_id'])) {
    if (!in_array($current_page, $public_pages)) {
        header("Location: " . BASE_URL . "login.php");
        exit;
    }
}
else {
    if (in_array($current_page, $public_pages)) {
        header("Location: " . BASE_URL . "index.php");
        exit;
    }
}
?>