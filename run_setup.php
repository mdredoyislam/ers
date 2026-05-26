<?php
require_once 'db.php';
try {
    $sql = file_get_contents('setup.sql');
    $pdo->exec($sql);
    echo "Tables created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>
