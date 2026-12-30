# Integrity Test Matrix - SIKA Bab 5

**Petunjuk:** jalankan tiap skenario satu per satu menggunakan `database/integrity-tests.sql`. Kolom hasil aktual dan status diisi sesudah pengujian nyata; jangan menandai PASS hanya berdasarkan expected result.

| ID | Skenario | Aksi | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| IT-01 | Valid insert | Insert mahasiswa baru dengan PK/email baru dan FK yang ada | Insert berhasil | Belum diuji | PENDING |
| IT-02 | Duplicate PK | Insert NIM `24010001` yang sudah ada | Ditolak PRIMARY KEY | Belum diuji | PENDING |
| IT-03 | Duplicate email | Insert email `andi.saputra@sika.test` pada NIM lain | Ditolak UNIQUE | Belum diuji | PENDING |
| IT-04 | Invalid FK | Insert `id_prodi=999` | Ditolak FOREIGN KEY | Belum diuji | PENDING |
| IT-05 | NOT NULL | Insert `nama=NULL` | Ditolak NOT NULL | Belum diuji | PENDING |
| IT-06 | RESTRICT | Hapus prodi yang masih dipakai mahasiswa | Ditolak RESTRICT | Belum diuji | PENDING |
| IT-07 | Duplicate KRS | Insert kombinasi NIM/kode MK/periode yang sama | Ditolak UNIQUE gabungan | Belum diuji | PENDING |
| IT-08 | UPDATE aman | Update email dengan WHERE NIM | Hanya mahasiswa target berubah | Belum diuji | PENDING |
| IT-09 | DELETE + rollback | DELETE dalam transaksi lalu ROLLBACK | Baris kembali tersedia | Belum diuji | PENDING |
| IT-10 | Least privilege | Login `sika_app`; uji SELECT dan CREATE TABLE | SELECT berhasil, DDL ditolak | Belum diuji | PENDING |
| IT-11 | Backup restore | Import ke database uji lalu SELECT/JOIN | Tabel dan data dapat dibaca | Belum diuji | PENDING |

## Penjelasan hasil yang diharapkan
- Duplicate PK: primary key tidak menerima identitas yang sudah ada.
- Duplicate email: constraint UNIQUE mencegah email ganda.
- Invalid FK: foreign key menolak referensi ke prodi yang tidak tersedia.
- NOT NULL: kolom wajib tidak menerima nilai NULL.
- RESTRICT: prodi tidak dapat dihapus selama masih direferensikan mahasiswa.
- Duplicate KRS: kombinasi unik mencegah entri pengambilan mata kuliah ganda pada periode yang sama.
- ROLLBACK: perubahan dalam transaksi dibatalkan sehingga data kembali seperti sebelum transaksi.
