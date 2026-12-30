# Daftar Screenshot Bukti

Diambil dari lingkungan uji (PHP 8.3, MariaDB 10.11) dengan data fiktif. Pita kuning adalah keterangan yang ditambahkan pada screenshot; gambar terminal berisi output perintah yang dijalankan.

| File | Keterangan |
|---|---|
| OOP-01-06-output.png | OOP-01 s.d. OOP-06: output oop-test.php |
| OOP-05-code-review.png | OOP-05: code review akses property |
| REG-01-daftar.png | REG-01  GET index.php -> HTTP 200 |
| REG-02-create-valid.png | REG-02  CREATE valid: POST -> redirect (PRG) |
| REG-03-email-invalid.png | REG-03  CREATE email invalid ditolak server |
| REG-04a-nim-duplikat.png | REG-04  NIM 25010001 sudah ada |
| REG-04b-email-duplikat.png | REG-04  Email citra@sika.test sudah ada |
| REG-05-edit-form.png | REG-05  GET action=edit&nim=24010001 -> HTTP 200 |
| REG-06-edit-404.png | REG-06  GET action=edit&nim=99999999 -> HTTP 404 |
| REG-07-update-valid.png | REG-07  UPDATE valid |
| REG-08-delete-post.png | REG-08  DELETE via POST untuk NIM 24020001 |
| REG-09-delete-get.png | REG-09  GET action=delete -> HTTP 405 |
| REG-10-input-markup.png | REG-10  Input &lt;script> tampil sebagai teks |
| REG-11-action-acak.png | REG-11  GET action=acak -> HTTP 404 |
| EXT-01-angkatan-invalid.png | EXT-01  Angkatan 1800 ditolak server |
| EXT-02-prodi-tidak-ada.png | EXT-02  Program studi yang tidak ada ditolak |
| EXT-03-teks-mirip-sql.png | EXT-03  Teks mirip SQL disimpan sebagai data biasa |
| REG-12-credential-review.png | REG-12 dan Praktikum 4: git status dan check-ignore |
| SEC-least-privilege.png | Least privilege: SHOW GRANTS dan uji DROP |
| PRAK-05-06-koneksi-dan-model.png | Praktikum 5-6: koneksi, all(), find() |
| PRAK-07-08-pemisahan-lapisan.png | Praktikum 6-8: Model, Controller, View terpisah |
| STRUKTUR-folder.png | Struktur folder proyek |
| SEC-database-mati.png | Database dimatikan -> HTTP 500, pesan umum tanpa detail |
