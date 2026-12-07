<?php
date_default_timezone_set('Asia/Jakarta');

$host = '127.0.0.1';
$port = '5432';
$db   = 'umkm_mobile_db';
$user = 'postgres';
$pass = '12345678';

$dsn = "pgsql:host=$host;port=$port;dbname=$db";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Koneksi PostgreSQL gagal: ' . $e->getMessage());
}