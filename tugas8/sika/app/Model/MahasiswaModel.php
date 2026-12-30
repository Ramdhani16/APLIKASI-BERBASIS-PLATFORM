<?php
class MahasiswaModel {
    public function __construct(private PDO $pdo) {}
    public function all(): array {
        return $this->pdo->query('SELECT m.nim, m.nama, m.email, m.angkatan, p.nama_prodi AS id_prodi
            FROM mahasiswa m JOIN prodi p ON p.id_prodi=m.id_prodi ORDER BY m.nim')->fetchAll();
    }
    public function find(string $nim): ?array {
        $s = $this->pdo->prepare('SELECT nim, nama, email, angkatan, id_prodi FROM mahasiswa WHERE nim=:nim');
        $s->execute(['nim'=>$nim]);
        return $s->fetch() ?: null;
    }
    public function create(array $data): void {
        $this->pdo->prepare('INSERT INTO mahasiswa (nim,nama,email,angkatan,id_prodi)
            VALUES (:nim,:nama,:email,:angkatan,:id_prodi)')->execute($data);
    }
    public function update(array $data): void {
        $this->pdo->prepare('UPDATE mahasiswa SET nama=:nama, email=:email, angkatan=:angkatan,
            id_prodi=:id_prodi WHERE nim=:nim')->execute($data);
    }
    public function delete(string $nim): void {
        $this->pdo->prepare('DELETE FROM mahasiswa WHERE nim=:nim')->execute(['nim'=>$nim]);
    }
}
