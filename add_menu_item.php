<?php
require_once 'core/db.php';

try {
    $pdo->beginTransaction();

    // 1. Insert into sys_pages
    $stmt = $pdo->prepare("INSERT INTO sys_pages (page_name, page_url, icon_class, parent_id, sort_order) 
                           VALUES ('Defaulter List', 'dashboard/admin/defaulter_list.php', 'bi bi-person-x-fill', 7, 3)");
    $stmt->execute();
    $pageId = $pdo->lastInsertId();

    // 2. Assign access to roles (Super Admin, HOD, Teacher)
    $roles = ['super_admin', 'hod', 'teacher'];
    $accessStmt = $pdo->prepare("INSERT INTO role_access (role_key, page_id) VALUES (?, ?)");
    foreach ($roles as $role) {
        $accessStmt->execute([$role, $pageId]);
    }

    $pdo->commit();
    echo "Successfully added 'Defaulter List' to sidebar and granted access to " . implode(', ', $roles);

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
