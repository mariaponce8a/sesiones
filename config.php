<?php
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => true, // SOLO en HTTPS
    'cookie_samesite' => 'Strict'
]);

$host = 'localhost';
$db   = 'auth_system';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (PDOException $e) {
    die("Error DB: " . $e->getMessage());
}
?>