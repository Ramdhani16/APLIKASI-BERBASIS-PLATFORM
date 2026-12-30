# 🎓 SIKA — Sistem Informasi Akademik

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.x-003545?logo=mariadb&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)

Kumpulan tugas mata kuliah **Aplikasi Berbasis Platform**. Satu studi kasus, SIKA, dibangun bertahap dari rancangan arsitektur sampai aplikasi web dengan login, hak akses, dan database.

| | |
|---|---|
| **Nama** | M. Asror Ramdhani |
| **NIM** | TI22250019 |
| **Dosen Pengampu** | Jihadul Akbar, S.Kom., M.Kom. |
| **Kampus** | STMIK Lombok |

## 📚 Tahapan Tugas

| Tugas | Materi |
|---|---|
| 1 | Konsep aplikasi web, arsitektur client-server, HTTP |
| 2 | Struktur antarmuka dengan HTML5 semantik dan form |
| 3 | Desain responsif dengan CSS3, Flexbox, dan Grid |
| 4 | Interaktivitas JavaScript, DOM, dan validasi form |
| 5 | Perancangan database MariaDB, ERD, dan SQL |
| 6 | CRUD dengan PHP dan PDO |
| 7 | OOP PHP dan arsitektur MVC |
| 8 | **Integrasi akhir**: autentikasi, hak akses, pengujian, dokumentasi |

Versi akhir aplikasi ada di [`tugas8/sika`](tugas8/sika).

## ✨ Fitur

- Login dan logout dengan tiga role: Admin, Dosen, Mahasiswa
- Pengelolaan data mahasiswa, dosen, dan mata kuliah
- KRS: mahasiswa dapat mengambil dan membatalkan mata kuliah sendiri
- Profil mahasiswa dan pencarian data tanpa memuat ulang halaman
- Tampilan responsif untuk desktop dan ponsel

## 👥 Hak Akses

| Fitur | Admin | Dosen | Mahasiswa |
|---|:---:|:---:|:---:|
| Data mahasiswa dan dosen | Kelola | Lihat | — |
| Mata kuliah | Kelola | Lihat | Lihat |
| KRS seluruh mahasiswa | Tambah, hapus | Lihat | — |
| Profil dan KRS sendiri | — | — | ✅ |

## 🖼️ Tampilan

Data pada gambar berikut adalah data fiktif.

| Dashboard Admin | Profil Mahasiswa |
|---|---|
| ![Dashboard Admin](tugas8/sika/docs/04-testing/evidence/role-admin.png) | ![Profil Mahasiswa](tugas8/sika/docs/04-testing/evidence/role-mahasiswa.png) |

## 🏗️ Arsitektur

```mermaid
flowchart LR
    B[Browser] -->|HTTP| R["Router: CSRF dan role"] --> C[Controller] --> M[Model] -->|PDO| D[(MariaDB)]
    C --> V[View] -->|HTML| B
```

```
tugas8/sika/
├── app/        # Core, Ctrl, Model, View, Entities
├── public/     # web root: index.php, CSS, JavaScript
├── config/     # konfigurasi (config.php tidak diunggah)
├── database/   # skema dasar
├── sql/        # tabel dosen dan users
├── tools/      # pembuatan akun
└── docs/       # requirement, desain, keamanan, pengujian
```

## 🚀 Cara Menjalankan

**Kebutuhan:** PHP 8.1+ dan MariaDB (misalnya XAMPP).

1. Clone repository, lalu masuk ke folder aplikasi.
   ```bash
   git clone https://github.com/Ramdhani16/APLIKASI-BERBASIS-PLATFORM.git
   cd APLIKASI-BERBASIS-PLATFORM/tugas8/sika
   ```
2. Buat database kosong `sika_db`, lalu impor berurutan: `database/sika.sql`, `sql/final.sql`, `sql/auth.sql`.
3. Buat akun database aplikasi (ganti password):
   ```sql
   CREATE USER IF NOT EXISTS 'sika_app'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD';
   GRANT SELECT, INSERT, UPDATE, DELETE ON sika_demo.* TO 'sika_app'@'localhost';
   ```
4. Salin `config/config.example.php` menjadi `config/config.php`, lalu isi `dbname=sika_demo` dan password.
5. Buat akun login (password diketik saat diminta):
   ```bash
   php tools/make-user.php admin admin
   php tools/make-user.php dosen1 dosen 0800000001
   php tools/make-user.php mahasiswa1 mahasiswa TI22250019
   ```
6. Jalankan server, lalu buka <http://localhost:8000>.
   ```bash
   php -S localhost:8000 -t public
   ```

> Di XAMPP Windows, ganti `php` dengan `C:\xampp\php\php.exe`.

## 🔐 Keamanan

Password disimpan sebagai hash, session ID diganti setelah login, hak akses diperiksa di server, query memakai *prepared statement*, keluaran di-*encode*, dan semua permintaan POST dilindungi token CSRF.

## ✅ Pengujian

21 skenario (autentikasi, otorisasi, keamanan, fungsi, KRS, tampilan ponsel, instalasi) berstatus **PASS** pada pengujian otomatis di lingkungan AI. Rinciannya ada di [`system-test.md`](tugas8/sika/docs/04-testing/system-test.md).

## 🛠️ Rencana Pengembangan

- Batas waktu session, reset password, dan audit log
- Model dan controller terpisah untuk Dosen, Mata Kuliah, dan KRS
- Ubah KRS dan batas jumlah SKS

---

*Proyek untuk keperluan pembelajaran. Disusun dengan bantuan AI (Claude).*
