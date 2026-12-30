<h1>KRS Saya</h1><p><?= e($p['nama']) ?> (<?= e($p['nim']) ?>). Total <?= array_sum(array_column($rows,'sks')) ?> SKS.</p>
<?php $msg = ['simpan'=>'Mata kuliah ditambahkan.','hapus'=>'Mata kuliah dibatalkan.'][input($_GET,'ok')] ?? null;
if ($msg && !$errors): ?><p class="note" role="status"><?= e($msg) ?></p><?php endif ?>
<?php if ($errors): ?><ul class="err" role="alert"><?php foreach ($errors as $x): ?><li><?= e($x) ?></li><?php endforeach ?></ul><?php endif ?>
<?php if ($rows): ?><div class="wrap"><table><tr><th>Mata kuliah</th><th>SKS</th><th>Tahun akademik</th><th>Semester</th><th>Aksi</th></tr>
<?php foreach ($rows as $k): ?><tr><td><?= e($k['nama_mk']) ?></td><td><?= e($k['sks']) ?></td><td><?= e($k['tahun_akademik']) ?></td><td><?= e($k['semester_ambil']) ?></td>
<td class="aksi"><form method="post" action="?r=mykrs" data-confirm="Batalkan mata kuliah ini?"><?= Csrf::field() ?><input type="hidden" name="hapus" value="<?= e($k['id_krs']) ?>"><button>Batalkan</button></form></td></tr><?php endforeach ?></table></div>
<?php else: ?><p>Belum ada mata kuliah. Ambil lewat form di bawah ini.</p><?php endif ?>
<form method="post" action="?r=mykrs" class="card"><h2>Ambil mata kuliah</h2><?= Csrf::field() ?>
<label>Mata kuliah <select name="kode_mk" required><option value="">Pilih</option>
<?php foreach ($mk as $kode=>$nama): ?><option value="<?= e($kode) ?>"><?= e($nama) ?></option><?php endforeach ?></select></label>
<label>Tahun akademik <input name="tahun_akademik" value="2026/2027" pattern="20\d\d/20\d\d" required></label>
<label>Semester <select name="semester_ambil" required><option>Ganjil</option><option>Genap</option></select></label>
<button>Ambil mata kuliah</button></form>
