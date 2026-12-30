-- SIKA - Database baseline Bab 5 untuk digunakan pada Bab 6
-- Jalankan sekali sebagai administrator MariaDB jika database/tabel belum ada.
-- Jika database Bab 5 sudah tersedia dan sesuai, cukup verifikasi schema; jangan reset data.

CREATE DATABASE IF NOT EXISTS sika_bab6
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sika_bab6;

CREATE TABLE IF NOT EXISTS prodi (
  id_prodi INT AUTO_INCREMENT PRIMARY KEY,
  kode_prodi VARCHAR(10) NOT NULL UNIQUE,
  nama_prodi VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mahasiswa (
  nim VARCHAR(20) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  angkatan YEAR NOT NULL,
  id_prodi INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mahasiswa_prodi
    FOREIGN KEY (id_prodi) REFERENCES prodi(id_prodi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mata_kuliah (
  kode_mk VARCHAR(15) PRIMARY KEY,
  nama_mk VARCHAR(100) NOT NULL,
  sks TINYINT UNSIGNED NOT NULL,
  semester TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS krs (
  id_krs INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  kode_mk VARCHAR(15) NOT NULL,
  tahun_akademik VARCHAR(9) NOT NULL,
  semester_ambil ENUM('Ganjil','Genap') NOT NULL,
  CONSTRAINT fk_krs_mahasiswa
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_krs_mk
    FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT uq_krs UNIQUE (nim, kode_mk, tahun_akademik, semester_ambil)
) ENGINE=InnoDB;

INSERT IGNORE INTO prodi (id_prodi, kode_prodi, nama_prodi) VALUES
(1, 'TI', 'Teknik Informatika'),
(2, 'SI', 'Sistem Informasi');

INSERT IGNORE INTO mahasiswa (nim, nama, email, angkatan, id_prodi) VALUES
('24010001', 'Andi Saputra', 'andi@sika.test', 2024, 1),
('24010002', 'Siti Rahma', 'siti@sika.test', 2024, 1),
('24010003', 'Nurul Hidayah', 'nurul@sika.test', 2024, 1),
('24020001', 'Budi Santoso', 'budi@sika.test', 2024, 2),
('24020002', 'Rina Aulia', 'rina@sika.test', 2024, 2);

INSERT IGNORE INTO mata_kuliah (kode_mk, nama_mk, sks, semester) VALUES
('ABP301', 'Aplikasi Berbasis Platform', 3, 3),
('PWEB201', 'Pemrograman Web 1', 3, 2),
('BD202', 'Basis Data', 3, 2),
('TWS401', 'Teknologi Web Services', 3, 4);

INSERT IGNORE INTO krs (nim, kode_mk, tahun_akademik, semester_ambil) VALUES
('24010001', 'ABP301', '2026/2027', 'Ganjil'),
('24010001', 'BD202', '2026/2027', 'Ganjil'),
('24010002', 'ABP301', '2026/2027', 'Ganjil'),
('24010003', 'PWEB201', '2026/2027', 'Ganjil'),
('24020001', 'BD202', '2026/2027', 'Ganjil'),
('24020002', 'ABP301', '2026/2027', 'Ganjil');

-- Verifikasi schema
SHOW TABLES;
