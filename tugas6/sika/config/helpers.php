<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';
    if (!is_string($submitted) || !is_string($stored) ||
        $stored === '' || !hash_equals($stored, $submitted)) {
        http_response_code(419);
        exit('Permintaan tidak dapat diverifikasi. Muat ulang halaman dan coba kembali.');
    }
}

function prodi_options(PDO $pdo): array
{
    return $pdo->query('SELECT id_prodi, kode_prodi, nama_prodi FROM prodi ORDER BY nama_prodi')
               ->fetchAll();
}

function validate_mahasiswa(array $input, PDO $pdo, bool $checkNim = true): array
{
    $values = [
        'nim'      => trim((string)($input['nim'] ?? '')),
        'nama'     => trim((string)($input['nama'] ?? '')),
        'email'    => trim((string)($input['email'] ?? '')),
        'angkatan' => trim((string)($input['angkatan'] ?? '')),
        'id_prodi' => trim((string)($input['id_prodi'] ?? '')),
    ];
    $errors = [];

    if ($checkNim && !preg_match('/^[0-9]{8,20}$/', $values['nim'])) {
        $errors[] = 'NIM wajib diisi dengan 8 sampai 20 digit angka.';
    }
    $namaLength = function_exists('mb_strlen')
        ? mb_strlen($values['nama'], 'UTF-8')
        : strlen($values['nama']);
    if ($values['nama'] === '' || $namaLength < 3 || $namaLength > 100) {
        $errors[] = 'Nama wajib diisi, minimal 3 dan maksimal 100 karakter.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) ||
        strlen($values['email']) > 120) {
        $errors[] = 'Format email tidak valid atau terlalu panjang.';
    }
    $year = filter_var($values['angkatan'], FILTER_VALIDATE_INT);
    if ($year === false || $year < 2000 || $year > 2100) {
        $errors[] = 'Angkatan harus berupa tahun antara 2000 dan 2100.';
    }
    $prodiId = filter_var($values['id_prodi'], FILTER_VALIDATE_INT);
    if ($prodiId === false || $prodiId < 1) {
        $errors[] = 'Program studi harus dipilih.';
    } else {
        $check = $pdo->prepare('SELECT 1 FROM prodi WHERE id_prodi = :id');
        $check->execute(['id' => $prodiId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Program studi yang dipilih tidak tersedia.';
        }
    }

    return [$values, $errors];
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function render_errors(array $errors): void
{
    if (!$errors) {
        return;
    }
    echo '<div class="alert error" role="alert"><strong>Periksa kembali data:</strong><ul>';
    foreach ($errors as $error) {
        echo '<li>' . e((string)$error) . '</li>';
    }
    echo '</ul></div>';
}

function render_header(string $title): void
{
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' - SIKA</title>';
    echo '<link rel="stylesheet" href="../assets/css/style.css"></head><body>';
    echo '<header class="site-header"><div class="container"><a class="brand" href="index.php">SIKA</a>';
    echo '<span>Sistem Informasi Akademik</span></div></header>';
   echo '<nav class="nav"><div class="container">';

echo '<a href="../index.php">Dashboard</a>';

echo '<a href="index.php">Data Mahasiswa</a>';

echo '<a href="tambah.php">Tambah Mahasiswa</a>';

echo '</div></nav><main class="container">';
}

function render_footer(): void
{
    echo '</main><footer class="site-footer"><div class="container">';
    echo '<p>SIKA - Praktikum Aplikasi Berbasis Platform</p>';
    echo '</div></footer></body></html>';
}
