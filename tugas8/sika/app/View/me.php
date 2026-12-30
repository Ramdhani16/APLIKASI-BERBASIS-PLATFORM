<h1>Profil Mahasiswa</h1>
<div class="profil">
<figure><?php if ($adaFoto): ?><img src="?r=foto" alt="Foto <?= e($p['nama']) ?>"><?php else: ?><div class="tanpa-foto">Belum ada foto</div><?php endif ?>
<figcaption><?= e($p['nama']) ?></figcaption></figure>
<div><h2>Identitas Mahasiswa</h2>
<p><b>NIM:</b> <?= e($p['nim']) ?></p><p><b>Program Studi:</b> <?= e($p['nama_prodi']) ?></p><p><b>Angkatan:</b> <?= e($p['angkatan']) ?></p></div>
</div>
<h2>Informasi Akademik</h2>
<div class="wrap"><table class="info"><caption>Status Akademik Mahasiswa</caption>
<tr><th scope="row">Program Studi</th><td><?= e($p['nama_prodi']) ?></td></tr>
<tr><th scope="row">Angkatan</th><td><?= e($p['angkatan']) ?></td></tr>
<tr><th scope="row">Email</th><td><?= e($p['email']) ?></td></tr></table></div>
