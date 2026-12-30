-- Jalankan sebagai administrator. Ganti password di bawah dengan milik Anda sendiri.
CREATE USER IF NOT EXISTS 'sika_app'@'localhost' IDENTIFIED BY 'ISI_PASSWORD_LOKAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON sika_db.* TO 'sika_app'@'localhost';
FLUSH PRIVILEGES;
