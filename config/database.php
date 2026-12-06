<?php
/**
 * KONFIGURASI KONEKSI DATABASE - MEDTRACK (MENDUKUNG LOKAL & CLOUD HOSTING)
 * Lokasi File: medtrack/config/database.php
 */

// Otomatis membaca Environment Variables dari Hosting (Railway/Render/dll),
// atau menggunakan pengaturan default XAMPP / Laragon jika dijalankan di localhost.
$DB_HOST    = getenv('DB_HOST')     ?: (getenv('MYSQLHOST')     ?: '127.0.0.1');
$DB_PORT    = getenv('DB_PORT')     ?: (getenv('MYSQLPORT')     ?: '3306');
$DB_NAME    = getenv('DB_NAME')     ?: (getenv('MYSQLDATABASE') ?: 'medtrack_db');
$DB_USER    = getenv('DB_USER')     ?: (getenv('MYSQLUSER')     ?: 'root');
$DB_PASS    = getenv('DB_PASS')     !== false ? getenv('DB_PASS') : (getenv('MYSQLPASSWORD') ?: '');
$DB_CHARSET = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset={$DB_CHARSET}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => 'error',
        'message' => 'Koneksi database gagal: ' . $e->getMessage()
    ]);
    exit;
}