<?php
// Pengujian OOP-01 s.d. OOP-06. Semua data fiktif.
require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

header('Content-Type: text/plain; charset=UTF-8');

$mhs1 = new Mahasiswa('24010001', 'Ayu Lestari', 'ayu@sika.test', 2024);
$mhs2 = new Mahasiswa('23020007', 'Bima Pratama', 'bima@sika.test', 2023);
$dsn1 = new Dosen('0011223344', 'Dewi Anggraini', 'dewi@sika.test');
$dsn2 = new Dosen('0055667788', 'Rahmat Hidayat', 'rahmat@sika.test');

echo "OOP-01 Dua object Mahasiswa, state berbeda\n";
foreach ([$mhs1, $mhs2] as $m) {
    echo '  ', $m->getNim(), ' | ', $m->getNama(), ' | ', $m->getAngkatan(), "\n";
}

echo "\nOOP-02 Dua object Dosen, state berbeda\n";
foreach ([$dsn1, $dsn2] as $d) {
    echo '  ', $d->getNidn(), ' | ', $d->getNama(), "\n";
}

echo "\nOOP-03 Method parent dipakai subclass\n";
echo '  Mahasiswa->getEmail() : ', $mhs1->getEmail(), "\n";
echo '  Dosen->getEmail()     : ', $dsn1->getEmail(), "\n";

echo "\nOOP-04 Override labelIdentitas() sesuai class\n";
foreach ([$mhs1, $mhs2, $dsn1, $dsn2] as $orang) {
    echo '  ', $orang::class, ': ', $orang->kontak(), "\n";
}

echo "\nOOP-05 Property non-public tidak dapat diakses dari luar\n";
foreach (['nim', 'nama'] as $property) {
    $terlihat = array_key_exists($property, get_object_vars($mhs1));
    echo "  \$mhs1->$property terlihat dari luar: ", $terlihat ? 'YA' : 'TIDAK', "\n";
}

echo "\nOOP-06 Constructor subclass mengisi data parent dan child\n";
$baru = new Mahasiswa('25010009', 'Citra Ayu', 'citra@sika.test', 2025);
echo '  parent: ', $baru->getNama(), ', ', $baru->getEmail(), "\n";
echo '  child : ', $baru->getNim(), ', ', $baru->getAngkatan(), "\n";
