<?php
// Front controller: satu-satunya pintu masuk aplikasi.
ini_set('display_errors', '0');

require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/MahasiswaModel.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';

try {
    $config = require __DIR__ . '/../config/config.php';
    $db = new Database($config);
    $controller = new MahasiswaController(new MahasiswaModel($db->pdo()));

    $action = $_GET['action'] ?? 'index';

    switch ($action) {          // allow-list
        case 'index':  $controller->index();  break;
        case 'create': $controller->create(); break;
        case 'edit':   $controller->edit();   break;
        case 'delete': $controller->delete(); break;
        default:
            http_response_code(404);
            echo 'Halaman tidak ditemukan.';
    }
} catch (Throwable $ex) {
    // Detail hanya ke log server; pengguna menerima pesan umum.
    error_log($ex->getMessage());
    http_response_code(500);
    echo 'Terjadi kesalahan pada server. Silakan coba lagi.';
}
