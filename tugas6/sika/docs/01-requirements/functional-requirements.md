# Functional Requirements — SIKA Bab 6

| ID | Kebutuhan | Implementasi |
|---|---|---|
| FR-CRUD-01 | Menampilkan daftar mahasiswa dan program studi | `mahasiswa/index.php` menggunakan SELECT + JOIN |
| FR-CRUD-02 | Menambahkan mahasiswa | `mahasiswa/tambah.php` menggunakan POST + validasi server + prepared INSERT |
| FR-CRUD-03 | Mengambil satu mahasiswa berdasarkan NIM | `mahasiswa/edit.php` menggunakan prepared SELECT |
| FR-CRUD-04 | Memperbarui data mahasiswa | `mahasiswa/edit.php` menggunakan prepared UPDATE |
| FR-CRUD-05 | Menghapus data mahasiswa | `mahasiswa/hapus.php` hanya menerima POST dan prepared DELETE |
| FR-SEC-01 | Memvalidasi input di server | `config/helpers.php` |
| FR-SEC-02 | Mencegah SQL injection pada query berparameter | PDO prepare/execute |
| FR-SEC-03 | Mengamankan output teks HTML | fungsi `e()` berbasis `htmlspecialchars` |
| FR-SEC-04 | Menjaga credential | `config/database.php` diabaikan Git |
| FR-SEC-05 | Menolak method tidak sesuai | `hapus.php` menghasilkan HTTP 405 untuk selain POST |
| FR-SEC-06 | Menangani kegagalan tanpa membocorkan detail | error_log dan pesan generik |
| FR-SEC-07 | Mencegah resubmission setelah mutasi berhasil | redirect HTTP 303 (PRG) |
| FR-SEC-08 | Memvalidasi asal request form | CSRF token pada form mutasi |

## Aturan validasi
- NIM: 8–20 digit angka, wajib.
- Nama: 3–100 karakter, wajib.
- Email: format email valid, maksimal 120 karakter, wajib.
- Angkatan: integer 2000–2100, wajib.
- Program studi: ID numerik yang benar-benar tersedia pada tabel `prodi`.
