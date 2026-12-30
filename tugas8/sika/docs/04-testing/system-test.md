# System Test
Versi: sika-v1.0-rc1 (belum di-commit)  Tanggal: 28-12-2026  Penguji: Claude (AI), otomatis dengan Playwright.
Lingkungan: Linux, PHP 8.3.6, MariaDB 10.11, database sika_demo (data fiktif). Bukan laptop mahasiswa; perlu diverifikasi ulang.
Isi Actual dengan apa yang benar-benar terjadi, Status PASS atau FAIL.

| ID | Langkah | Expected | Actual | Status |
|---|---|---|---|---|
| AU-01 | Buka ?r=home tanpa login | Ke halaman login | Dialihkan ke halaman login | PASS |
| AU-02 | Password salah | Pesan umum | Ditolak: "Username atau password salah." | PASS |
| AU-03 | Login benar | Dashboard | Login berhasil, Dashboard tampil: 2 mahasiswa, 1 dosen, 2 mata kuliah, 0 KRS | PASS |
| AU-04 | 5 kali gagal | Terkunci 60 detik | Percobaan ke-6 menampilkan "Terlalu banyak percobaan. Tunggu 60 detik." | PASS |
| AU-05 | Keluar, lalu buka ?r=home | Ke login | Setelah Keluar, ?r=home dialihkan ke login | PASS |
| AZ-01 | Dosen buka ?r=form&m=mhs | 403 | HTTP 403: 403 - Akses ditolak. | PASS |
| AZ-02 | Mahasiswa buka ?r=list&m=krs | 403 | HTTP 403: 403 - Akses ditolak. | PASS |
| AZ-03 | Mahasiswa buka ?r=me&nim=TI99000002 | Tetap profil sendiri | Tetap menampilkan profil sendiri (TI99000001) | PASS |
| AZ-04 | Admin buka ?r=me | 403 | HTTP 403: 403 - Akses ditolak. | PASS |
| SEC-01 | Ubah nilai csrf lewat DevTools, kirim form | 403 | 403 - Token CSRF tidak valid. Muat ulang halaman. Data tidak tersimpan | PASS |
| SEC-02 | Buka ?r=delete&m=mhs | 405 | HTTP 405: 405 - Gunakan POST. | PASS |
| SEC-03 | Cari/isi teks `' OR '1'='1` | Dianggap teks biasa | Tersimpan persis sebagai teks; hanya bertambah satu baris | PASS |
| SEC-04 | Nama `<b>uji</b>` | Tampil sebagai teks | Tampil sebagai teks <b>uji</b>, tidak menjadi tebal | PASS |
| FUN-01 | Tambah mahasiswa valid | Tersimpan | Muncul "Data tersimpan." dan TI99000099 ada di tabel | PASS |
| FUN-02 | NIM ganda | Pesan "sudah digunakan" | Ditolak: "NIM atau email sudah digunakan." | PASS |
| FUN-03 | Ubah lalu hapus mahasiswa uji | Berhasil | Nama berubah, lalu data terhapus setelah konfirmasi | PASS |
| FUN-04 | CRUD dosen dan mata kuliah | Berhasil | Tambah, ubah, hapus dosen dan mata kuliah berhasil | PASS |
| KRS-01 | Mahasiswa ambil mata kuliah | Muncul, SKS bertambah | Aplikasi Berbasis Platform masuk tabel, total 3 SKS | PASS |
| KRS-02 | Ambil yang sama | Ditolak | Ditolak: "Mata kuliah ini sudah Anda ambil pada periode tersebut." | PASS |
| UI-01 | Lebar 375 px, tiap role | Menu, form, tabel bisa dipakai | Lebar halaman tidak melebihi 375 px pada 3 role; tabel digeser di dalam bingkainya | PASS |
| REC-01 | Instalasi mengikuti README | Login tiga role berhasil | Database kosong diimpor 3 file SQL, 3 akun dibuat, ketiganya berhasil login | PASS |
