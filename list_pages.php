<?php
require_once 'core/db.php';
$pages = $pdo->query("SELECT * FROM sys_pages ORDER BY parent_id, sort_order")->fetchAll();
foreach ($pages as $p) {
    echo "ID: {$p['id']} | Name: {$p['page_name']} | URL: {$p['page_url']} | Parent: {$p['parent_id']}\n";
}
?>
