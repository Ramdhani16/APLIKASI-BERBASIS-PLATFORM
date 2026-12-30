<?php
class Ctrl {
    static function view(string $view, array $data = []): void { extract($data); require __DIR__.'/../View/layout.php'; }
    static function login(): void {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = Auth::login(input($_POST,'username'), is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
            if (!$error) go('?r=home');
        }
        self::view('login', compact('error'));
    }
    static function home(): void {
        $counts = [];
        foreach (Model::defs() as $d) $counts[$d['title']] = q("SELECT COUNT(*) FROM {$d['table']}")->fetchColumn();
        self::view('home', compact('counts'));
    }
    static function list(string $m, array $d): void {
        $rows = $m === 'krs' ? Model::krs() : Model::all($d);
        $labels = [];
        foreach ($d['fields'] as $k=>$f) $labels[$k] = $f[0];
        if ($m === 'krs') $labels = ['nim'=>'NIM','nama'=>'Nama','nama_mk'=>'Mata kuliah','sks'=>'SKS','tahun_akademik'=>'Tahun','semester_ambil'=>'Semester'];
        if ($m === 'mhs') { $p = Model::options($d['fields']['id_prodi'][2]); foreach ($rows as &$r) $r['id_prodi'] = $p[$r['id_prodi']] ?? ''; unset($r); }
        self::view('list', compact('m','d','rows','labels') + ['title'=>$d['title'], 'admin'=>Auth::is('admin'), 'pk'=>$d['pk']]);
    }
    static function form(string $m, array $d): void {
        $id = input($_GET,'id'); $errors = [];
        if ($m === 'krs' && $id !== '') stop(404,'Halaman tidak ditemukan.');
        $old = $id === '' ? [] : (Model::find($d, $id) ?: stop(404,'Data tidak ditemukan.'));
        $options = [];
        foreach ($d['fields'] as $k=>$f) if ($f[1] === 'select') $options[$k] = Model::options($f[2]);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            foreach ($d['fields'] as $k=>$f) {
                $v = ($k === $d['pk'] && $id !== '') ? $id : input($_POST,$k);
                $ok = match ($f[1]) {
                    'select' => array_key_exists($v, $options[$k]),
                    'email' => filter_var($v, FILTER_VALIDATE_EMAIL) && preg_match('~^(?:'.$f[2].')$~u', $v),
                    default => (bool)preg_match('~^(?:'.$f[2].')$~u', $v),
                };
                if (!$ok) $errors[$k] = $f[0].' tidak valid.';
                $data[$k] = $v;
            }
            if (!$errors) try {
                Model::save($d, $data, $id === '');
                go("?r=list&m=$m&ok=simpan");
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errors['_'] = $ex->getCode() === '23000' ? 'Data sudah ada atau relasinya tidak valid.' : 'Data gagal disimpan.';
            }
            $old = $data;
        }
        self::view('form', compact('m','d','id','old','errors','options'));
    }
    static function delete(string $m, array $d): void {
        try { Model::delete($d, input($_POST,'id')); }
        catch (PDOException $ex) { error_log($ex->getMessage()); go("?r=list&m=$m&ok=gagal"); }
        go("?r=list&m=$m&ok=hapus");
    }
    // NIM selalu dari session, jadi mahasiswa hanya melihat datanya sendiri
    private static function saya(): array {
        return q('SELECT m.*, p.nama_prodi FROM mahasiswa m JOIN prodi p USING(id_prodi) WHERE nim=:n', ['n'=>Auth::user()['nim']])->fetch()
            ?: stop(404,'Profil tidak ditemukan.');
    }
    private static function berkasFoto(): ?string {
        $f = __DIR__.'/../../storage/foto/'.preg_replace('/[^A-Za-z0-9]/', '', (string)Auth::user()['nim']).'.jpg';
        return is_file($f) ? $f : null;
    }
    static function me(): void { self::view('me', ['p'=>self::saya(), 'adaFoto'=>(bool)self::berkasFoto()]); }
    static function mykrs(): void {
        $p = self::saya(); $errors = [];
        $mk = Model::options("SELECT kode_mk, CONCAT(kode_mk,' - ',nama_mk,' (',sks,' SKS)') FROM mata_kuliah ORDER BY kode_mk");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (input($_POST,'hapus') !== '') { // hanya baris milik sendiri
                q('DELETE FROM krs WHERE id_krs=:id AND nim=:n', ['id'=>input($_POST,'hapus'), 'n'=>$p['nim']]);
                go('?r=mykrs&ok=hapus');
            }
            $data = ['nim'=>$p['nim'], 'kode_mk'=>input($_POST,'kode_mk'), 'tahun_akademik'=>input($_POST,'tahun_akademik'), 'semester_ambil'=>input($_POST,'semester_ambil')];
            if (!array_key_exists($data['kode_mk'], $mk)) $errors[] = 'Pilih mata kuliah.';
            if (!preg_match('~^(20\d\d)/(20\d\d)$~', $data['tahun_akademik'], $t) || $t[2] - $t[1] !== 1) $errors[] = 'Tahun akademik tidak valid, contoh 2026/2027.';
            if (!in_array($data['semester_ambil'], ['Ganjil','Genap'], true)) $errors[] = 'Pilih semester.';
            if (!$errors) try {
                Model::save(Model::defs()['krs'], $data, true);
                go('?r=mykrs&ok=simpan');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errors[] = $ex->getCode() === '23000' ? 'Mata kuliah ini sudah Anda ambil pada periode tersebut.' : 'KRS gagal disimpan.';
            }
        }
        self::view('mykrs', ['p'=>$p, 'rows'=>Model::krs($p['nim']), 'mk'=>$mk, 'errors'=>$errors]);
    }
    static function foto(): void {
        $f = self::berkasFoto() ?: stop(404,'Foto belum ada.');
        header('Content-Type: image/jpeg'); header('X-Content-Type-Options: nosniff'); readfile($f);
    }
}
