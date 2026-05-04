<?php
require_once 'core/db.php';

$res1 = $pdo->prepare("DELETE FROM role_access WHERE page_id = 30")->execute();
$res2 = $pdo->prepare("DELETE FROM sys_pages WHERE id = 30")->execute();

echo "Role Access deleted: " . ($res1 ? "Yes" : "No") . "\n";
echo "Sys Page deleted: " . ($res2 ? "Yes" : "No") . "\n";
?>
