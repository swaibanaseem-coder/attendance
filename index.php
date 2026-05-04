<?php
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/session.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Redirect to dashboard overview if user is logged in
header("Location: " . BASE_URL . "dashboard/overview.php");
exit();
