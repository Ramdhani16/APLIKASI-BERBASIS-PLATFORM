# Jawaban Latihan dan Refleksi — Modul 6

## 6.15 Latihan Mandiri

### Latihan A — Pemetaan Trust Boundary
Alur CREATE: pengguna mengisi form browser → browser mengirim HTTP POST → PHP memeriksa method dan CSRF token → PHP membaca dan memvalidasi NIM, nama, email, angkatan, serta id_prodi → PHP memastikan prodi tersedia → PDO menjalankan prepared INSERT → MariaDB menerapkan PK/FK/UNIQUE/NOT NULL → PHP menerima hasil dan mengarahkan browser dengan HTTP 303 → halaman READ mengambil data → nilai dinamis di-encode dengan `htmlspecialchars` → browser menampilkan HTML. Data dari browser tetap tidak tepercaya sampai lolos validasi server.

### Latihan B — Temukan Masalah Secure Coding
Potongan kode:
```php
$nim = $_POST['nim'];
$sql = "DELETE FROM mahasiswa WHERE nim = '$nim'";
$pdo->query($sql);
```
Masalah:
1. Input `$_POST['nim']` tidak divalidasi.
2. Input digabung langsung ke string SQL sehingga membuka risiko SQL Injection.
3. Operasi DELETE tidak memeriksa HTTP method sehingga dapat dipanggil tanpa aturan POST.
4. Tidak ada CSRF token.
5. Tidak ada penanganan NIM kosong/tidak valid dan tidak ada pesan hasil yang terkontrol.

Perbaikan:
```php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
$nim = trim((string)($_POST['nim'] ?? ''));
if (!preg_match('/^[0-9]{8,20}$/', $nim)) {
    http_response_code(400);
    exit('NIM tidak valid.');
}
$stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE nim = :nim');
$stmt->execute(['nim' => $nim]);
```
Pada aplikasi lengkap, tambahkan verifikasi CSRF token, akun database berhak minimum, dan redirect setelah proses.

### Latihan C — Validation Matrix

| Field | Aturan | Valid | Invalid |
|---|---|---|---|
| NIM | Wajib, 8–20 digit | `24010001` | `ABC123` atau kosong |
| Nama | Wajib, minimal 3 karakter | `Andi Saputra` | `A` |
| Email | Format email benar | `andi@kampus.ac.id` | `andi@` |
| Angkatan | Integer 2000–2100 | `2026` | `dua ribu` |
| id_prodi | ID numerik dan tersedia di tabel prodi | `1` | `abc` atau `999` yang tidak tersedia |

### Latihan D — Output Encoding
Jika `<b>Nama Uji</b>` dicetak langsung ke HTML, browser menafsirkan tag `<b>` sebagai markup dan teks menjadi tebal. Jika melewati `htmlspecialchars`, karakter `<` dan `>` diubah menjadi entitas HTML sehingga browser menampilkan tulisan `<b>Nama Uji</b>` sebagai teks biasa, bukan menjalankan markup. Input validation dan output encoding mempunyai fungsi berbeda.

## 6.16 Studi Kasus Analisis
1. Atribut `required` dan validasi JavaScript terutama membantu usability; request masih dapat dikirim langsung tanpa browser.
2. Penggabungan input ke SQL membuka risiko SQL Injection.
3. Password root dalam repository dapat memberi akses administratif jika bocor.
4. Output tanpa encoding membuka risiko Cross-Site Scripting (XSS).
5. Hapus dengan GET dapat dipicu melalui tautan atau pemuatan URL; mutasi seharusnya memakai POST dan token CSRF.
6. Exception database yang ditampilkan dapat membocorkan struktur, query, path, atau informasi koneksi.
7. Prioritas perbaikan: cabut/rotasi credential yang bocor dan keluarkan dari repo; ganti akun root dengan akun least privilege; gunakan prepared statement; tambahkan validasi server-side; encode output; ubah operasi delete ke POST + CSRF + method check; kendalikan error dan logging; jalankan pengujian ulang.

## 6.19 Refleksi
1. Client-side validation tidak cukup karena dapat dilewati dengan mematikan JavaScript atau mengirim request langsung. Server harus memvalidasi setiap request.
2. Prepared statement memisahkan struktur SQL dan nilai input sehingga input diperlakukan sebagai data, bukan potongan perintah SQL.
3. Validasi input menentukan data yang boleh diterima, sedangkan output encoding mencegah data yang telah tersimpan ditafsirkan browser sebagai markup aktif.
4. Akun root mempunyai hak terlalu luas. Jika aplikasi disusupi, dampaknya dapat meluas ke seluruh database/server.
5. Error detail dapat mengungkap struktur internal, query, lokasi file, atau informasi koneksi yang membantu pihak tidak berwenang.
6. POST hanya menyatakan jenis request untuk mutasi; situs lain masih dapat mencoba mengirim POST atas nama pengguna. Token CSRF dan kontrol otorisasi diperlukan.
7. Validasi, query database, pengambilan data, dan rendering HTML yang berulang layak dipisahkan menjadi Model, Controller, dan View pada Bab 7.
