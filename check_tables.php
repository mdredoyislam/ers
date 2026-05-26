<?php
require 'db.php';
$stmt = $pdo->query('SHOW TABLES');
$tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($tables);
?>
