# Secure Coding Checklist — Bab 6

| Kontrol | Implementasi | Status sebelum uji lokal |
|---|---|---|
| PDO menggunakan akun aplikasi terbatas, bukan root | `config/database.php` memakai `sika_app` | PERLU KONFIGURASI |
| Query dinamis memakai prepare/execute | CREATE, READ single, UPDATE, DELETE memakai parameter | IMPLEMENTED; perlu runtime test |
| Server-side validation | NIM, nama, email, angkatan, prodi | IMPLEMENTED; perlu runtime test |
| Output HTML encoded | Semua nilai dinamis melewati `e()` | IMPLEMENTED; perlu runtime test |
| Mutasi memakai POST | CREATE/UPDATE/DELETE menggunakan POST | IMPLEMENTED; perlu runtime test |
| DELETE menolak GET | Method check + HTTP 405 | IMPLEMENTED; perlu runtime test |
| CSRF token | Token acak dan `hash_equals` pada request mutasi | IMPLEMENTED; perlu runtime test |
| Credential tidak dipublikasikan | `config/database.php` di `.gitignore` | PERLU CEK `git status` |
| Error internal tidak tampil | `error_log`, pesan generik | IMPLEMENTED; perlu runtime test |
| PRG | Redirect 303 setelah mutasi | IMPLEMENTED; perlu runtime test |
| Test case valid/invalid/security | Test matrix disediakan | PENDING |
| Defect diretest | Defect log disediakan | PENDING |

## Catatan
POST saja tidak otomatis melindungi CSRF. Token CSRF membantu memverifikasi bahwa request mutasi berasal dari form sesi aplikasi. Aplikasi production tetap memerlukan autentikasi, otorisasi, konfigurasi cookie/session yang tepat, HTTPS, dan hardening server.
