-- Tambahan versi final. Jalankan setelah database/sika.sql.
CREATE TABLE dosen (nidn VARCHAR(10) PRIMARY KEY, nama VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE) ENGINE=InnoDB;
INSERT INTO dosen VALUES ('0800000001','Dosen Demo','dosen.demo@sika.test');
