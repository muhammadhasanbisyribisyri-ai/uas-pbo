<?php
class AngsuranController extends Controller
{
    private Angsuran $model;
    private Pembiayaan $pembiayaan;
    private AuditLog $audit;

    public function __construct()
    {
        $this->model      = new Angsuran();
        $this->pembiayaan = new Pembiayaan();
        $this->audit      = new AuditLog();
    }

    public function index(): void
    {
        $filters = [
            'q'      => trim((string)($_GET['q'] ?? '')),
            'dari'   => $this->validDate((string)($_GET['dari'] ?? '')),
            'sampai' => $this->validDate((string)($_GET['sampai'] ?? '')),
        ];
        $result = $this->model->paginate($filters, max(1, (int)($_GET['page'] ?? 1)));
        $this->view('angsuran/index', ['title' => 'Pembayaran Angsuran', 'filters' => $filters] + $result);
    }

    public function create(): void
    {
        $this->form([
            'id_pembiayaan' => (string)((int)($_GET['pembiayaan'] ?? 0) ?: ''),
            'tanggal_bayar' => date('Y-m-d'), 'nominal' => '',
        ], []);
    }

    public function store(): void
    {
        $d = [
            'id_pembiayaan' => trim((string)($_POST['id_pembiayaan'] ?? '')),
            'tanggal_bayar' => trim((string)($_POST['tanggal_bayar'] ?? '')),
            'nominal'       => preg_replace('/[.\s]/', '', trim((string)($_POST['nominal'] ?? ''))),
        ];
        $e = [];

        if (!ctype_digit($d['id_pembiayaan']) || (int)$d['id_pembiayaan'] < 1) $e['id_pembiayaan'] = 'Pilih pembiayaan.';

        if (!ctype_digit($d['nominal']))                  $e['nominal'] = 'Nominal harus berupa angka bulat (tanpa koma/huruf).';
        elseif ((float)$d['nominal'] <= 0)                $e['nominal'] = 'Nominal harus lebih dari 0.';
        elseif ((float)$d['nominal'] > 100000000000)      $e['nominal'] = 'Nominal terlalu besar.';

        $dt = DateTime::createFromFormat('Y-m-d', $d['tanggal_bayar']);
        if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_bayar']) $e['tanggal_bayar'] = 'Tanggal tidak valid.';
        elseif ($d['tanggal_bayar'] > date('Y-m-d'))             $e['tanggal_bayar'] = 'Tanggal tidak boleh di masa depan.';

        if (!$e) {
            try {
                $res = $this->model->pay((int)$d['id_pembiayaan'], $d['nominal'], $d['tanggal_bayar'], (int)Auth::id());
                $this->audit->record(Auth::id(), 'BAYAR', 'angsuran', $res['id'],
                    sprintf('Pembiayaan #%d angsuran ke-%d %s%s', $d['id_pembiayaan'], $res['ke'], rupiah($d['nominal']), $res['lunas'] ? ' (LUNAS)' : ''));
                $this->flash('success', $res['lunas']
                    ? 'Pembayaran dicatat. Pembiayaan telah LUNAS.'
                    : 'Pembayaran dicatat. Sisa kewajiban: ' . rupiah($res['sisa']) . '.');
                $this->redirect('angsuran/' . $res['id']);
            } catch (DomainException $ex) {
                $e['form'] = $ex->getMessage();
            }
        }
        http_response_code(422);
        $this->form($d, $e);
    }

    /** Bukti pembayaran siap cetak. */
    public function bukti(int $id): void
    {
        $r = $this->model->findReceipt($id) ?? abort(404, 'Data pembayaran tidak ditemukan.');
        $this->view('angsuran/bukti', ['title' => 'Bukti Pembayaran', 'r' => $r], 'print');
    }

    private function form(array $old, array $errors): void
    {
        $this->view('angsuran/form', [
            'title' => 'Catat Pembayaran Angsuran', 'old' => $old, 'errors' => $errors,
            'payable' => $this->pembiayaan->payable(),
        ]);
    }

    private function validDate(string $s): string
    {
        $dt = DateTime::createFromFormat('Y-m-d', $s);
        return ($dt && $dt->format('Y-m-d') === $s) ? $s : '';
    }
}
