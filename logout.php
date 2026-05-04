<?php
session_start();
require_once 'core/db.php';
require_once 'core/logger.php';
log_activity($pdo, "LOGOUT", "User logged out of the system.");
session_destroy();
header("Location: login.php");
exit;
?>