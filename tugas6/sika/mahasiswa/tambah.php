<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

$values = ['nim'=>'','nama'=>'','email'=>'','angkatan'=>'','id_prodi'=>''];
$errors = [];
$prodi = prodi_options($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$values, $errors] = validate_mahasiswa($_POST, $pdo, true);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi)
             VALUES (:nim, :nama, :email, :angkatan, :id_prodi)'
        );
        try {
            $stmt->execute([
                'nim'=>$values['nim'], 'nama'=>$values['nama'], 'email'=>$values['email'],
                'angkatan'=>(int)$values['angkatan'], 'id_prodi'=>(int)$values['id_prodi']
            ]);
            flash_set('success', 'Data mahasiswa berhasil ditambahkan.');
            header('Location: index.php?status=tambah', true, 303);
            exit;
        } catch (PDOException $exception) {
            error_log('[SIKA CREATE] ' . $exception->getMessage());
            $errors[] = $exception->getCode() === '23000'
                ? 'NIM atau email sudah digunakan. Gunakan nilai yang berbeda.'
                : 'Data gagal disimpan. Periksa koneksi dan konfigurasi database.';
        }
    }
}
$isCreate = true;
$formAction = 'tambah.php';
render_header('Tambah Mahasiswa');
?>
<section class="page-heading"><div><p class="eyebrow">FORMULIR</p><h1>Tambah Mahasiswa</h1><p class="muted">Masukkan data yang diperlukan. Semua input akan divalidasi kembali di server.</p></div></section>
<?php require __DIR__ . '/form-fields.php'; ?>
<?php render_footer(); ?>
