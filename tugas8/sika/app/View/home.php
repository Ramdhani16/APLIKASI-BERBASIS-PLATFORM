<p class="label-atas">HALAMAN UTAMA</p><h1 class="besar">Dashboard SIKA</h1>
<p class="sapa">Selamat datang di Sistem Informasi Akademik, <?= e(Auth::user()['username']) ?>.</p>
<?php
if (Auth::is('mahasiswa')) {
    $kartu = [['Mata Kuliah',$counts['Mata Kuliah'],'?r=list&m=mk','Lihat Mata Kuliah']];
    $tombol = ['?r=mykrs'=>'Isi KRS Saya', '?r=me'=>'Lihat Profil'];
} else {
    $kartu = [['Total Mahasiswa',$counts['Mahasiswa'],'?r=list&m=mhs','Lihat Mahasiswa'], ['Total Dosen',$counts['Dosen'],'?r=list&m=dosen','Lihat Dosen'],
        ['Mata Kuliah',$counts['Mata Kuliah'],'?r=list&m=mk','Lihat Mata Kuliah'], ['Data KRS',$counts['KRS'],'?r=list&m=krs','Lihat KRS']];
    $tombol = Auth::is('admin') ? ['?r=list&m=mhs'=>'Kelola Data Mahasiswa', '?r=form&m=mhs'=>'Tambah Mahasiswa', '?r=list&m=krs'=>'Kelola KRS']
        : ['?r=list&m=mhs'=>'Lihat Data Mahasiswa', '?r=list&m=krs'=>'Lihat KRS'];
}
?>
<div class="ringkas"><?php foreach ($kartu as [$judul,$jumlah,$url,$teks]): ?>
<section><h2><?= e($judul) ?></h2><b><?= e($jumlah) ?></b><a href="<?= e($url) ?>"><?= e($teks) ?> &rarr;</a></section>
<?php endforeach ?></div>
<section class="panel"><h2>Menu Utama</h2><div>
<?php foreach ($tombol as $url=>$teks): ?><a href="<?= e($url) ?>"><?= e($teks) ?></a><?php endforeach ?></div></section>
