<?php
$host = '127.0.0.1';
$db   = 'jhs_portal';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "CREATE TABLE IF NOT EXISTS galleries (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NULL,
        image_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL
    )";
    $pdo->exec($sql);
    echo "GALLERY TABLE CREATED!\n";
} catch(PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}