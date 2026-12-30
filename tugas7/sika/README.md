# SIKA - Bab 7 (OOP dan MVC)

Kebutuhan: PHP 8.1 atau lebih baru dengan pdo_mysql dan mbstring, serta MariaDB.

## Instalasi
1. Impor `database/sika.sql` sebagai administrator. **Perhatian:** script menghapus lalu membuat ulang tabel di `sika_db`. Lewati bila sudah punya database Bab 5 yang ingin dipertahankan.
2. Ganti password di `database/akun_aplikasi.example.sql`, lalu jalankan (jangan commit versi yang berisi password).
3. Salin `config/config.example.php` menjadi `config/config.php` dan isi password yang sama.
4. Jalankan dari folder proyek: `php -S localhost:8000 -t public`

Di XAMPP, buka `http://localhost/sika/public/` hanya untuk latihan lokal; idealnya web root diarahkan ke `public/`.

## Route
| URL | Fungsi |
|---|---|
| index.php?action=index | Daftar mahasiswa |
| index.php?action=create | Tambah |
| index.php?action=edit&nim=24010001 | Edit |
| index.php?action=delete | Hapus (POST saja) |

## Arsitektur
Browser -> public/index.php (Router) -> MahasiswaController -> MahasiswaModel -> MariaDB. Controller kemudian memilih View atau redirect.

```
app/Core          Database.php, helpers.php
app/Entities      CivitasAkademika.php, Mahasiswa.php, Dosen.php
app/Controllers   MahasiswaController.php
app/Models        MahasiswaModel.php
app/Views         mahasiswa/
config            config.example.php (config.php hanya lokal)
public            index.php, oop-test.php, assets/
database          sika.sql, akun_aplikasi.example.sql
docs              dokumentasi dan bukti pengujian
```

## Keterbatasan
Belum ada CSRF, autentikasi, dan otorisasi (masuk Bab 8). CRUD hanya untuk mahasiswa.

## Pengujian OOP
`php public/oop-test.php` atau buka `http://localhost:8000/oop-test.php`.

## Dokumentasi
| Isi | File |
|---|---|
| Audit CRUD Bab 6 | docs/02-design/audit-crud-bab6.md |
| Class diagram | docs/02-design/class-diagram.png |
| Class Responsibility Matrix | docs/02-design/class-responsibility.md |
| Alur request MVC | docs/02-design/mvc-request-trace.md |
| Keputusan arsitektur | docs/02-design/adr-mvc-manual.md |
| Security Responsibility Matrix | docs/03-security/security-responsibility.md |
| Catatan konfigurasi | docs/03-security/configuration-note.md |
| Regression test | docs/04-testing/regression-test.md |
| Defect log | docs/04-testing/defect-log.md |
| Daftar screenshot | docs/04-testing/evidence/README.md |
| Latihan, studi kasus, refleksi | docs/05-latihan/latihan-dan-refleksi.md |
