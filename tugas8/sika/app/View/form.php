<form method="post" class="card"><h1><?= $id === '' ? 'Tambah' : 'Ubah' ?> <?= e($d['title']) ?></h1>
<?php if ($errors): ?><ul class="err" role="alert"><?php foreach ($errors as $x): ?><li><?= e($x) ?></li><?php endforeach ?></ul><?php endif ?>
<?= Csrf::field() ?>
<?php foreach ($d['fields'] as $k=>$f): $v = $old[$k] ?? ''; ?>
<label><?= e($f[0]) ?>
<?php if ($f[1] === 'select'): ?><select name="<?= $k ?>" required><option value="">Pilih</option>
<?php foreach ($options[$k] as $ov=>$ot): ?><option value="<?= e($ov) ?>" <?= (string)$ov === (string)$v ? 'selected' : '' ?>><?= e($ot) ?></option><?php endforeach ?></select>
<?php else: ?><input name="<?= $k ?>" type="<?= $f[1] ?>" value="<?= e($v) ?>" required <?= $f[1] === 'text' ? 'pattern="'.e($f[2]).'"' : '' ?> title="<?= e($f[3]) ?>" <?= $k === $d['pk'] && $id !== '' ? 'readonly' : '' ?>>
<small><?= e($f[3]) ?></small><?php endif ?></label>
<?php endforeach ?>
<button>Simpan</button> <a href="?r=list&m=<?= e($m) ?>">Batal</a></form>
