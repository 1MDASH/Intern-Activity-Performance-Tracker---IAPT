<?php
// Database configuration template
// Copy this file to db.php and update with your actual database credentials

$host = 'localhost';              // Your database host
$dbname = 'iapt_portal';          // Your database name
$username = 'your_username';      // Your database username
$password = 'your_password';      // Your database password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
