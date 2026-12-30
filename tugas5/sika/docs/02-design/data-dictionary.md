# Data Dictionary SIKA - Bab 5

Database: `sika_db`  
Storage engine: InnoDB  
Character set: utf8mb4

## Tabel `prodi`
| Kolom | Tipe | Key/constraint | NULL | Deskripsi |
|---|---|---|---|---|
| id_prodi | INT AUTO_INCREMENT | PRIMARY KEY | NO | Identitas internal prodi |
| kode_prodi | VARCHAR(10) | UNIQUE | NO | Kode singkat prodi |
| nama_prodi | VARCHAR(100) | - | NO | Nama program studi |

## Tabel `mahasiswa`
| Kolom | Tipe | Key/constraint | NULL | Deskripsi |
|---|---|---|---|---|
| nim | VARCHAR(20) | PRIMARY KEY | NO | Nomor induk mahasiswa |
| nama | VARCHAR(100) | - | NO | Nama mahasiswa |
| email | VARCHAR(120) | UNIQUE | NO | Email mahasiswa yang unik |
| angkatan | YEAR | - | NO | Tahun masuk |
| id_prodi | INT | FOREIGN KEY -> prodi.id_prodi | NO | Program studi mahasiswa |
| created_at | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | - | NO | Waktu pembuatan baris |

## Tabel `mata_kuliah`
| Kolom | Tipe | Key/constraint | NULL | Deskripsi |
|---|---|---|---|---|
| kode_mk | VARCHAR(15) | PRIMARY KEY | NO | Kode mata kuliah |
| nama_mk | VARCHAR(100) | - | NO | Nama mata kuliah |
| sks | TINYINT UNSIGNED | - | NO | Bobot SKS |
| semester | TINYINT UNSIGNED | - | NO | Semester rekomendasi |

## Tabel `krs`
| Kolom | Tipe | Key/constraint | NULL | Deskripsi |
|---|---|---|---|---|
| id_krs | INT AUTO_INCREMENT | PRIMARY KEY | NO | ID baris KRS |
| nim | VARCHAR(20) | FOREIGN KEY -> mahasiswa.nim | NO | Mahasiswa pengambil |
| kode_mk | VARCHAR(15) | FOREIGN KEY -> mata_kuliah.kode_mk | NO | Mata kuliah yang diambil |
| tahun_akademik | VARCHAR(9) | - | NO | Tahun akademik, contoh 2026/2027 |
| semester_ambil | ENUM('Ganjil','Genap') | - | NO | Semester pengambilan |

Constraint UNIQUE gabungan pada `(nim, kode_mk, tahun_akademik, semester_ambil)` mencegah mahasiswa mengambil mata kuliah yang sama dua kali dalam periode yang sama.

## Relasi
- `prodi` 1:N `mahasiswa` melalui `mahasiswa.id_prodi`.
- `mahasiswa` 1:N `krs` melalui `krs.nim`.
- `mata_kuliah` 1:N `krs` melalui `krs.kode_mk`.
- `mahasiswa` M:N `mata_kuliah` melalui tabel penghubung `krs`.
