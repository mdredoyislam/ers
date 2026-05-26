<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=ers", 'root', '');
    echo "Connected successfully to ers db";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
