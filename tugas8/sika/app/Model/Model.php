<?php
/* Nama tabel dan kolom hanya berasal dari definisi ini, tidak pernah dari input pengguna. */
class Model {
    static function defs(): array {
        return [
        'mhs'=>['title'=>'Mahasiswa','table'=>'mahasiswa','pk'=>'nim','fields'=>[
            'nim'=>['NIM','text','[A-Z]{2}\d{8}|\d{8}','Contoh: TI22250019'],
            'nama'=>['Nama','text','.{3,100}','Minimal 3 karakter'],
            'email'=>['Email','email','.{5,120}','Contoh: nama@sika.test'],
            'angkatan'=>['Angkatan','number','20\d\d|2100','Tahun 2000 sampai 2100'],
            'id_prodi'=>['Program studi','select','SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi']]],
        'dosen'=>['title'=>'Dosen','table'=>'dosen','pk'=>'nidn','fields'=>[
            'nidn'=>['NIDN','text','\d{10}','10 digit angka'],
            'nama'=>['Nama','text','.{3,100}','Minimal 3 karakter'],
            'email'=>['Email','email','.{5,120}','Contoh: nama@sika.test']]],
        'mk'=>['title'=>'Mata Kuliah','table'=>'mata_kuliah','pk'=>'kode_mk','fields'=>[
            'kode_mk'=>['Kode','text','[A-Z0-9]{3,15}','3 sampai 15 huruf besar atau angka'],
            'nama_mk'=>['Mata kuliah','text','.{3,100}','Minimal 3 karakter'],
            'sks'=>['SKS','number','[1-6]','1 sampai 6'],
            'semester'=>['Semester','number','[1-8]','1 sampai 8']]],
        'krs'=>['title'=>'KRS','table'=>'krs','pk'=>'id_krs','fields'=>[
            'nim'=>['Mahasiswa','select',"SELECT nim, CONCAT(nim,' ',nama) FROM mahasiswa ORDER BY nim"],
            'kode_mk'=>['Mata kuliah','select',"SELECT kode_mk, CONCAT(kode_mk,' ',nama_mk) FROM mata_kuliah ORDER BY kode_mk"],
            'tahun_akademik'=>['Tahun akademik','text','20\d\d/20\d\d','Contoh: 2026/2027'],
            'semester_ambil'=>['Semester','select',"SELECT 'Ganjil','Ganjil' UNION SELECT 'Genap','Genap'"]]],
        ];
    }
    static function options(string $sql): array { return q($sql)->fetchAll(PDO::FETCH_KEY_PAIR); }
    static function all(array $d): array { return q("SELECT * FROM {$d['table']} ORDER BY {$d['pk']}")->fetchAll(); }
    static function find(array $d, string $id): array|false { return q("SELECT * FROM {$d['table']} WHERE {$d['pk']}=:id", ['id'=>$id])->fetch(); }
    static function save(array $d, array $data, bool $new): void {
        $cols = array_keys($data);
        if ($new) q("INSERT INTO {$d['table']} (".implode(',',$cols).') VALUES (:'.implode(',:',$cols).')', $data);
        else {
            $set = implode(',', array_map(fn($c)=>"$c=:$c", array_diff($cols, [$d['pk']])));
            q("UPDATE {$d['table']} SET $set WHERE {$d['pk']}=:{$d['pk']}", $data);
        }
    }
    static function delete(array $d, string $id): void { q("DELETE FROM {$d['table']} WHERE {$d['pk']}=:id", ['id'=>$id]); }
    static function krs(?string $nim = null): array {
        $sql = 'SELECT k.id_krs, k.nim, m.nama, mk.nama_mk, mk.sks, k.tahun_akademik, k.semester_ambil FROM krs k
                JOIN mahasiswa m ON m.nim=k.nim JOIN mata_kuliah mk ON mk.kode_mk=k.kode_mk';
        return q($sql.($nim === null ? '' : ' WHERE k.nim=:nim').' ORDER BY k.tahun_akademik, k.nim', $nim === null ? [] : ['nim'=>$nim])->fetchAll();
    }
}
