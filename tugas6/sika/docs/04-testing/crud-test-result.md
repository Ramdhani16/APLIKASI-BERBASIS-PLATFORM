# CRUD Test Result — SIKA Bab 6

**Status awal seluruh test case: PENDING.** Kolom actual result dan status akhir hanya boleh diperbarui setelah pengujian benar-benar dilakukan pada MariaDB/PHP lokal.

| ID | Skenario | Langkah/Input | Hasil diharapkan | Actual Result | Status |
|---|---|---|---|---|---|
| T-01 | READ list | Buka `mahasiswa/index.php` | Data mahasiswa dan prodi tampil dari DB | Belum diuji | PENDING |
| T-02 | CREATE valid | NIM baru, nama valid, email valid, angkatan valid, prodi tersedia | Data tersimpan dan tampil | Belum diuji | PENDING |
| T-03 | CREATE email invalid | Masukkan `andi@` | Server menolak dan pesan validasi tampil | Belum diuji | PENDING |
| T-04 | CREATE duplicate NIM/email | Gunakan NIM/email yang telah ada | Ditolak; data lama tidak berubah | Belum diuji | PENDING |
| T-05 | EDIT valid | Ubah nama/email/angkatan/prodi | Perubahan tersimpan | Belum diuji | PENDING |
| T-06 | Edit NIM tidak ada | Buka `edit.php?nim=99999999` | HTTP 404 dan pesan terkontrol | Belum diuji | PENDING |
| T-07 | DELETE test data | Hapus satu mahasiswa khusus uji via form POST | Terhapus; perhatikan KRS cascade | Belum diuji | PENDING |
| T-08 | Wrong method | Akses `hapus.php` melalui GET | HTTP 405 | Belum diuji | PENDING |
| T-09 | SQL-like text | Nama `Rina' OR '1'='1` | Diproses sebagai nilai teks; struktur query tidak berubah | Belum diuji | PENDING |
| T-10 | Markup text | Nama `<script>alert(1)</script>` | Saat ditampilkan, teks tidak dieksekusi | Belum diuji | PENDING |
| T-11 | Credential repository | Jalankan `git status` dan cek `.gitignore` | `config/database.php` tidak dilacak | Belum diuji | PENDING |
| T-12 | DB unavailable | Hentikan MariaDB di lingkungan uji lalu buka aplikasi | Pesan generik; tanpa stack trace/credential | Belum diuji | PENDING |
| T-13 | CSRF invalid | Submit form tanpa token valid | Request ditolak (HTTP 419) | Belum diuji | PENDING |
| T-14 | Defect retest | Ulangi skenario yang pernah gagal setelah perbaikan | Berubah menjadi PASS | Belum diuji | PENDING |

## Bukti screenshot yang perlu disimpan
1. Struktur folder proyek Bab 6.
2. Koneksi PDO berhasil (tanpa password terlihat).
3. READ daftar mahasiswa.
4. CREATE valid.
5. CREATE email invalid.
6. CREATE data duplikat.
7. EDIT sebelum dan sesudah.
8. Edit NIM tidak ditemukan (404).
9. DELETE data uji melalui POST.
10. GET ke `hapus.php` ditolak (405).
11. SQL-like text tersimpan/diproses sebagai teks.
12. Markup tidak dieksekusi ketika ditampilkan.
13. `git status` membuktikan credential lokal diabaikan.
14. Koneksi DB gagal menampilkan pesan generik.
15. Ringkasan hasil retest.

Simpan file gambar asli dari layar komputer ke folder `docs/laporan/screenshot-bukti/`. Jangan mengambil screenshot yang memperlihatkan password.
