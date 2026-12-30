# Data Requirement SIKA - Bab 5

## Tujuan
Membangun data layer relasional untuk Sistem Informasi Akademik (SIKA), sebagai sumber data bagi fitur PHP CRUD pada Bab 6.

## Kebutuhan data
| Fitur | Data yang disimpan | Alasan | Klasifikasi |
|---|---|---|---|
| Manajemen program studi | kode_prodi, nama_prodi | Menyimpan referensi prodi tanpa pengulangan | Internal |
| Profil mahasiswa | NIM, nama, email, angkatan, id_prodi | Identifikasi dan pencarian profil akademik | Pribadi/Internal |
| Katalog mata kuliah | kode_mk, nama_mk, SKS, semester | Referensi mata kuliah | Internal |
| KRS | NIM, kode_mk, tahun akademik, semester ambil | Mencatat mata kuliah yang diambil mahasiswa | Pribadi/Internal |

## Prinsip data minimization
Hanya data yang diperlukan untuk fitur dasar SIKA yang disimpan. Alamat rumah, nomor identitas nasional, tanggal lahir, dan nomor telepon tidak ditambahkan karena tidak termasuk kebutuhan fungsional pada ruang lingkup ini.

## Entitas dan kepemilikan data
- `prodi`: dikelola administrator akademik.
- `mahasiswa`: dikelola administrator akademik; setiap mahasiswa terkait ke satu prodi.
- `mata_kuliah`: dikelola administrator akademik.
- `krs`: mencatat relasi mahasiswa dengan mata kuliah pada periode tertentu.

## Asumsi model
1. Satu prodi dapat memiliki banyak mahasiswa (1:N).
2. Satu mahasiswa terhubung dengan banyak baris KRS.
3. Satu mata kuliah dapat muncul pada banyak baris KRS.
4. Relasi mahasiswa dan mata kuliah adalah M:N dan dijembatani oleh `krs`.
5. Seluruh isi yang digunakan pada latihan merupakan data dummy.
