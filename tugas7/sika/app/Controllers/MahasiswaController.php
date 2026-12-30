<?php

/** Mengoordinasikan request: method, input, validasi, Model, lalu View atau redirect. */
class MahasiswaController
{
    public function __construct(private MahasiswaModel $model) {}

    public function index(): void
    {
        $messages = [
            'tambah' => 'Data mahasiswa berhasil ditambahkan.',
            'ubah' => 'Data mahasiswa berhasil diperbarui.',
            'hapus' => 'Data mahasiswa berhasil dihapus.',
        ];
        $status = $this->input($_GET, 'status');
        $message = $messages[$status] ?? null;
        $mahasiswa = $this->model->all();

        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $data = ['nim' => '', 'nama' => '', 'email' => '', 'angkatan' => '', 'id_prodi' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (array_keys($data) as $key) {
                $data[$key] = $this->input($_POST, $key);
            }
            $errors = $this->validate($data);

            if (!$errors) {
                try {
                    $this->model->create($data);
                    $this->redirect('tambah');
                } catch (PDOException $ex) {
                    $errors[] = $this->databaseMessage($ex);
                }
            }
        }

        $prodi = $this->model->prodiOptions();
        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    public function edit(): void
    {
        $data = $this->model->find($this->input($_GET, 'nim'));

        if ($data === null) {
            http_response_code(404);
            echo 'Data mahasiswa tidak ditemukan.';
            return;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // NIM sengaja tidak diambil dari POST: identifier tidak boleh berubah.
            foreach (['nama', 'email', 'angkatan', 'id_prodi'] as $key) {
                $data[$key] = $this->input($_POST, $key);
            }
            $errors = $this->validate($data);

            if (!$errors) {
                try {
                    $this->model->update($data);
                    $this->redirect('ubah');
                } catch (PDOException $ex) {
                    $errors[] = $this->databaseMessage($ex);
                }
            }
        }

        $prodi = $this->model->prodiOptions();
        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Method tidak diizinkan.';
            return;
        }

        $nim = $this->input($_POST, 'nim');

        if ($nim === '') {
            http_response_code(400);
            echo 'NIM tidak valid.';
            return;
        }

        $this->model->delete($nim);
        $this->redirect('hapus');
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['nim'] === '') $errors[] = 'NIM wajib diisi.';
        if (mb_strlen($data['nim']) > 20) $errors[] = 'NIM maksimal 20 karakter.';
        if (mb_strlen($data['nama']) < 3) $errors[] = 'Nama minimal 3 karakter.';
        if (mb_strlen($data['nama']) > 100) $errors[] = 'Nama maksimal 100 karakter.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 120) {
            $errors[] = 'Format email tidak valid.';
        }
        if (filter_var($data['angkatan'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 2000, 'max_range' => 2100],
        ]) === false) {
            $errors[] = 'Angkatan tidak valid.';
        }
        if (!ctype_digit((string) $data['id_prodi'])) $errors[] = 'Program studi tidak valid.';

        return $errors;
    }

    /** Nilai non-string (mis. nim[]=x) diperlakukan sebagai kosong. */
    private function input(array $source, string $key): string
    {
        $value = $source[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function databaseMessage(PDOException $ex): string
    {
        error_log($ex->getMessage());

        return match ($ex->errorInfo[1] ?? 0) {
            1062 => 'NIM atau email sudah digunakan.',
            1452 => 'Program studi tidak tersedia.',
            default => 'Data gagal disimpan.',
        };
    }

    /** Post/Redirect/Get. */
    private function redirect(string $status): never
    {
        header('Location: index.php?action=index&status=' . $status);
        exit;
    }
}
