<?php
require_once __DIR__ . "/env.php";

$dbHost = env("DB_HOST", "localhost");
$dbPort = env("DB_PORT", "3306");
$dbName = env("DB_NAME");
$dbUser = env("DB_USER");
$dbPass = env("DB_PASS", "");

if ($dbName === null || $dbUser === null) {
    throw new RuntimeException("Konfigurasi database belum diatur. Salin .env.example menjadi .env lalu isi nilainya.");
}

$pdo = new PDO(
    "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
    $dbUser,
    $dbPass,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
