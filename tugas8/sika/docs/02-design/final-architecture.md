# Arsitektur
```mermaid
flowchart LR
  B[Browser] -->|HTTP| R[public/index.php: route, CSRF, role] --> C[Controller] --> M[Model] -->|PDO| D[(MariaDB)]
  C --> V[View] -->|HTML| B
```
Batas kepercayaan ada antara browser dan server.

## ERD
```mermaid
erDiagram
  prodi ||--o{ mahasiswa : memiliki
  mahasiswa ||--o{ krs : mengambil
  mata_kuliah ||--o{ krs : dipilih
  mahasiswa ||--o| users : akun
  dosen ||--o| users : akun
```

## Class
```mermaid
classDiagram
  CivitasAkademika <|-- Mahasiswa
  CivitasAkademika <|-- Dosen
  MahasiswaController --> MahasiswaModel
```

Mahasiswa memiliki Model dan Controller sendiri; modul lain memakai `Model` dan `Ctrl` bersama.
