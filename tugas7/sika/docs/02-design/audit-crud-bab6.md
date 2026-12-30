# Audit CRUD Bab 6 (Praktikum 1)

Baseline diuji lebih dahulu (lihat regression-test.md, kolom Bab 6).

| Tanggung jawab | Lokasi di Bab 6 | Berulang di | Pindah ke (Bab 7) |
|---|---|---|---|
| Koneksi PDO | config/database.php | dipanggil 4 halaman | Database + config.php |
| Query | index, tambah, edit, hapus | query prodi di tambah dan edit | MahasiswaModel |
| Validasi server | tambah, edit | tambah dan edit | MahasiswaController::validate() |
| HTTP method | tambah, edit, hapus | 3 file | MahasiswaController |
| Redirect | tambah, edit, hapus | 3 file | MahasiswaController::redirect() |
| HTML | index, tambah, edit | form tambah dan edit | Views/mahasiswa |

## Kontrol keamanan yang wajib dipertahankan
Prepared statement, validasi server-side (termasuk angkatan 2000-2100), output encoding, mutasi lewat POST, penolakan GET pada delete (405), akun database terbatas, pesan error generik, dan credential di luar repository.

## Relasi yang tidak tepat memakai inheritance (Praktikum 3)
Mahasiswa bukan jenis Prodi. Mahasiswa hanya terhubung ke Prodi (foreign key id_prodi), sehingga `Mahasiswa extends Prodi` keliru.
