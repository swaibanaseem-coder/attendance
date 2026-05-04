<?php
require_once 'core/db.php';
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    echo "Table: $table\n";
    $columns = $pdo->query("DESCRIBE $table")->fetchAll();
    foreach ($columns as $col) {
        echo "  Field: {$col['Field']}, Type: {$col['Type']}\n";
    }
    echo "\n";
}
?>
