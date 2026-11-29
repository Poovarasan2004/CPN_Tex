<?php
$host = 'localhost';
$dbname = 'cp_n_textile';
$dbuser = 'root';
$dbpass = ''; // XAMPP default. Change this if your MySQL has a password.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and import database.sql.');
}
if (session_status() === PHP_SESSION_NONE) session_start();
