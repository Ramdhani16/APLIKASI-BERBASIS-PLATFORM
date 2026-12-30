<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

$nim = trim((string)($_GET['nim'] ?? $_POST['nim'] ?? ''));
if (!preg_match('/^[0-9]{8,20}$/', $nim)) {
    http_response_code(400);
    exit('Parameter NIM tidak valid.');
}

$find = $pdo->prepare('SELECT nim, nama, email, angkatan, id_prodi FROM mahasiswa WHERE nim = :nim');
$find->execute(['nim' => $nim]);
$record = $find->fetch();
if (!$record) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}

$values = [
    'nim'=>$record['nim'], 'nama'=>$record['nama'], 'email'=>$record['email'],
    'angkatan'=>(string)$record['angkatan'], 'id_prodi'=>(string)$record['id_prodi']
];
$errors = [];
$prodi = prodi_options($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$posted, $errors] = validate_mahasiswa($_POST, $pdo, false);
    $values = array_merge($values, $posted);
    $values['nim'] = $nim; // NIM tidak boleh diubah melalui request.
    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE mahasiswa
             SET nama = :nama, email = :email, angkatan = :angkatan, id_prodi = :id_prodi
             WHERE nim = :nim'
        );
        try {
            $stmt->execute([
                'nama'=>$values['nama'], 'email'=>$values['email'],
                'angkatan'=>(int)$values['angkatan'], 'id_prodi'=>(int)$values['id_prodi'],
                'nim'=>$nim
            ]);
            flash_set('success', 'Data mahasiswa berhasil diperbarui.');
            header('Location: index.php?status=ubah', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log('[SIKA UPDATE] ' . $exception->getMessage());
            $errors[] = $exception->getCode() === '23000'
                ? 'Email sudah digunakan oleh mahasiswa lain.'
                : 'Perubahan data gagal disimpan.';
        }
    }
}
$isCreate = false;
$formAction = 'edit.php?nim=' . rawurlencode($nim);
render_header('Edit Mahasiswa');
?>
<section class="page-heading"><div><p class="eyebrow">FORMULIR</p><h1>Edit Mahasiswa</h1><p class="muted">Perbarui informasi mahasiswa. NIM menjadi identitas tetap.</p></div></section>
<?php require __DIR__ . '/form-fields.php'; ?>
<?php render_footer(); ?>
