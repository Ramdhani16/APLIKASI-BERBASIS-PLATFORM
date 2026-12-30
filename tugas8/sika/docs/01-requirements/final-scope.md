# Scope Final
Termasuk: dashboard, CRUD mahasiswa/dosen/mata kuliah, KRS, pencarian, login/logout, role, profil mahasiswa, CSRF, responsif.
Tidak termasuk: ubah KRS, batas SKS, reset password, MFA, audit log.

| ID | Acceptance criteria |
|---|---|
| REQ-AUTH-01 | Login valid membuat session; salah ditolak dengan pesan umum; password di-hash |
| REQ-AUTH-02 | Logout hanya POST + CSRF; session dibersihkan dan ID diganti |
| REQ-AUTHZ-01 | Admin mengelola; Dosen hanya baca; Mahasiswa hanya data sendiri; terlarang = 403 |
| REQ-MHS-01 | Data valid tersimpan; email invalid dan NIM/email ganda ditolak dengan pesan |
| REQ-MHS-02 | Perubahan tersimpan; NIM tidak ada = 404 |
| REQ-KRS-01 | KRS tersimpan; duplikat ditolak; tampil dengan JOIN |
| REQ-UI-01 | Dapat dipakai di desktop dan ponsel |
| REQ-SEC-01 | Prepared statement, output di-escape, mutasi POST + CSRF |
