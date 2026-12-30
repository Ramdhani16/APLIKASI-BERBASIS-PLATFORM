<?php
class MahasiswaController {
    private array $d;
    public function __construct(private MahasiswaModel $model) { $this->d = Model::defs()['mhs']; }
    public function index(): void {
        $labels = array_map(fn($f) => $f[0], $this->d['fields']);
        Ctrl::view('list', ['m'=>'mhs', 'd'=>$this->d, 'rows'=>$this->model->all(), 'labels'=>$labels,
            'title'=>'Mahasiswa', 'admin'=>Auth::is('admin'), 'pk'=>'nim']);
    }
    public function create(): void { $this->form('', []); }
    public function edit(string $nim): void {
        $this->form($nim, $this->model->find($nim) ?? stop(404, 'Data tidak ditemukan.'));
    }
    public function delete(string $nim): void {
        try { $this->model->delete($nim); }
        catch (PDOException $ex) { error_log($ex->getMessage()); go('?r=list&m=mhs&ok=gagal'); }
        go('?r=list&m=mhs&ok=hapus');
    }
    private function form(string $id, array $old): void {
        $options = ['id_prodi'=>Model::options($this->d['fields']['id_prodi'][2])];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            foreach ($this->d['fields'] as $k=>$f) $data[$k] = input($_POST, $k);
            if ($id !== '') $data['nim'] = $id;
            $errors = $this->validate($data, $options['id_prodi']);
            if (!$errors) try {
                $id === '' ? $this->model->create($data) : $this->model->update($data);
                go('?r=list&m=mhs&ok=simpan');
            } catch (PDOException $ex) {
                error_log($ex->getMessage());
                $errors['_'] = $ex->getCode() === '23000' ? 'NIM atau email sudah digunakan.' : 'Data gagal disimpan.';
            }
            $old = $data;
        }
        Ctrl::view('form', ['m'=>'mhs', 'd'=>$this->d, 'id'=>$id, 'old'=>$old, 'errors'=>$errors, 'options'=>$options]);
    }
    private function validate(array $data, array $prodi): array {
        $errors = [];
        foreach ($this->d['fields'] as $k=>$f) {
            $ok = $f[1] === 'select' ? array_key_exists($data[$k], $prodi) : (bool)preg_match('~^(?:'.$f[2].')$~u', $data[$k]);
            if ($k === 'email') $ok = $ok && filter_var($data[$k], FILTER_VALIDATE_EMAIL);
            if (!$ok) $errors[$k] = $f[0].' tidak valid.';
        }
        return $errors;
    }
}
