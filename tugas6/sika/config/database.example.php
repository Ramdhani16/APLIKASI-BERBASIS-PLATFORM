<?php
declare(strict_types=1);

/*
 * Konfigurasi lokal SIKA.
 * File ini diabaikan Git melalui .gitignore.
 * Isi DB_PASS dengan password akun sika_app yang dibuat pada Bab 5.
 * Jangan mengunggah password asli ke GitHub.
 */
$host = '127.0.0.1';
$db   = 'sika_db';
$user = 'sika_app';
$pass = 'GANTI_DENGAN_PASSWORD_LOKAL';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $exception) {
    // Detail hanya masuk log server, bukan ke browser.
    error_log('[SIKA DB] ' . $exception->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa layanan MariaDB dan konfigurasi lokal.');
}
