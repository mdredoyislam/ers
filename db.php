<?php
$host = '127.0.0.1'; // Use 127.0.0.1 or localhost
$db   = 'ers';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=3307;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If the database doesn't exist yet, we can try to connect without dbname and create it
    if ($e->getCode() == 1049) { // 1049 is Unknown database
        try {
            $pdo = new PDO("mysql:host=$host;port=3307;charset=$charset", $user, $pass, $options);
            
            $sql = "
            CREATE DATABASE IF NOT EXISTS ers;
            USE ers;

            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                event_date DATE NOT NULL,
                event_time TIME NOT NULL,
                location VARCHAR(200) NOT NULL,
                user_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            );
            ";
            $pdo->exec($sql);
            // Now connect to the new db
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e2) {
            die("Database creation failed: " . $e2->getMessage());
        }
    } else {
        die("Database connection failed: " . $e->getMessage() . " Please check your DB credentials in db.php.");
    }
}
?>
