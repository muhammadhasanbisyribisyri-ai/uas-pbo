<?php
class AnggotaController extends Controller
{
    private Anggota $model;
    private AuditLog $audit;

    public function __construct()
    {
        $this->model = new Anggota();
        $this->audit = new AuditLog();
    }

    public function index(): void
    {
        $q      = trim((string)($_GET['q'] ?? ''));
        $status = (string)($_GET['status'] ?? '');
        if (!in_array($status, ['aktif', 'nonaktif'], true)) $status = '';
        $page   = max(1, (int)($_GET['page'] ?? 1));

        $result = $this->model->paginate($q, $status, $page);
        $this->view('anggota/index', ['title' => 'Data Anggota', 'q' => $q, 'status' => $status] + $result);
    }

    public function create(): void
    {
        $this->form('Tambah Anggota', [
            'nama_anggota' => '', 'jenis_kelamin' => '', 'alamat' => '', 'no_telepon' => '',
            'tanggal_bergabung' => date('Y-m-d'), 'status' => 'aktif',
        ], [], url('anggota/store'));
    }

    public function store(): void
    {
        [$data, $errors] = $this->validate();
        if ($errors) {
            http_response_code(422);
            $this->form('Tambah Anggota', $data, $errors, url('anggota/store'));
            return;
        }
        $id = $this->model->create($data);
        $this->audit->record(Auth::id(), 'TAMBAH', 'anggota', $id, 'Anggota baru: ' . $data['nama_anggota']);
        $this->flash('success', 'Anggota berhasil ditambahkan.');
        $this->redirect('anggota');
    }

    public function edit(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Anggota tidak ditemukan.');
        $this->form('Edit Anggota', $row, [], url("anggota/$id/update"), $row['kode_anggota']);
    }

    public function update(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Anggota tidak ditemukan.');
        [$data, $errors] = $this->validate();
        if ($errors) {
            http_response_code(422);
            $this->form('Edit Anggota', $data, $errors, url("anggota/$id/update"), $row['kode_anggota']);
            return;
        }
        $this->model->update($id, $data);
        $this->audit->record(Auth::id(), 'UBAH', 'anggota', $id, 'Ubah data: ' . $data['nama_anggota']);
        $this->flash('success', 'Data anggota berhasil diperbarui.');
        $this->redirect('anggota');
    }

    /** Hanya admin (dibatasi di routes.php). */
    public function destroy(int $id): void
    {
        $row = $this->model->find($id) ?? abort(404, 'Anggota tidak ditemukan.');
        if ($this->model->hasRelations($id)) {
            $this->flash('warning', 'Anggota tidak dapat dihapus karena sudah memiliki transaksi simpanan/pembiayaan. Ubah statusnya menjadi Nonaktif.');
            $this->redirect('anggota');
        }
        $this->model->delete($id);
        $this->audit->record(Auth::id(), 'HAPUS', 'anggota', $id, 'Hapus: ' . $row['nama_anggota'] . ' (' . $row['kode_anggota'] . ')');
        $this->flash('success', 'Anggota berhasil dihapus.');
        $this->redirect('anggota');
    }

    private function form(string $title, array $anggota, array $errors, string $action, ?string $kode = null): void
    {
        $this->view('anggota/form', compact('title', 'anggota', 'errors', 'action', 'kode'));
    }

    /** @return array{0: array, 1: array} [data bersih, error] */
    private function validate(): array
    {
        $d = [];
        foreach (['nama_anggota', 'jenis_kelamin', 'alamat', 'no_telepon', 'tanggal_bergabung', 'status'] as $f) {
            $d[$f] = trim((string)($_POST[$f] ?? ''));
        }
        $e = [];

        if ($d['nama_anggota'] === '')                    $e['nama_anggota'] = 'Nama wajib diisi.';
        elseif (mb_strlen($d['nama_anggota']) > 100)      $e['nama_anggota'] = 'Nama maksimal 100 karakter.';

        if (!in_array($d['jenis_kelamin'], ['L', 'P'], true)) $e['jenis_kelamin'] = 'Pilih jenis kelamin.';

        if ($d['alamat'] === '')                          $e['alamat'] = 'Alamat wajib diisi.';
        elseif (mb_strlen($d['alamat']) > 500)            $e['alamat'] = 'Alamat maksimal 500 karakter.';

        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $d['no_telepon'])) $e['no_telepon'] = 'Nomor telepon tidak valid (8-20 karakter: angka, +, -, spasi).';

        $dt = DateTime::createFromFormat('Y-m-d', $d['tanggal_bergabung']);
        if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_bergabung']) $e['tanggal_bergabung'] = 'Tanggal tidak valid.';
        elseif ($d['tanggal_bergabung'] > date('Y-m-d'))             $e['tanggal_bergabung'] = 'Tanggal tidak boleh di masa depan.';

        if (!in_array($d['status'], ['aktif', 'nonaktif'], true)) $e['status'] = 'Pilih status keanggotaan.';

        return [$d, $e];
    }
}
