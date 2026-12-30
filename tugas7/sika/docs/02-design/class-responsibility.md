# Class Responsibility Matrix

| Class / modul | Tanggung jawab | Data yang diketahui | Operasi publik | Tidak boleh |
|---|---|---|---|---|
| Database | Membuat PDO dari konfigurasi | Array konfigurasi (saat dibuat), PDO | pdo() | Merender HTML, mengatur route |
| MahasiswaModel | Query data mahasiswa dan pilihan prodi | PDO, nama tabel dan kolom | all(), find(), prodiOptions(), create(), update(), delete() | Membaca $_GET/$_POST, menulis HTML |
| MahasiswaController | Method check, input, validasi, redirect | Model, aturan validasi | index(), create(), edit(), delete() | Menulis SQL, menyimpan credential |
| View mahasiswa | Merender HTML dan output encoding | Data dari Controller | (file template) | Menjalankan query |
| Router (public/index.php) | Allow-list action dan merakit dependency | Daftar action | ?action= | Menjadi tempat business logic |
| Config | Setting koneksi lokal | Host, database, user, password | (mengembalikan array) | Berada di public/ atau repository |
| CivitasAkademika | Data dan perilaku umum | nama, email | getNama(), getEmail(), labelIdentitas(), kontak() | Mengakses database |
| Mahasiswa | Identitas khusus mahasiswa | nim, angkatan | getNim(), getAngkatan(), labelIdentitas() | Mengakses database atau request |
| Dosen | Identitas khusus dosen | nidn | getNidn(), labelIdentitas() | Mengakses database atau request |
