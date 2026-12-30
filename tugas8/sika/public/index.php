<?php
ini_set('display_errors','0');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
session_start();
foreach (['Core/core','Model/Model','Ctrl/Ctrl'] as $f) require __DIR__."/../app/$f.php";
set_exception_handler(function ($ex) { error_log((string)$ex); stop(500,'Terjadi kesalahan pada server.'); });

$r = input($_GET,'r') ?: 'home';
$m = input($_GET,'m');
if (!in_array($r, ['login','logout','home','list','form','delete','me','mykrs','foto'], true)) stop(404,'Route tidak ditemukan.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') Csrf::verify();
if (in_array($r, ['logout','delete'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') stop(405,'Gunakan POST.');
if ($r === 'login') { Ctrl::login(); exit; }
if (!Auth::user()) go('?r=login');
if ($r === 'logout') { Auth::logout(); go('?r=login'); }
if ($r === 'home') { Ctrl::home(); exit; }
if (in_array($r, ['me','mykrs','foto'], true)) {
    if (!Auth::is('mahasiswa')) stop(403,'Akses ditolak.');
    Ctrl::$r(); exit;
}

$d = Model::defs()[$m] ?? stop(404,'Modul tidak ditemukan.');
$allowed = $r === 'list' ? (Auth::is('admin') || (Auth::is('dosen')) || (Auth::is('mahasiswa') && $m === 'mk')) : Auth::is('admin');
if (!$allowed) stop(403,'Akses ditolak.');
if ($m === 'mhs') {
    require __DIR__.'/../app/Model/MahasiswaModel.php';
    require __DIR__.'/../app/Ctrl/MahasiswaController.php';
    $c = new MahasiswaController(new MahasiswaModel(db()));
    $id = input($_GET,'id');
    match ($r) {
        'list' => $c->index(),
        'form' => $id === '' ? $c->create() : $c->edit($id),
        'delete' => $c->delete(input($_POST,'id')),
    };
    exit;
}
Ctrl::$r($m, $d);
