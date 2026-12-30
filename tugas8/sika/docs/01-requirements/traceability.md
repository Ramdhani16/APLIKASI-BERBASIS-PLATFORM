# Traceability Matrix
Evidence disimpan di `docs/04-testing/evidence/` dengan nama sesuai Test ID.

| Requirement | Implementasi | Test |
|---|---|---|
| REQ-AUTH-01 | Ctrl::login, Auth::login | AU-01..04 |
| REQ-AUTH-02 | Auth::logout | AU-05 |
| REQ-AUTHZ-01 | public/index.php, Ctrl::saya | AZ-01..04 |
| REQ-MHS-01 | MahasiswaController, MahasiswaModel::create | FUN-01, FUN-02 |
| REQ-MHS-02 | MahasiswaController::edit | FUN-03 |
| REQ-KRS-01 | Ctrl::mykrs, Model::save | KRS-01, KRS-02 |
| REQ-UI-01 | public/style.css | UI-01 |
| REQ-SEC-01 | Csrf::verify, q(), e() | SEC-01..04 |
