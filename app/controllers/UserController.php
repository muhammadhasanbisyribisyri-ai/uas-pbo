<?php
/** Semua rute controller ini dibatasi role admin di config/routes.php (dicek di backend oleh Router). */
class UserController extends Controller
{
    private User $model;
    private AuditLog $audit;

    public function __construct()
    {
        $this->model = new User();
        $this->audit = new AuditLog();
    }

    public function index(): void
    {
        $this->view('users/index', ['title' => 'Manajemen Pengguna', 'users' => $this->model->all()]);
    }

    public function create(): void
    {
        $this->form('Tambah Pengguna', ['nama_lengkap' => '', 'username' => '', 'role' => 'petugas', 'status' => 'aktif'], [], url('users/store'));
    }

    public function store(): void
    {
        [$d, $errors] = $this->validate(null);
        if ($errors) {
            http_response_code(422);
            $this->form('Tambah Pengguna', $d, $errors, url('users/store'));
            return;
        }
        $id = $this->model->create($d);
        $this->audit->record(Auth::id(), 'TAMBAH', 'users', $id, "Pengguna baru: {$d['username']} ({$d['role']})");
        $this->flash('success', 'Pengguna berhasil ditambahkan.');
        $this->redirect('users');
    }

    public function edit(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Pengguna tidak ditemukan.');
        $this->form('Edit Pengguna', $row, [], url("users/$id/update"), $id === Auth::id());
    }

    public function update(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Pengguna tidak ditemukan.');
        [$d, $errors] = $this->validate($row);
        if ($errors) {
            http_response_code(422);
            $d['id_user'] = $id;
            $this->form('Edit Pengguna', $d, $errors, url("users/$id/update"), $id === Auth::id());
            return;
        }
        $this->model->update($id, $d);
        $this->audit->record(Auth::id(), 'UBAH', 'users', $id,
            "Ubah pengguna: {$d['username']} ({$d['role']}, {$d['status']})" . ($d['password'] !== '' ? ', password diganti' : ''));
        $this->flash('success', 'Data pengguna berhasil diperbarui.');
        $this->redirect('users');
    }

    public function destroy(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Pengguna tidak ditemukan.');
        if ($id === Auth::id()) {
            $this->flash('danger', 'Anda tidak dapat menghapus akun yang sedang Anda pakai.');
            $this->redirect('users');
        }
        if ($row['role'] === 'admin' && $row['status'] === 'aktif' && $this->model->countActiveAdmins($id) === 0) {
            $this->flash('danger', 'Tidak dapat menghapus admin aktif terakhir.');
            $this->redirect('users');
        }
        if ($this->model->hasActivity($id)) {
            $this->flash('warning', 'Pengguna ini sudah memiliki riwayat aktivitas/transaksi sehingga tidak dapat dihapus. Ubah statusnya menjadi Nonaktif.');
            $this->redirect('users');
        }
        $this->model->delete($id);
        $this->audit->record(Auth::id(), 'HAPUS', 'users', $id, "Hapus pengguna: {$row['username']}");
        $this->flash('success', 'Pengguna berhasil dihapus.');
        $this->redirect('users');
    }

    private function form(string $title, array $user, array $errors, string $action, bool $self = false): void
    {
        $this->view('users/form', compact('title', 'user', 'errors', 'action', 'self'));
    }

    /** @return array{0: array, 1: array} */
    private function validate(?array $existing): array
    {
        $id = $existing ? (int)$existing['id_user'] : 0;
        $d = [
            'nama_lengkap' => trim((string)($_POST['nama_lengkap'] ?? '')),
            'username'     => trim((string)($_POST['username'] ?? '')),
            'password'     => (string)($_POST['password'] ?? ''),
            'role'         => trim((string)($_POST['role'] ?? '')),
            'status'       => trim((string)($_POST['status'] ?? '')),
        ];
        // Akun sendiri: role & status tidak boleh diubah (cegah terkunci)
        if ($existing && $id === Auth::id()) {
            $d['role']   = $existing['role'];
            $d['status'] = $existing['status'];
        }
        $e = [];

        if ($d['nama_lengkap'] === '')                  $e['nama_lengkap'] = 'Nama lengkap wajib diisi.';
        elseif (mb_strlen($d['nama_lengkap']) > 100)    $e['nama_lengkap'] = 'Nama maksimal 100 karakter.';

        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $d['username'])) $e['username'] = 'Username 3-50 karakter: huruf, angka, titik, atau underscore.';
        elseif ($this->model->usernameTaken($d['username'], $id))   $e['username'] = 'Username sudah dipakai.';

        if ($existing === null && $d['password'] === '') $e['password'] = 'Password wajib diisi.';
        elseif ($d['password'] !== '' && (strlen($d['password']) < 8 || strlen($d['password']) > 72)) {
            $e['password'] = 'Password 8-72 karakter.';
        }

        if (!in_array($d['role'], ['admin', 'petugas'], true))    $e['role'] = 'Pilih role.';
        if (!in_array($d['status'], ['aktif', 'nonaktif'], true)) $e['status'] = 'Pilih status.';

        // Harus selalu ada minimal satu admin aktif
        if ($existing && $existing['role'] === 'admin' && $existing['status'] === 'aktif'
            && ($d['role'] !== 'admin' || $d['status'] !== 'aktif')
            && $this->model->countActiveAdmins($id) === 0) {
            $e['role'] = 'Harus ada minimal satu admin aktif.';
        }
        return [$d, $e];
    }
}
