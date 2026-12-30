-- Jalankan setelah final.sql. Akun dibuat lewat tools/make-user.php (tanpa password di SQL).
CREATE TABLE users (id_user INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','dosen','mahasiswa') NOT NULL, nim VARCHAR(20) NULL, nidn VARCHAR(10) NULL, is_active TINYINT NOT NULL DEFAULT 1,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE, FOREIGN KEY (nidn) REFERENCES dosen(nidn) ON DELETE CASCADE) ENGINE=InnoDB;
