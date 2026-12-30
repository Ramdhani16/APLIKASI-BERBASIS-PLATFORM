# Architecture Decision Note: MVC manual

**Keputusan.** CRUD mahasiswa direfaktor ke MVC manual tanpa framework.

**Alasan.** Tujuan praktikum adalah memahami pemisahan tanggung jawab. Bab 7 juga melarang framework pada Tugas 7.

**Batas ruang lingkup.** Tidak ada fitur bisnis baru, autentikasi, otorisasi, atau CSRF (dicatat sebagai security debt untuk Bab 8). CRUD hanya untuk mahasiswa. Class Dosen belum punya tabel maupun CRUD.

**Penyesuaian dari contoh modul.**
- validate() tetap memeriksa angkatan 2000-2100 seperti Bab 6. Contoh pada 7.5.15 tidak memuatnya.
- Ditambahkan batas panjang sesuai kolom database.
- Ditambahkan app/Core/helpers.php untuk e() dan prodiOptions() pada Model.
- _header.php dan _form.php mencegah HTML berulang.
- labelIdentitas() juga ada di parent agar override terlihat; kontak() menunjukkan method parent yang diwarisi.

**Entities.** Class Entities dipakai untuk penerapan OOP (oop-test.php). Model mengembalikan array seperti contoh modul.
