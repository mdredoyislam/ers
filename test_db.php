<?php
$ports = ['3306', '3307', '3308'];
foreach ($ports as $port) {
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=$port", 'root', '');
        echo "SUCCESS connecting to port: $port\n";
    } catch (PDOException $e) {
        echo "FAILED connecting to port: $port - " . $e->getMessage() . "\n";
    }
}
?>
