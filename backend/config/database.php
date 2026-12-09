<?php
// Koneksi database MariaDB menggunakan PDO

$host = 'localhost';
$port = '3306';
$dbname = 'db_kantingo';
$username = 'root';
$password = '';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // Samakan zona waktu MariaDB dengan PHP (WIB / Asia/Jakarta)
    $pdo->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
    // Hentikan eksekusi jika koneksi ke database gagal
    die('Koneksi database gagal.');
}
