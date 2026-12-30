<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../app/Core/core.php';
[$x, $u, $role, $ref] = $argv + [1=>'', 2=>'', 3=>null];
if ($u === '' || !in_array($role, ['admin','dosen','mahasiswa'], true) || ($role === 'mahasiswa' && !$ref))
    exit("Pakai: php tools/make-user.php <username> <admin|dosen|mahasiswa> [nim|nidn]\n");
echo 'Password (min. 8 karakter, terlihat saat diketik): ';
$p = rtrim((string)fgets(STDIN), "\r\n");
if (strlen($p) < 8) exit("Password terlalu pendek.\n");
q('INSERT INTO users (username,password_hash,role,nim,nidn) VALUES (:u,:p,:r,:nim,:nidn)', ['u'=>$u,'p'=>password_hash($p, PASSWORD_DEFAULT),
  'r'=>$role,'nim'=>$role==='mahasiswa'?$ref:null,'nidn'=>$role==='dosen'?$ref:null]);
echo "Akun $u dibuat.\n";
