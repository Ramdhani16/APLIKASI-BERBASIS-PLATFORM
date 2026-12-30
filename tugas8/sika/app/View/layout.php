<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIKA</title><link rel="stylesheet" href="style.css"><script src="app.js" defer></script></head><body>
<?php if ($u = Auth::user()): ?>
<header class="judul"><div class="isi"><strong>SIKA</strong><span>Sistem Informasi Akademik</span></div></header>
<nav><div class="isi">
<a href="?r=home">Dashboard</a>
<?php $menu = Auth::is('mahasiswa') ? ['mk'=>'Mata Kuliah'] : ['mhs'=>'Mahasiswa','dosen'=>'Dosen','mk'=>'Mata Kuliah','krs'=>'KRS'];
foreach ($menu as $k=>$t): ?><a href="?r=list&m=<?= $k ?>"><?= $t ?></a><?php endforeach ?>
<?php if (Auth::is('mahasiswa')): ?><a href="?r=me">Profil Mahasiswa</a><a href="?r=mykrs">KRS Saya</a><?php endif ?>
<form method="post" action="?r=logout"><?= Csrf::field() ?><button>Keluar (<?= e($u['username']) ?>)</button></form></div></nav>
<?php endif ?>
<main><?php require __DIR__."/$view.php"; ?></main><footer>&copy; <?= date('Y') ?> SIKA</footer></body></html>
