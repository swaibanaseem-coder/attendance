<?php
/**
 * Dynamic Role-Based Access Control (RBAC) Guard
 * Verifies if the logged-in user has permission to access the current page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function verify_access($pdo) {
    // 1. Authentication Check
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }

    $userRole = $_SESSION['role'];
    
    // 2. Identify Current Page
    // Get path relative to the project root (attendance/)
    $scriptName = $_SERVER['SCRIPT_NAME'];
    $baseUrlPath = '/attendance/';
    $currentUrl = ltrim(str_replace($baseUrlPath, '', $scriptName), '/');

    // 3. Exception Handling (Pages always accessible to logged-in users)
    $always_allowed = [
        'dashboard/overview.php',
        'dashboard/user_profile.php',
        'logout.php',
        'index.php'
    ];

    if (in_array($currentUrl, $always_allowed)) {
        return true;
    }

    // 4. Super Admin Override
    if ($userRole === 'super_admin') {
        return true;
    }

    // 5. Database Permission Check
    // We use LIKE to handle potential variations in stored URLs vs SCRIPT_NAME
    $sql = "SELECT p.id FROM sys_pages p 
            JOIN role_access ra ON p.id = ra.page_id 
            WHERE p.page_url LIKE ? AND ra.role_key = ? AND p.is_active = 1";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$currentUrl%", $userRole]);

    if (!$stmt->fetch()) {
        // Log unauthorized attempt if logger exists
        if (file_exists(__DIR__ . '/logger.php')) {
            require_once __DIR__ . '/logger.php';
            log_activity($pdo, "UNAUTHORIZED_ACCESS", "User attempted to access: $currentUrl");
        }

        // Redirect or Kill with message
        die('
            <div style="font-family:sans-serif; text-align:center; padding: 50px; background:#f8f9fa; border-radius:15px; margin:50px auto; max-width:600px; border:1px solid #dee2e6; shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h1 style="color:#dc3545; font-size:4rem; margin-bottom:0;">403</h1>
                <h2 style="color:#343a40;">Access Denied</h2>
                <p style="color:#6c757d; font-size:1.1rem;">You do not have the required permissions to view this page.</p>
                <hr style="border:0; border-top:1px solid #dee2e6; margin:20px 0;">
                <a href="' . BASE_URL . 'dashboard/overview.php" style="display:inline-block; padding:10px 25px; background:#4e73df; color:white; text-decoration:none; border-radius:5px; font-weight:bold;">Return to Dashboard</a>
            </div>
        ');
    }

    return true;
}

// Automatically run the check
verify_access($pdo);
?>
