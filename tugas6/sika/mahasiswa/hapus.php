<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method tidak diizinkan. Penghapusan hanya menerima POST.');
}

verify_csrf();
$nim = trim((string)($_POST['nim'] ?? ''));
if (!preg_match('/^[0-9]{8,20}$/', $nim)) {
    http_response_code(400);
    exit('NIM tidak valid.');
}

try {
    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE nim = :nim');
    $stmt->execute(['nim' => $nim]);
    if ($stmt->rowCount() > 0) {
        // Schema Bab 5 memakai ON DELETE CASCADE pada KRS -> mahasiswa.
        flash_set('success', 'Data mahasiswa berhasil dihapus. Periksa dampak penghapusan KRS terkait.');
    } else {
        flash_set('error', 'Data mahasiswa tidak ditemukan atau sudah dihapus.');
    }
} catch (PDOException $exception) {
    error_log('[SIKA DELETE] ' . $exception->getMessage());
    flash_set('error', 'Data gagal dihapus. Periksa relasi database.');
}

header('Location: index.php?status=hapus', true, 303);
exit;
