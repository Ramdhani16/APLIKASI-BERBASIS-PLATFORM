# Database Security Checklist - SIKA Bab 5

| No. | Kontrol | Penerapan | Bukti yang perlu dilampirkan | Status |
|---:|---|---|---|---|
| 1 | Data minimization | Menyimpan hanya NIM, nama, email, angkatan, prodi, mata kuliah, dan KRS | data-requirement.md | Rancangan tersedia |
| 2 | Primary key | Setiap tabel memiliki PK | DESCRIBE / SHOW CREATE TABLE | Perlu bukti eksekusi |
| 3 | Foreign key | Relasi mahasiswa-prodi dan KRS-mahasiswa/mata kuliah | DESCRIBE / uji FK | Perlu bukti eksekusi |
| 4 | UNIQUE | Kode prodi, email, kombinasi KRS | Uji duplicate | Perlu bukti eksekusi |
| 5 | NOT NULL | Kolom wajib ditetapkan NOT NULL | Uji NULL | Perlu bukti eksekusi |
| 6 | Least privilege | Akun `sika_app` hanya SELECT, INSERT, UPDATE, DELETE pada `sika_db` | SHOW GRANTS | Belum dijalankan |
| 7 | Credential hygiene | Password tidak disimpan pada HTML, JavaScript, laporan, atau GitHub | Pemeriksaan repository | Harus dipastikan pengguna |
| 8 | Safe mutation | UPDATE/DELETE menggunakan WHERE dan target diperiksa dengan SELECT | Screenshot sebelum-sesudah | Perlu bukti eksekusi |
| 9 | Transaction safety | Uji perubahan menggunakan START TRANSACTION dan ROLLBACK | Screenshot hasil rollback | Perlu bukti eksekusi |
| 10 | Backup and restore | Export .sql dan import ke database uji | Backup log dan query restore | Belum dijalankan |

## Catatan keamanan
Jangan menggunakan akun root sebagai akun aplikasi. Password nyata tidak boleh dimasukkan ke file yang dipublikasikan. File `create-app-user-template.sql` masih berisi placeholder password dan harus diedit secara lokal sebelum dijalankan; jangan pernah mengirim password kepada orang lain.
