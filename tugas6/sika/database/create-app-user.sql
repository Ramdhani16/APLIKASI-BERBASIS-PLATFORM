-- Jalankan sebagai administrator MariaDB.
-- Ganti PASSWORD_KUAT_LOKAL dengan password yang kamu buat sendiri.
-- Jangan commit password nyata atau mengambil screenshot yang menampilkannya.
CREATE USER IF NOT EXISTS 'sika_app'@'localhost'
  IDENTIFIED BY 'PASSWORD_KUAT_LOKAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON sika_db.* TO 'sika_app'@'localhost';

-- Jika konfigurasi PHP memakai host 127.0.0.1, buat akun host ini juga:
CREATE USER IF NOT EXISTS 'sika_app'@'127.0.0.1'
  IDENTIFIED BY 'PASSWORD_KUAT_LOKAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON sika_db.* TO 'sika_app'@'127.0.0.1';

FLUSH PRIVILEGES;
SHOW GRANTS FOR 'sika_app'@'localhost';
