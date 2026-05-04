<?php
// University Attendance Management ERP - Master Config
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'attendance_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('BASE_URL', 'http://localhost/attendance/');
    define('APP_ROOT', dirname(__DIR__));
}
?>