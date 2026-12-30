<?php
// Dipanggil setelah bootstrap dan variabel $values, $errors, $prodi tersedia.
?>
<?php render_errors($errors); ?>
<form class="panel form-panel" method="post" action="<?= e($formAction) ?>">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <?php if (!$isCreate): ?>
    <div class="field"><label>NIM</label><input type="text" value="<?= e($values['nim']) ?>" disabled>
      <small>NIM Tidak Dapat Di Ubah.</small></div>
  <?php else: ?>
    <div class="field"><label for="nim">NIM</label><input id="nim" name="nim" type="text" minlength="8" maxlength="20" pattern="[0-9]{8,20}" required value="<?= e($values['nim']) ?>"><small>8-20 digit angka.</small></div>
  <?php endif; ?>
  <div class="field"><label for="nama">Nama Lengkap</label><input id="nama" name="nama" type="text" minlength="3" maxlength="100" required value="<?= e($values['nama']) ?>"></div>
  <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="120" required value="<?= e($values['email']) ?>"></div>
  <div class="field"><label for="angkatan">Angkatan</label><input id="angkatan" name="angkatan" type="number" min="2000" max="2100" required value="<?= e($values['angkatan']) ?>"></div>
  <div class="field"><label for="id_prodi">Program Studi</label>
    <select id="id_prodi" name="id_prodi" required>
      <option value="">-- Pilih Program Studi --</option>
      <?php foreach ($prodi as $p): ?>
        <option value="<?= e((string)$p['id_prodi']) ?>" <?= (string)$values['id_prodi'] === (string)$p['id_prodi'] ? 'selected' : '' ?>>
          <?= e($p['kode_prodi'] . ' - ' . $p['nama_prodi']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-actions"><button class="button primary" type="submit"><?= $isCreate ? 'Simpan Data' : 'Simpan Perubahan' ?></button><a class="button secondary" href="index.php">Kembali</a></div>
</form>
