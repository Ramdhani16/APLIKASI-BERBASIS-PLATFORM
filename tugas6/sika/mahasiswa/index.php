<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

$sql = 'SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi
        FROM mahasiswa AS m
        INNER JOIN prodi AS p ON p.id_prodi = m.id_prodi
        ORDER BY m.nim';
$mahasiswa = $pdo->query($sql)->fetchAll();
$flash = flash_get();
render_header('Data Mahasiswa');
?>
<section class="page-heading">
  <div><p class="eyebrow">DATA AKADEMIK</p><h1>Data Mahasiswa</h1>
  <p class="muted">Daftar mahasiswa yang tersimpan pada database SIKA.</p></div>
  <a class="button primary" href="tambah.php">+ Tambah Mahasiswa</a>
</section>
<?php if ($flash): ?>
  <div class="alert <?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
<section class="panel">
  <?php if (!$mahasiswa): ?>
    <div class="empty"><h2>Belum ada data mahasiswa</h2><p>Tambahkan data pertama melalui tombol di atas.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>NIM</th><th>Nama</th><th>Email</th><th>Angkatan</th><th>Program Studi</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($mahasiswa as $m): ?>
        <tr>
          <td><?= e($m['nim']) ?></td><td><?= e($m['nama']) ?></td>
          <td><?= e($m['email']) ?></td><td><?= e((string)$m['angkatan']) ?></td>
          <td><?= e($m['nama_prodi']) ?></td>
          <td class="actions">
            <a class="button small" href="edit.php?nim=<?= rawurlencode($m['nim']) ?>">Edit</a>
            <form method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus data uji mahasiswa ini? KRS terkait juga dapat terhapus.');">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
              <button class="button small danger" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</section>
<p class="note">Catatan: data dinamis dari database ditampilkan menggunakan output encoding.</p>
<?php render_footer(); ?>
