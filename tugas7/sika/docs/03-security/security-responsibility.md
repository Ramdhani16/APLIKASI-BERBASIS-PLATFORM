# Security Responsibility Matrix

| Kontrol | Lapisan | Cara verifikasi | Status |
|---|---|---|---|
| Action allow-list | Router | ?action=acak menghasilkan 404 | PASS (REG-11) |
| HTTP method check | Controller delete() | GET ke delete menghasilkan 405 | PASS (REG-09) |
| Server validation | Controller | Email invalid, angkatan di luar rentang | PASS (REG-03, EXT-01) |
| Prepared statement | Model | Review kode dan teks mirip SQL | PASS (EXT-03) |
| Output encoding | View | Input script tampil sebagai teks | PASS (REG-10) |
| Secret hygiene | Config, .gitignore | git check-ignore dan pencarian password | PASS (REG-12) |
| Least privilege | Database | SHOW GRANTS; DROP ditolak | PASS |
| Error aman | Router | Database dimatikan: HTTP 500, pesan umum | PASS |

## SHOW GRANTS (password disamarkan)
```
GRANT USAGE ON *.* TO `sika_app`@`localhost` IDENTIFIED BY PASSWORD '***'
GRANT SELECT, INSERT, UPDATE, DELETE ON `sika_db`.* TO `sika_app`@`localhost`
```
Uji `DROP TABLE krs` dengan sika_app: `ERROR 1142 (42000): DROP command denied`.

## Security debt (untuk Bab 8)
- Belum ada proteksi CSRF. POST dan method check bukan pengganti CSRF token.
- Belum ada autentikasi dan otorisasi; siapa pun yang dapat membuka aplikasi dapat mengubah data. Jangan dipasang di server publik.
- oop-test.php berada di public/ sesuai struktur Tugas 7; hapus sebelum rilis.
- Format NIM belum dibatasi selain wajib dan maksimal 20 karakter (aturan antar-bab modul berbeda).
