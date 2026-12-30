# Backup Log - SIKA Bab 5

| Elemen | Catatan |
|---|---|
| Database sumber | `sika_db` |
| Nama file hasil ekspor | `sika.sql` |
| Lokasi file | `database/sika.sql` (script sumber) dan ganti/arsipkan dump hasil ekspor nyata di lokasi ini |
| Metode | phpMyAdmin -> database `sika_db` -> Export -> SQL |
| Tanggal export | Diisi setelah export nyata |
| Ukuran file | Diisi setelah export nyata |
| Database uji restore | `sika_restore_test` |
| Hasil import | PENDING |
| Query verifikasi | `SHOW TABLES;`, `SELECT COUNT(*) FROM mahasiswa;`, JOIN mahasiswa-prodi |
| Status | PENDING sampai restore berhasil dibuktikan |

## Prosedur restore
1. Buat database kosong bernama `sika_restore_test`.
2. Pilih database uji tersebut di phpMyAdmin, kemudian gunakan tab Import untuk mengimpor hasil export SQL.
3. Jika dump mengandung perintah `USE sika_db`, sesuaikan salinan dump untuk menunjuk ke database uji atau gunakan pengaturan import yang sesuai. Jangan mengimpor ke database asli saat menguji restore.
4. Jalankan:

```sql
USE sika_restore_test;
SHOW TABLES;
SELECT COUNT(*) AS jumlah_mahasiswa FROM mahasiswa;
SELECT m.nim, m.nama, p.nama_prodi
FROM mahasiswa AS m
JOIN prodi AS p ON m.id_prodi = p.id_prodi;
```
5. Isi tanggal, nama file, hasil import, jumlah baris, dan status PASS/FAIL berdasarkan hasil sebenarnya.
