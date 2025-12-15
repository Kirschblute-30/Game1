<?php
// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'gamedb';

try {
    // Connect without database to create it
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`");

    // Now connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if not exists with proper structure
    $sql = "CREATE TABLE IF NOT EXISTS saves (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slot INT UNIQUE NOT NULL,
        player_name VARCHAR(255) NOT NULL,
        hp INT DEFAULT 100,
        level INT DEFAULT 1,
        xp INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // Check and add missing columns if table already exists
    $checkColumns = $pdo->query("SHOW COLUMNS FROM saves");
    $existingColumns = [];
    while ($row = $checkColumns->fetch(PDO::FETCH_ASSOC)) {
        $existingColumns[] = $row['Field'];
    }

    // Add columns if they don't exist
    if (!in_array('hp', $existingColumns)) {
        $pdo->exec("ALTER TABLE saves ADD COLUMN hp INT DEFAULT 100");
    }
    if (!in_array('level', $existingColumns)) {
        $pdo->exec("ALTER TABLE saves ADD COLUMN level INT DEFAULT 1");
    }
    if (!in_array('xp', $existingColumns)) {
        $pdo->exec("ALTER TABLE saves ADD COLUMN xp INT DEFAULT 0");
    }
    if (!in_array('created_at', $existingColumns)) {
        $pdo->exec("ALTER TABLE saves ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>