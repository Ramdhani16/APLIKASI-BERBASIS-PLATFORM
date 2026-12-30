# MVC Request Trace

Use case: menambah mahasiswa (POST index.php?action=create).

| No | Lapisan | Langkah | Kontrol keamanan |
|---|---|---|---|
| 1 | Browser | Mengirim form dengan POST | Validasi HTML hanya bantuan UX (form memakai novalidate agar server yang diuji) |
| 2 | Router | public/index.php membaca konfigurasi dan merakit Database, Model, Controller | config di luar public/ |
| 3 | Router | switch memilih create() | Allow-list action |
| 4 | Controller | Cek REQUEST_METHOD dan baca input | Input non-string dianggap kosong |
| 5 | Controller | validate() | Validasi server-side |
| 6 | Model | create() menjalankan INSERT | Prepared statement |
| 7 | MariaDB | Menyimpan data | UNIQUE, FK, akun sika_app |
| 8 | Controller | Redirect 302 ke daftar | Post/Redirect/Get |
| 9 | Controller + Model | index() memanggil all() | Pesan status dari allow-list |
| 10 | View | index.php merender HTML | Output encoding e() |
