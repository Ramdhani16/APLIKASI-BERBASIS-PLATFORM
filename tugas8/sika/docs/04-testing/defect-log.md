# Defect dan Retest
| ID | Severity | Masalah | Penyebab | Perbaikan | Retest |
|---|---|---|---|---|---|
| D-01 | High | Login error 500 | config.php belum ada | Dibuat | PASS |
| D-02 | High | Dashboard error 500 | Tabel belum lengkap | Tabel dibuat | PASS |
| D-03 | Medium | NIM berawalan TI tidak diterima | Aturan 8 angka | Aturan diubah | PASS (FUN-01) |
| D-04 | High | Mahasiswa tidak bisa mengisi KRS | Hanya admin | Form KRS Saya | PASS (KRS-01) |
| D-05 | Medium | users di database lab tanpa foreign key | Dibuat manual | sql/auth.sql untuk instalasi baru | PASS untuk instalasi baru (REC-01); database lab lama belum diubah |
