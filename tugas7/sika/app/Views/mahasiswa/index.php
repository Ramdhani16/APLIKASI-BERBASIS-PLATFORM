<?php $title = 'Data Mahasiswa'; require __DIR__ . '/_header.php'; ?>
<?php if ($message !== null): ?><p class="alert success"><?= e($message) ?></p><?php endif; ?>
<a class="button" href="index.php?action=create">Tambah Mahasiswa</a>
<div class="table-wrapper">
<table>
    <thead><tr><th>NIM</th><th>Nama</th><th>Email</th><th>Angkatan</th><th>Prodi</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($mahasiswa as $m): ?>
        <tr>
            <td><?= e($m['nim']) ?></td>
            <td><?= e($m['nama']) ?></td>
            <td><?= e($m['email']) ?></td>
            <td><?= e((string) $m['angkatan']) ?></td>
            <td><?= e($m['nama_prodi']) ?></td>
            <td>
                <a href="index.php?action=edit&amp;nim=<?= urlencode($m['nim']) ?>">Edit</a>
                <form action="index.php?action=delete" method="post" onsubmit="return confirm('Hapus data ini beserta KRS-nya?')">
                    <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$mahasiswa): ?><tr><td colspan="6">Belum ada data mahasiswa.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
</main>
</body>
</html>
