-- Data dasar (Bab 5), seluruhnya fiktif. Impor ke database kosong.
CREATE TABLE prodi (id_prodi INT AUTO_INCREMENT PRIMARY KEY, kode_prodi VARCHAR(10) NOT NULL UNIQUE, nama_prodi VARCHAR(100) NOT NULL) ENGINE=InnoDB;
CREATE TABLE mahasiswa (nim VARCHAR(20) PRIMARY KEY, nama VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 angkatan YEAR NOT NULL, id_prodi INT NOT NULL, FOREIGN KEY (id_prodi) REFERENCES prodi(id_prodi)) ENGINE=InnoDB;
CREATE TABLE mata_kuliah (kode_mk VARCHAR(15) PRIMARY KEY, nama_mk VARCHAR(100) NOT NULL, sks TINYINT UNSIGNED NOT NULL, semester TINYINT UNSIGNED NOT NULL) ENGINE=InnoDB;
CREATE TABLE krs (id_krs INT AUTO_INCREMENT PRIMARY KEY, nim VARCHAR(20) NOT NULL, kode_mk VARCHAR(15) NOT NULL,
 tahun_akademik VARCHAR(9) NOT NULL, semester_ambil ENUM('Ganjil','Genap') NOT NULL,
 UNIQUE (nim,kode_mk,tahun_akademik,semester_ambil),
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE, FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk)) ENGINE=InnoDB;
INSERT INTO prodi VALUES (1,'TI','Teknik Informatika'),(2,'SI','Sistem Informasi');
INSERT INTO mahasiswa VALUES ('TI99000001','Mahasiswa Demo Satu','demo1@sika.test',2025,1),('TI99000002','Mahasiswa Demo Dua','demo2@sika.test',2025,2);
INSERT INTO mata_kuliah VALUES ('ABP301','Aplikasi Berbasis Platform',3,3),('BD202','Basis Data',3,2);
