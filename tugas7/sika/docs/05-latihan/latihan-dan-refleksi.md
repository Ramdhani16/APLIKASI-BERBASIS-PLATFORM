# Bab 7: Latihan Mandiri, Studi Kasus, dan Refleksi

Nama: ____________  NIM: ____________
 

## Latihan A: Class vs Object
`Mahasiswa` adalah class. `$a` dan `$b` adalah object. `nim` dan `nama` adalah property, `gantiNama()` dan `getNama()` adalah method, dan nilai property pada satu saat adalah state. Setelah `$a->gantiNama()`, hasil yang dijalankan:

```
A: a=Ayu L. Putri | b=Bima Pratama
```
State `$b` tidak berubah. Method `gantiNama()` hanya ada di subclass uji (skrip uji terpisah).

## Latihan B: Visibility
Akses langsung ke property email yang private menghasilkan:

```
Cannot access private property Kontak::$email
```
Getter `getEmail()` mengembalikan `ayu@sika.test`. Getter dibuat hanya untuk data yang memang dibutuhkan pihak luar; membuat getter untuk semua state akan membocorkan detail internal lagi.

## Latihan C: Inheritance atau bukan
| Relasi | Jawaban | Alasan |
|---|---|---|
| Mahasiswa - CivitasAkademika | Inheritance | Mahasiswa adalah anggota civitas |
| Dosen - CivitasAkademika | Inheritance | Dosen adalah anggota civitas |
| Mahasiswa - Database | Bukan | Mahasiswa bukan jenis database |
| Mahasiswa - Prodi | Bukan (asosiasi) | Mahasiswa terdaftar di prodi |
| Controller - Model | Bukan (composition / dependency) | Controller memakai Model |

## Latihan D: Information Leakage
Yang bocor adalah pengetahuan tentang struktur penyimpanan (nama tabel) dan aturan bisnis (format NIM). Jika berubah, lima file harus diubah dan satu yang terlewat menjadi bug. Perbaikan: nama tabel hanya diketahui MahasiswaModel, dan aturan NIM hanya ada di satu method validasi.

## Latihan E: Trace action=edit&nim=24010001
| No | Langkah | Lapisan | Kontrol |
|---|---|---|---|
| 1 | Browser mengirim GET | Client | Input dianggap tidak tepercaya |
| 2 | index.php memuat konfigurasi | Router/Config | Secret di luar public/ |
| 3 | Database, Model, Controller dirakit | Router | Dependency eksplisit |
| 4 | action=edit dicocokkan | Router | Allow-list |
| 5 | Controller membaca nim | Controller | Input non-string ditolak |
| 6 | find() menjalankan SELECT | Model | Prepared statement |
| 7 | MariaDB mengembalikan baris | Database | Least privilege |
| 8 | Data kosong berarti 404 | Controller | Error terkontrol |
| 9 | Opsi prodi diambil | Model | Query tanpa input pengguna |
| 10 | edit.php membentuk HTML | View | Output encoding |
| 11 | Response dikirim ke browser | Server | display_errors mati |

Catatan: modul menyebut "admin", tetapi aplikasi Bab 7 belum punya login sehingga belum ada pemeriksaan role.

## Studi Kasus
1. **Hanya kosmetik:** Controller masih menulis SQL, View memanggil database, dan router menyusun nama file. Folder berubah, tanggung jawab tidak.
2. **Query concatenation:** rawan SQL injection; data bisa dibaca, diubah, atau dihapus.
3. **Router dinamis:** pengguna dapat memaksa include file yang tidak semestinya (file inclusion).
4. **Password di GitHub:** dianggap sudah bocor. Ganti password; menghapus file saja tidak cukup karena masih ada di riwayat Git.
5. **View:** output encoding sesuai konteks HTML.
6. **Dependency:** View tidak bergantung pada database. Controller memanggil Model (termasuk hitungan total) lalu memberikan data ke View.
7. **Regression test:** REG-01 sampai REG-12, terutama input mirip SQL, action acak, dan review credential.

## Refleksi
Draf berikut berdasarkan proyek ini; sesuaikan dengan pengalaman Anda.

| Pertanyaan | Jawaban |
|---|---|
| Bagian prosedural yang sulit dipelihara? | Validasi dan form yang ditulis dua kali di tambah dan edit. |
| Keputusan visibility terpenting? | protected untuk nama dan email, private untuk identitas khusus subclass. |
| Information leakage yang dikurangi? | Nama tabel dan SQL kini hanya diketahui MahasiswaModel. |
| Kontrol Bab 6 yang hampir hilang? | Validasi angkatan, yang tidak ada di contoh validate() pada modul 7.5.15. |
| Manfaat terbesar MVC? | Perubahan query, aturan, atau tampilan punya tempat yang jelas. |
| Security debt untuk Bab 8? | CSRF, autentikasi, otorisasi. |
