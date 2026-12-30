<h1><?= e($title) ?></h1>
<?php $msg = ['simpan'=>'Data tersimpan.','hapus'=>'Data dihapus.','gagal'=>'Gagal dihapus: data masih dipakai.'][input($_GET,'ok')] ?? null;
if ($msg): ?><p class="note" role="status"><?= e($msg) ?></p><?php endif ?>
<div class="bar"><input type="search" id="cari" placeholder="Cari di tabel" aria-label="Cari">
<?php if ($admin): ?><a class="btn" href="?r=form&m=<?= e($m) ?>">Tambah <?= e($title) ?></a><?php endif ?></div>
<div class="wrap"><table><thead><tr><?php foreach ($labels as $l): ?><th><?= e($l) ?></th><?php endforeach ?><?php if ($admin): ?><th>Aksi</th><?php endif ?></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><?php foreach ($labels as $k=>$l): ?><td><?= e($row[$k]) ?></td><?php endforeach ?>
<?php if ($admin): ?><td class="aksi">
<?php if ($m !== 'krs'): ?><a href="?r=form&m=<?= e($m) ?>&id=<?= e(urlencode((string)$row[$pk])) ?>">Ubah</a><?php endif ?>
<form method="post" action="?r=delete&m=<?= e($m) ?>" data-confirm="Hapus data ini? Data terkait (KRS, akun) dapat ikut terhapus."><?= Csrf::field() ?><input type="hidden" name="id" value="<?= e($row[$pk]) ?>"><button class="danger">Hapus</button></form>
</td><?php endif ?></tr><?php endforeach ?></tbody></table></div>
<p id="kosong" <?= $rows ? 'hidden' : '' ?>>Tidak ada data yang cocok.</p>
