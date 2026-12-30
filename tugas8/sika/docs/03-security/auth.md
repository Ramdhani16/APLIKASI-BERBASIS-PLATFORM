# Autentikasi dan Otorisasi
Alur: form login, cek CSRF, cari user aktif, `password_verify`, `session_regenerate_id(true)`, simpan session. Cookie HttpOnly dan SameSite=Lax (Secure bila HTTPS). 5 kali gagal = kunci 60 detik.

Tabel `users`: username, password_hash, role, nim, nidn, is_active.

| Fitur | Admin | Dosen | Mahasiswa |
|---|---|---|---|
| Mahasiswa, Dosen | kelola | baca | tidak |
| Mata Kuliah | kelola | baca | baca |
| KRS semua | tambah/hapus | baca | tidak |
| Profil, foto, KRS sendiri | tidak | tidak | baca, ambil, batalkan |

Aturan baris: NIM mahasiswa selalu diambil dari session, termasuk saat membatalkan KRS.
