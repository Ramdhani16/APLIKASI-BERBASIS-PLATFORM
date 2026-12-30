# Regression Test Matrix

Dijalankan dengan skrip otomatis memakai PHP 8.3 dan MariaDB 10.11. Screenshot ada di folder `evidence/`. Database di-reset sebelum tiap putaran. EXT-01 s.d. EXT-03 adalah skenario tambahan.

| ID | Skenario | Bab 6 | Actual Bab 7 | Bab 7 |
|---|---|---|---|---|
| REG-01 | READ daftar mahasiswa | PASS | HTTP 200; 3 baris, nama prodi tampil | PASS |
| REG-02 | CREATE valid | PASS | HTTP 302 redirect index.php?action=index&status=tambah; record di DB = 1 | PASS |
| REG-03 | CREATE email invalid | PASS | HTTP 200; pesan "Format email tidak valid."; jumlah record tetap 4 | PASS |
| REG-04 | CREATE NIM/email duplikat | PASS | NIM sama dan email sama ditolak: "NIM atau email sudah digunakan."; tanpa SQLSTATE; record tetap 4 | PASS |
| REG-05 | EDIT NIM valid | PASS | HTTP 200; form terisi data Andi Saputra | PASS |
| REG-06 | EDIT NIM tidak ditemukan | PASS | HTTP 404; "Data mahasiswa tidak ditemukan." | PASS |
| REG-07 | UPDATE valid | PASS | HTTP 302; DB = Andi S. Putra \| andi.baru@sika.test \| 2023 \| 2 | PASS |
| REG-08 | DELETE via POST | PASS | HTTP 302; record terhapus; KRS terkait 1 -> 0 (CASCADE) | PASS |
| REG-09 | DELETE via GET | PASS | HTTP 405; record 24010002 masih ada | PASS |
| REG-10 | Input markup HTML | PASS | Di HTML menjadi &lt;script&gt;...; tampil sebagai teks | PASS |
| REG-11 | Action router acak | N/A | ?action=acak, ../../config/config, validate -> HTTP [404, 404, 404] | PASS |
| REG-12 | Credential repository review | N/A | 19 file diperiksa, 0 berisi password; config.php diabaikan Git: ya | PASS |
| EXT-01 | Angkatan di luar 2000-2100 | PASS | Ditolak server: "Angkatan tidak valid." | PASS |
| EXT-02 | Prodi tidak ada | PASS | Ditolak FK: "Program studi tidak tersedia." | PASS |
| EXT-03 | Teks mirip SQL | PASS | Tersimpan sebagai teks biasa; hanya 1 record bertambah | PASS |
