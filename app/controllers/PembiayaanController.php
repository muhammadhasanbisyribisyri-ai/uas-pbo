<?php
class PembiayaanController extends Controller
{
    private Pembiayaan $model;
    private Anggota $anggota;
    private AuditLog $audit;

    public function __construct()
    {
        $this->model   = new Pembiayaan();
        $this->anggota = new Anggota();
        $this->audit   = new AuditLog();
    }

    public function index(): void
    {
        $status = (string)($_GET['status'] ?? '');
        if (!in_array($status, Pembiayaan::STATUSES, true)) $status = '';
        $q = trim((string)($_GET['q'] ?? ''));
        $result = $this->model->paginate($q, $status, max(1, (int)($_GET['page'] ?? 1)));
        $this->view('pembiayaan/index', ['title' => 'Pembiayaan', 'q' => $q, 'status' => $status] + $result);
    }

    public function create(): void
    {
        $this->form([
            'id_anggota' => (string)((int)($_GET['anggota'] ?? 0) ?: ''),
            'tanggal_pengajuan' => date('Y-m-d'), 'jumlah_pembiayaan' => '', 'tenor' => '',
            'jenis_akad' => '', 'margin_nominal' => '0',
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
        $this->audit->record(Auth::id(), 'AJUKAN', 'pembiayaan', $id,
            sprintf('%s %s, tenor %d bulan, anggota #%d', $d['jenis_akad'], rupiah($d['jumlah_pembiayaan']), $d['tenor'], $d['id_anggota']));
        $this->flash('success', 'Pengajuan pembiayaan berhasil dicatat dan menunggu persetujuan.');
        $this->redirect('pembiayaan/' . $id);
    }

    public function show(int $id): void
    {
        $pb = $this->model->findDetail($id) ?? abort(404, 'Data pembiayaan tidak ditemukan.');
        $this->view('pembiayaan/show', [
            'title' => 'Detail Pembiayaan', 'pb' => $pb, 'angsuran' => $this->model->angsuranList($id),
        ]);
    }

    public function approve(int $id): void { $this->decide($id, 'disetujui', 'SETUJUI', 'disetujui'); }
    public function reject(int $id): void  { $this->decide($id, 'ditolak',   'TOLAK',   'ditolak'); }

    private function decide(int $id, string $status, string $aksi, string $kata): void
    {
        $pb = $this->model->find($id) ?? abort(404, 'Data pembiayaan tidak ditemukan.');
        $catatan = trim((string)($_POST['catatan'] ?? ''));
        if (mb_strlen($catatan) > 255) {
            $this->flash('danger', 'Catatan maksimal 255 karakter.');
            $this->redirect("pembiayaan/$id");
        }
        if (!$this->model->decide($id, $status, (int)Auth::id(), $catatan !== '' ? $catatan : null)) {
            $this->flash('warning', 'Pengajuan ini sudah diputuskan sebelumnya.');
            $this->redirect("pembiayaan/$id");
        }
        $this->audit->record(Auth::id(), $aksi, 'pembiayaan', $id, "Pembiayaan #$id $kata" . ($catatan !== '' ? ": $catatan" : ''));
        $this->flash('success', "Pembiayaan berhasil $kata.");
        $this->redirect("pembiayaan/$id");
    }

    private function form(array $old, array $errors): void
    {
        $this->view('pembiayaan/form', [
            'title' => 'Ajukan Pembiayaan', 'old' => $old, 'errors' => $errors,
            'anggotaList' => $this->anggota->options(),
            'akadList' => APP_CONFIG['pembiayaan']['akad'],
            'tenorMin' => APP_CONFIG['pembiayaan']['tenor_min'],
            'tenorMax' => APP_CONFIG['pembiayaan']['tenor_max'],
        ]);
    }

    private function money(string $raw): string
    {
        return preg_replace('/[.\s]/', '', trim($raw));
    }

    /** @return array{0: array, 1: array} */
    private function validate(): array
    {
        $cfg = APP_CONFIG['pembiayaan'];
        $d = [
            'id_anggota'        => trim((string)($_POST['id_anggota'] ?? '')),
            'tanggal_pengajuan' => trim((string)($_POST['tanggal_pengajuan'] ?? '')),
            'jumlah_pembiayaan' => $this->money((string)($_POST['jumlah_pembiayaan'] ?? '')),
            'tenor'             => trim((string)($_POST['tenor'] ?? '')),
            'jenis_akad'        => trim((string)($_POST['jenis_akad'] ?? '')),
            'margin_nominal'    => $this->money((string)($_POST['margin_nominal'] ?? '0')),
            'id_user'           => Auth::id(),
        ];
        if ($d['margin_nominal'] === '') $d['margin_nominal'] = '0';
        $e = [];
        $max = 100000000000;

        $member = ctype_digit($d['id_anggota']) ? $this->anggota->find((int)$d['id_anggota']) : null;
        if (!$member)                          $e['id_anggota'] = 'Pilih anggota.';
        elseif ($member['status'] !== 'aktif') $e['id_anggota'] = 'Anggota nonaktif tidak dapat mengajukan pembiayaan.';

        $dt = DateTime::createFromFormat('Y-m-d', $d['tanggal_pengajuan']);
        if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_pengajuan']) $e['tanggal_pengajuan'] = 'Tanggal tidak valid.';
        elseif ($d['tanggal_pengajuan'] > date('Y-m-d'))             $e['tanggal_pengajuan'] = 'Tanggal tidak boleh di masa depan.';

        if (!ctype_digit($d['jumlah_pembiayaan']))            $e['jumlah_pembiayaan'] = 'Jumlah harus berupa angka bulat.';
        elseif ((float)$d['jumlah_pembiayaan'] <= 0)          $e['jumlah_pembiayaan'] = 'Jumlah harus lebih dari 0.';
        elseif ((float)$d['jumlah_pembiayaan'] > $max)        $e['jumlah_pembiayaan'] = 'Jumlah terlalu besar.';

        if (!ctype_digit($d['tenor']) || (int)$d['tenor'] < $cfg['tenor_min'] || (int)$d['tenor'] > $cfg['tenor_max']) {
            $e['tenor'] = "Tenor harus {$cfg['tenor_min']}-{$cfg['tenor_max']} bulan.";
        }

        if (!in_array($d['jenis_akad'], $cfg['akad'], true)) $e['jenis_akad'] = 'Pilih jenis akad.';

        if (!ctype_digit($d['margin_nominal']))               $e['margin_nominal'] = 'Margin harus berupa angka bulat (boleh 0).';
        elseif ((float)$d['margin_nominal'] > $max)           $e['margin_nominal'] = 'Margin terlalu besar.';

        // Hitung di server (nilai dari browser tidak dipercaya)
        if (!isset($e['jumlah_pembiayaan']) && !isset($e['margin_nominal']) && !isset($e['tenor'])) {
            $total = (int)$d['jumlah_pembiayaan'] + (int)$d['margin_nominal'];
            $d['total_kewajiban']   = $total;
            $d['nominal_angsuran']  = (int)ceil($total / (int)$d['tenor']);
        }
        return [$d, $e];
    }
}
