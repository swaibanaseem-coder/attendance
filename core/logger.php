<?php
/**
 * Utility function to log system activities
 */
function log_activity($pdo, $action, $description = null) {
    global $_SESSION;
    $user_id = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $action, $description, $ip, $agent]);
    } catch (Exception $e) {
        // Silent fail to prevent breaking main logic
    }
}
?>
