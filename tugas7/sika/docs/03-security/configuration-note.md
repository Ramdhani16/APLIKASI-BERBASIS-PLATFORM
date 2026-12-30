# Configuration Note

1. Salin `config/config.example.php` menjadi `config/config.php`.
2. Isi password akun `sika_app` milik Anda.
3. `config/config.php` tercantum di `.gitignore`. Periksa `git status` sebelum commit.
4. Arahkan web root ke `public/`, bukan ke folder proyek.

Jangan memasukkan password ke repository, screenshot, atau laporan.

## Pemeriksaan git status sebelum commit (Praktikum 4)
`config/config.php` tidak muncul pada daftar file, dan `git check-ignore -v config/config.php` menghasilkan:

```
.gitignore:1:config/config.php	config/config.php
```
