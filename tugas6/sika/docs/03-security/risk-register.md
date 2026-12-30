# Risk Register — SIKA Bab 6

| ID | Risiko | Dampak | Mitigasi pada proyek |
|---|---|---|---|
| R-01 | SQL Injection dari input request | Query atau data dapat dimanipulasi | PDO prepared statement dan parameter binding |
| R-02 | XSS dari nama/email yang tersimpan | Markup dapat dieksekusi saat halaman ditampilkan | `htmlspecialchars` dengan UTF-8 di konteks HTML |
| R-03 | Validasi hanya di browser | Request invalid dapat dikirim langsung | Validasi server-side pada setiap mutasi |
| R-04 | Penghapusan melalui GET | Link dapat memicu perubahan state | DELETE hanya POST, method check, CSRF token |
| R-05 | Kebocoran credential | Database dapat diakses pihak tidak berwenang | Akun non-root, file lokal di `.gitignore`, tanpa password di repo |
| R-06 | Error terlalu detail | Struktur internal/credential dapat bocor | Pesan pengguna generik dan `error_log` di server |
| R-07 | Penghapusan mahasiswa ikut menghapus KRS | Data akademik terkait hilang | Gunakan data uji, konfirmasi, pahami ON DELETE CASCADE |
| R-08 | Resubmission form saat refresh | Mutasi ganda | Post/Redirect/Get dengan HTTP 303 |
| R-09 | CSRF | Request mutasi dipicu dari konteks lain | Token CSRF dan validasi token server-side |
