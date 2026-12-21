<?php
class SimpananController extends Controller
{
    private Simpanan $model;
    private Anggota $anggota;
    private AuditLog $audit;

    public function __construct()
    {
        $this->model   = new Simpanan();
        $this->anggota = new Anggota();
        $this->audit   = new AuditLog();
    }

    public function index(): void
    {
        $jenis = (string)($_GET['jenis'] ?? '');
        $filters = [
            'q'      => trim((string)($_GET['q'] ?? '')),
            'jenis'  => in_array($jenis, Simpanan::JENIS, true) ? $jenis : '',
            'dari'   => $this->validDate((string)($_GET['dari'] ?? '')),
            'sampai' => $this->validDate((string)($_GET['sampai'] ?? '')),
        ];
        $result = $this->model->paginate($filters, max(1, (int)($_GET['page'] ?? 1)));
        $this->view('simpanan/index', ['title' => 'Simpanan', 'filters' => $filters] + $result);
    }

    public function create(): void
    {
        $this->form([
            'id_anggota' => (string)(int)($_GET['anggota'] ?? 0) ?: '',
            'jenis_simpanan' => '', 'nominal' => '',
            'tanggal_transaksi' => date('Y-m-d'), 'keterangan' => '',
        ], []);
    }

    public function store(): void
    {
        [$d, $errors] = $this->validate();
        if ($errors) {
            http_response_code(422);
            $this->form($d, $errors);
            return;
        }
        $id = $this->model->create($d);
        $this->audit->record(Auth::id(), 'TAMBAH', 'simpanan', $id,
            sprintf('%s %s, anggota #%d', Simpanan::label($d['jenis_simpanan']), rupiah($d['nominal']), $d['id_anggota']));
        $this->flash('success', 'Transaksi simpanan berhasil dicatat.');
        $this->redirect('simpanan/anggota/' . $d['id_anggota']);
    }

    /** Riwayat dan total simpanan satu anggota. */
    public function riwayat(int $id): void
    {
        $anggota = $this->anggota->find($id) ?? abort(404, 'Anggota tidak ditemukan.');
        $this->view('simpanan/riwayat', [
            'title'   => 'Riwayat Simpanan',
            'anggota' => $anggota,
            'totals'  => $this->model->totalsByMember($id),
            'rows'    => $this->model->historyByMember($id),
        ]);
    }

    private function form(array $old, array $errors): void
    {
        $this->view('simpanan/form', [
            'title' => 'Catat Simpanan', 'old' => $old, 'errors' => $errors,
            'anggotaList' => $this->anggota->options(),
        ]);
    }

    private function validDate(string $s): string
    {
        $dt = DateTime::createFromFormat('Y-m-d', $s);
        return ($dt && $dt->format('Y-m-d') === $s) ? $s : '';
    }

    /** @return array{0: array, 1: array} */
    private function validate(): array
    {
        $d = [
            'id_anggota'        => trim((string)($_POST['id_anggota'] ?? '')),
            'jenis_simpanan'    => trim((string)($_POST['jenis_simpanan'] ?? '')),
            'nominal'           => preg_replace('/[.\s]/', '', trim((string)($_POST['nominal'] ?? ''))),
            'tanggal_transaksi' => trim((string)($_POST['tanggal_transaksi'] ?? '')),
            'keterangan'        => trim((string)($_POST['keterangan'] ?? '')),
            'id_user'           => Auth::id(),
        ];
        $e = [];

        $member = ctype_digit($d['id_anggota']) ? $this->anggota->find((int)$d['id_anggota']) : null;
        if (!$member)                              $e['id_anggota'] = 'Pilih anggota.';
        elseif ($member['status'] !== 'aktif')     $e['id_anggota'] = 'Anggota nonaktif tidak dapat menerima transaksi.';

        if (!in_array($d['jenis_simpanan'], Simpanan::JENIS, true)) $e['jenis_simpanan'] = 'Pilih jenis simpanan.';

        if (!ctype_digit($d['nominal']))                      $e['nominal'] = 'Nominal harus berupa angka bulat (tanpa koma/huruf).';
        elseif ((float)$d['nominal'] <= 0)                    $e['nominal'] = 'Nominal harus lebih dari 0.';
        elseif ((float)$d['nominal'] > 100000000000)          $e['nominal'] = 'Nominal terlalu besar (maksimal Rp 100.000.000.000).';

        $dt = DateTime::createFromFormat('Y-m-d', $d['tanggal_transaksi']);
        if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_transaksi']) $e['tanggal_transaksi'] = 'Tanggal tidak valid.';
        elseif ($d['tanggal_transaksi'] > date('Y-m-d'))             $e['tanggal_transaksi'] = 'Tanggal tidak boleh di masa depan.';

        if (mb_strlen($d['keterangan']) > 255) $e['keterangan'] = 'Keterangan maksimal 255 karakter.';

        return [$d, $e];
    }
}
