<?php
require_once 'core/db.php';

try {
    $pdo->beginTransaction();

    // 1. Delete associated role access for the duplicate page
    $pdo->prepare("DELETE FROM role_access WHERE page_id = 30")->execute();

    // 2. Delete the duplicate page from sys_pages
    $pdo->prepare("DELETE FROM sys_pages WHERE id = 30")->execute();

    $pdo->commit();
    echo "Successfully removed the redundant 'Defaulter List' entry (ID 30).";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
