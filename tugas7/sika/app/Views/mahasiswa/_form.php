<?php foreach ($errors as $error): ?><p class="alert error"><?= e($error) ?></p><?php endforeach; ?>
<form class="data" method="post" novalidate>
    <?php if ($isEdit): ?>
        <p><strong>NIM:</strong> <?= e($data['nim']) ?></p>
    <?php else: ?>
        <label for="nim">NIM</label>
        <input id="nim" name="nim" maxlength="20" required value="<?= e($data['nim']) ?>">
    <?php endif; ?>
    <label for="nama">Nama</label>
    <input id="nama" name="nama" minlength="3" maxlength="100" required value="<?= e($data['nama']) ?>">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="120" required value="<?= e($data['email']) ?>">
    <label for="angkatan">Angkatan</label>
    <input type="number" id="angkatan" name="angkatan" min="2000" max="2100" required value="<?= e((string) $data['angkatan']) ?>">
    <label for="id_prodi">Program Studi</label>
    <select id="id_prodi" name="id_prodi" required>
        <option value="">-- Pilih --</option>
        <?php foreach ($prodi as $p): ?>
            <option value="<?= e((string) $p['id_prodi']) ?>"<?= (string) $p['id_prodi'] === (string) $data['id_prodi'] ? ' selected' : '' ?>><?= e($p['nama_prodi']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Simpan</button> <a href="index.php">Batal</a>
</form>
</main>
</body>
</html>
