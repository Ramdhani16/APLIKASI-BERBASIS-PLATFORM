<?php
require_once __DIR__ . '/config/bootstrap.php';

$jumlahMahasiswa = $pdo->query(
    "SELECT COUNT(*) FROM mahasiswa"
)->fetchColumn();

$jumlahProdi = $pdo->query(
    "SELECT COUNT(*) FROM prodi"
)->fetchColumn();

$jumlahMatkul = $pdo->query(
    "SELECT COUNT(*) FROM mata_kuliah"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <h2>SIKA</h2>
        <span>Sistem Informasi Akademik</span>
    </div>
</header>

<nav class="nav">
    <div class="container">
        <a href="index.php">Dashboard</a>
        <a href="mahasiswa/index.php">Data Mahasiswa</a>
        <a href="mahasiswa/tambah.php">Tambah Mahasiswa</a>
    </div>
</nav>

<main class="container">

    <section class="page-heading">
        <div>
            <p class="eyebrow">HALAMAN UTAMA</p>
            <h1>Dashboard SIKA</h1>
            <p class="muted">
                Selamat datang di Sistem Informasi Akademik.
            </p>
        </div>
    </section>

    <section class="dashboard-grid">

        <div class="panel">
            <h3>Total Mahasiswa</h3>
            <h1><?= (int)$jumlahMahasiswa ?></h1>
            <a href="mahasiswa/index.php">Lihat Mahasiswa →</a>
        </div>

        <div class="panel">
            <h3>Program Studi</h3>
            <h1><?= (int)$jumlahProdi ?></h1>
        </div>

        <div class="panel">
            <h3>Mata Kuliah</h3>
            <h1><?= (int)$jumlahMatkul ?></h1>
        </div>

    </section>

    <section class="panel" style="margin-top:20px">
        <h2>Menu Utama</h2>

        <p>
            <a class="button primary"
               href="mahasiswa/index.php">
               Kelola Data Mahasiswa
            </a>
        </p>

        <p>
            <a class="button secondary"
               href="mahasiswa/tambah.php">
               Tambah Mahasiswa
            </a>
        </p>
    </section>

</main>

<footer class="site-footer">
    <div class="container">
        SIKA - Sistem Informasi Akademik
    </div>
</footer>

</body>
</html>