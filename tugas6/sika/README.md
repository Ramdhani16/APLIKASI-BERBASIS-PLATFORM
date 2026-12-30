# SIKA — Modul Praktikum Bab 6
## PHP Server-Side dan CRUD Aman dengan MariaDB

Proyek ini melanjutkan database `sika_db` dari Bab 5. Struktur dibuat prosedural sesuai modul (sebelum refactoring OOP/MVC Bab 7).

## Struktur
```text
sika/
├── assets/css/style.css
├── config/
│   ├── bootstrap.php
│   ├── database.example.php
│   ├── database.php              # lokal, diabaikan Git
│   └── helpers.php
├── database/
│   ├── sika.sql
│   └── create-app-user.sql
├── mahasiswa/
│   ├── index.php
│   ├── tambah.php
│   ├── edit.php
│   ├── hapus.php
│   └── form-fields.php
├── docs/
│   ├── 01-requirements/functional-requirements.md
│   ├── 03-security/secure-coding-checklist.md
│   ├── 03-security/risk-register.md
│   ├── 04-testing/crud-test-result.md
│   ├── 04-testing/defect-log.md
│   ├── laporan/laporan-modul-6.pdf
│   └── laporan/screenshot-bukti/
├── .gitignore
├── index.php
└── README.md
```

## Persyaratan perangkat lunak
- MariaDB aktif dan database `sika_db` Bab 5 tersedia.
- PHP 8.x disarankan, dengan ekstensi `PDO` dan `pdo_mysql` aktif.
- Browser modern.
- Web server Apache/Nginx atau PHP built-in server untuk praktikum lokal.

## Instalasi
1. Pastikan database Bab 5 `sika_db` dan tabel `prodi`, `mahasiswa`, `mata_kuliah`, `krs` tersedia.
2. Jika database belum tersedia, jalankan `database/sika.sql` sebagai administrator MariaDB. Script memakai `CREATE TABLE IF NOT EXISTS` dan `INSERT IGNORE`; tidak menghapus tabel.
3. Buat akun aplikasi dengan perintah pada `database/create-app-user.sql`. Ganti placeholder password dengan password laboratorium yang kuat. Jalankan sebagai administrator. Jangan menyimpan password pada repository.
4. Buka `config/database.php` yang disertakan di paket. Jika file belum ada, salin `config/database.example.php` menjadi `config/database.php`.
5. Sesuaikan host, username `sika_app`, dan password lokal di `config/database.php`. File tersebut sudah diabaikan Git oleh `.gitignore`.
6. Pastikan `php -m` menampilkan `PDO` dan `pdo_mysql`.
7. Untuk memeriksa koneksi, jalankan sementara `http://127.0.0.1:8000/config/test-connection.php`. Jika berhasil, ambil screenshot tanpa menampilkan password, lalu hapus `config/test-connection.php`.

## Menjalankan aplikasi
Buka terminal pada folder `sika`, lalu jalankan:
```bash
php -S 127.0.0.1:8000
```
Buka browser:
```text
http://127.0.0.1:8000/mahasiswa/index.php
```
Alternatif: letakkan folder `sika` pada document root Apache, lalu buka URL sesuai nama folder.

## Fitur yang tersedia
- READ mahasiswa dan nama program studi dengan JOIN.
- CREATE menggunakan POST, validasi server-side, prepared INSERT, serta Post/Redirect/Get.
- UPDATE menggunakan prepared SELECT dan prepared UPDATE. NIM tidak diubah.
- DELETE melalui POST, method check, CSRF token, prepared DELETE, serta redirect.
- Output encoding memakai `htmlspecialchars` melalui fungsi `e()`.
- Pesan error generik untuk pengguna; detail exception dicatat di server log.

## Uji penting
Lakukan seluruh skenario di `docs/04-testing/crud-test-result.md`. Pengujian markup/XSS dan SQL-like hanya pada aplikasi lokal ini. Jangan uji sistem pihak lain tanpa izin.

## Catatan keamanan
POST bukan pengganti autentikasi, otorisasi, atau CSRF protection. Proyek ini menambahkan token CSRF untuk form mutasi, tetapi tetap merupakan baseline praktikum lokal dan bukan aplikasi siap produksi. Penghapusan mahasiswa dapat menghapus KRS terkait karena relasi Bab 5 memakai `ON DELETE CASCADE`.

## Bukti praktikum
Simpan screenshot asli hasil aplikasi dan pengujian di `docs/laporan/screenshot-bukti/`. Jangan memasukkan screenshot yang menampilkan password database.
