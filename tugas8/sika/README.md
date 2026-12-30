# SIKA - Sistem Informasi Akademik
PHP 8.1+, MariaDB, HTML, CSS, JavaScript.

## Struktur
`app/` (Core, Ctrl, Model, View, Entities), `public/` (web root), `config/`, `database/`, `sql/`, `tools/`, `storage/foto/`, `docs/`.

## Instalasi
1. Sebagai root di phpMyAdmin, buat database kosong `sika_demo`.
2. Impor berurutan: `database/sika.sql`, `sql/final.sql`, `sql/auth.sql`.
3. Jalankan (ganti password):
   ```sql
   CREATE USER IF NOT EXISTS 'sika_app'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD';
   GRANT SELECT, INSERT, UPDATE, DELETE ON sika_demo.* TO 'sika_app'@'localhost';
   ```
4. Salin `config/config.example.php` ke `config/config.php`, isi `dbname=sika_demo` dan password.
5. Buat akun (password diketik saat diminta):
   ```
   php tools/make-user.php admin admin
   php tools/make-user.php dosen1 dosen 0800000001
   php tools/make-user.php demo1 mahasiswa TI99000001
   ```
6. `php -S localhost:8000 -t public`, lalu buka http://localhost:8000.

Di XAMPP Windows, ganti `php` dengan `C:\xampp\php\php.exe`.

Foto profil (opsional): `storage/foto/<NIM>.jpg`, tidak ikut ke Git.

Hak akses: `docs/03-security/auth.md`. Uji: `docs/04-testing/system-test.md`. Keterbatasan: `docs/05-deployment/maintenance-backlog.md`.
