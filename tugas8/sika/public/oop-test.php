<?php
require __DIR__.'/../app/Entities/Mahasiswa.php';
require __DIR__.'/../app/Entities/Dosen.php';
header('Content-Type: text/plain; charset=UTF-8');
foreach ([new Mahasiswa('TI99000001','Demo Satu','demo1@sika.test',2025), new Mahasiswa('TI99000002','Demo Dua','demo2@sika.test',2025),
    new Dosen('0800000001','Dosen Satu','d1@sika.test'), new Dosen('0800000002','Dosen Dua','d2@sika.test')] as $o)
    echo get_class($o), ': ', $o->labelIdentitas(), ' | ', $o->getEmail(), PHP_EOL;
