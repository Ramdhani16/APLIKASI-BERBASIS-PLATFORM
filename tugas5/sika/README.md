# TUGAS 5 - SIKA (Modul Praktikum Bab 5)

Folder ini disusun mengikuti struktur proyek Bab 5 pada modul: `public/`, `assets/`, `database/`, `docs/`, dan `README.md`.

## Struktur
```text
tugas5/
└── sika/
    ├── public/
    ├── assets/
    │   └── erd/
    ├── database/
    │   ├── sika.sql
    │   ├── integrity-tests.sql
    │   └── create-app-user-template.sql
    ├── docs/
    │   ├── 01-requirements/data-requirement.md
    │   ├── 02-design/data-dictionary.md
    │   ├── 03-security/database-security-checklist.md
    │   ├── 04-testing/integrity-test-matrix.md
    │   ├── 05-deployment/backup-log.md
    │   ├── erd/erd-sika.png
    │   └── laporan/
    │       ├── laporan-modul-5.pdf
    │       └── screenshot-bukti/
    └── README.md
```

## Cara mulai
1. Pastikan MariaDB aktif.
2. Buka phpMyAdmin atau client MariaDB.
3. Jalankan `database/sika.sql` pada lingkungan latihan. Script tidak menjalankan DROP DATABASE/TABLE.
4. Ambil screenshot hasil asli dan ganti file template pada `docs/laporan/screenshot-bukti/`.
5. Jalankan uji invalid satu per satu dari `database/integrity-tests.sql`.
6. Edit template akun di `database/create-app-user-template.sql` secara lokal untuk mengganti placeholder password. Jangan commit password nyata.
7. Ekspor database, import ke database uji, lalu isi backup log dengan hasil aktual.

## Status bukti
File PNG di `docs/laporan/screenshot-bukti/` merupakan gambar penanda lokasi screenshot yang harus diganti. Gambar tersebut sengaja diberi label **BELUM DIAMBIL** dan bukan bukti eksekusi. Screenshot asli hanya dapat diambil setelah query benar-benar dijalankan pada perangkat.
