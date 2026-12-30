# Security Review
Hasil peninjauan kode; pembuktian ada di system test.

Diterapkan: password hash, regenerasi session, role di router, CSRF untuk semua POST, delete/logout hanya POST, prepared statement, output encoding, validasi server, akun DB terbatas, config dan foto di luar `public/` dan Git, pesan error umum.

Security debt: MFA, reset password, audit log, session timeout, rate limit lintas session, HTTPS, status akun tidak dicek ulang selama session berjalan.
