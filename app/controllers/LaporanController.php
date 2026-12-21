<?php
class LaporanController extends Controller
{
    private const JENIS = ['anggota', 'simpanan', 'pembiayaan', 'angsuran'];
    private Laporan $model;
    private Anggota $anggota;

    public function __construct()
    {
        $this->model   = new Laporan();
        $this->anggota = new Anggota();
    }

    public function index(): void
    {
        $this->view('laporan/index', ['title' => 'Laporan']);
    }

    public function show(string $jenis): void
    {
        if (!in_array($jenis, self::JENIS, true)) abort(404, 'Jenis laporan tidak ditemukan.');

        $cfg = $this->config($jenis);
        $anggotaOpts = [];
        foreach ($this->anggota->optionsAll() as $a) {
            $anggotaOpts[(int)$a['id_anggota']] = $a['kode_anggota'] . ' - ' . $a['nama_anggota'];
        }

        $dari   = $this->validDate((string)($_GET['dari'] ?? ''));
        $sampai = $this->validDate((string)($_GET['sampai'] ?? ''));
        if ($dari !== '' && $sampai !== '' && $dari > $sampai) [$dari, $sampai] = [$sampai, $dari];

        $ang  = (string)($_GET['anggota'] ?? '');
        $opsi = (string)($_GET['opsi'] ?? '');
        $f = [
            'dari'    => $dari,
            'sampai'  => $sampai,
            'anggota' => (ctype_digit($ang) && isset($anggotaOpts[(int)$ang])) ? $ang : '',
            'opsi'    => ($cfg['opsi'] && isset($cfg['opsi']['options'][$opsi])) ? $opsi : '',
        ];

        $rows = $this->model->$jenis($f);   // aman: $jenis sudah di-whitelist

        // Deskripsi filter untuk kepala laporan cetak
        $desc = [];
        if ($f['dari'] !== '' || $f['sampai'] !== '') {
            $desc[] = $cfg['dateLabel'] . ': ' . ($f['dari'] !== '' ? tgl_id($f['dari']) : 'awal') . ' s.d. ' . ($f['sampai'] !== '' ? tgl_id($f['sampai']) : 'sekarang');
        }
        if ($f['anggota'] !== '') $desc[] = 'Anggota: ' . $anggotaOpts[(int)$f['anggota']];
        if ($f['opsi'] !== '')    $desc[] = $cfg['opsi']['label'] . ': ' . $cfg['opsi']['options'][$f['opsi']];

        $cetak = ($_GET['cetak'] ?? '') === '1';
        $this->view('laporan/show', [
            'title' => $cfg['title'], 'jenis' => $jenis, 'cfg' => $cfg, 'f' => $f, 'rows' => $rows,
            'summary' => ($cfg['summary'])($rows), 'anggotaOpts' => $anggotaOpts, 'desc' => $desc,
            'cetak' => $cetak, 'truncated' => count($rows) >= Laporan::LIMIT,
        ], $cetak ? 'print' : 'main');
    }

    private function validDate(string $s): string
    {
        $dt = DateTime::createFromFormat('Y-m-d', $s);
        return ($dt && $dt->format('Y-m-d') === $s) ? $s : '';
    }

    /** Definisi kolom, filter, dan ringkasan tiap laporan. */
    private function config(string $jenis): array
    {
        $sum = fn(array $rows, string $key) => array_sum(array_map(fn($r) => (float)$r[$key], $rows));
        $jk  = fn($r) => $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';

        return match ($jenis) {
            'anggota' => [
                'title' => 'Laporan Data Anggota', 'dateLabel' => 'Tanggal bergabung',
                'opsi' => ['label' => 'Status', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
                'columns' => [
                    ['label' => 'Kode',      'value' => fn($r) => $r['kode_anggota']],
                    ['label' => 'Nama',      'value' => fn($r) => $r['nama_anggota']],
                    ['label' => 'JK',        'value' => $jk],
                    ['label' => 'Telepon',   'value' => fn($r) => $r['no_telepon']],
                    ['label' => 'Alamat',    'value' => fn($r) => $r['alamat']],
                    ['label' => 'Bergabung', 'value' => fn($r) => tgl_id($r['tanggal_bergabung'])],
                    ['label' => 'Status',    'value' => fn($r) => ucfirst($r['status'])],
                    ['label' => 'Total Simpanan', 'align' => 'end', 'value' => fn($r) => rupiah($r['total_simpanan'])],
                ],
                'summary' => fn($rows) => [
                    'Jumlah anggota' => (string)count($rows),
                    'Anggota aktif'  => (string)count(array_filter($rows, fn($r) => $r['status'] === 'aktif')),
                    'Total simpanan' => rupiah($sum($rows, 'total_simpanan')),
                ],
            ],
            'simpanan' => [
                'title' => 'Laporan Simpanan', 'dateLabel' => 'Tanggal transaksi',
                'opsi' => ['label' => 'Jenis simpanan', 'options' => Simpanan::JENIS_LABEL],
                'columns' => [
                    ['label' => 'Tanggal',  'value' => fn($r) => tgl_id($r['tanggal_transaksi'])],
                    ['label' => 'Kode',     'value' => fn($r) => $r['kode_anggota']],
                    ['label' => 'Anggota',  'value' => fn($r) => $r['nama_anggota']],
                    ['label' => 'Jenis',    'value' => fn($r) => Simpanan::label($r['jenis_simpanan'])],
                    ['label' => 'Nominal',  'align' => 'end', 'value' => fn($r) => rupiah($r['nominal'])],
                    ['label' => 'Keterangan', 'value' => fn($r) => $r['keterangan'] ?? '-'],
                    ['label' => 'Dicatat oleh', 'value' => fn($r) => $r['pencatat'] ?? '-'],
                ],
                'summary' => function ($rows) {
                    $per = array_fill_keys(Simpanan::JENIS, 0.0);
                    foreach ($rows as $r) {
                        $j = $r['jenis_simpanan'];
                        $per[$j] = ($per[$j] ?? 0.0) + (float)$r['nominal'];
                    }
                    $out = ['Jumlah transaksi' => (string)count($rows)];
                    foreach (Simpanan::JENIS_LABEL as $k => $label) {
                        $out[$label] = rupiah($per[$k] ?? 0.0);
                    }
                    $out['TOTAL'] = rupiah(array_sum($per));
                    return $out;
                },
            ],
            'pembiayaan' => [
                'title' => 'Laporan Pembiayaan', 'dateLabel' => 'Tanggal pengajuan',
                'opsi' => ['label' => 'Status', 'options' => Pembiayaan::STATUS_LABEL],
                'columns' => [
                    ['label' => 'ID',        'value' => fn($r) => '#' . $r['id_pembiayaan']],
                    ['label' => 'Tanggal',   'value' => fn($r) => tgl_id($r['tanggal_pengajuan'])],
                    ['label' => 'Anggota',   'value' => fn($r) => $r['nama_anggota'] . ' (' . $r['kode_anggota'] . ')'],
                    ['label' => 'Akad',      'value' => fn($r) => $r['jenis_akad']],
                    ['label' => 'Pembiayaan','align' => 'end', 'value' => fn($r) => rupiah($r['jumlah_pembiayaan'])],
                    ['label' => 'Margin',    'align' => 'end', 'value' => fn($r) => rupiah($r['margin_nominal'])],
                    ['label' => 'Total Kewajiban', 'align' => 'end', 'value' => fn($r) => rupiah($r['total_kewajiban'])],
                    ['label' => 'Tenor',     'value' => fn($r) => $r['tenor'] . ' bln'],
                    ['label' => 'Status',    'value' => fn($r) => Pembiayaan::STATUS_LABEL[$r['status']]],
                    ['label' => 'Sisa',      'align' => 'end', 'value' => fn($r) => in_array($r['status'], ['menunggu', 'ditolak'], true)
                        ? '-' : rupiah(max(0, (float)$r['total_kewajiban'] - (float)$r['dibayar']))],
                ],
                'summary' => function ($rows) {
                    $disalurkan = array_filter($rows, fn($r) => in_array($r['status'], ['disetujui', 'berjalan', 'lunas'], true));
                    $pokok = array_sum(array_map(fn($r) => (float)$r['jumlah_pembiayaan'], $disalurkan));
                    $kewajiban = array_sum(array_map(fn($r) => (float)$r['total_kewajiban'], $disalurkan));
                    $dibayar = array_sum(array_map(fn($r) => (float)$r['dibayar'], $disalurkan));
                    return [
                        'Jumlah pengajuan' => (string)count($rows),
                        'Total pembiayaan disetujui' => rupiah($pokok),
                        'Total kewajiban' => rupiah($kewajiban),
                        'Total sisa kewajiban' => rupiah(max(0, $kewajiban - $dibayar)),
                    ];
                },
            ],
            'angsuran' => [
                'title' => 'Laporan Pembayaran Angsuran', 'dateLabel' => 'Tanggal pembayaran', 'opsi' => null,
                'columns' => [
                    ['label' => 'ID Bayar', 'value' => fn($r) => 'BYR-' . sprintf('%06d', $r['id_angsuran'])],
                    ['label' => 'Tanggal',  'value' => fn($r) => tgl_id($r['tanggal_bayar'])],
                    ['label' => 'Anggota',  'value' => fn($r) => $r['nama_anggota'] . ' (' . $r['kode_anggota'] . ')'],
                    ['label' => 'Pembiayaan', 'value' => fn($r) => '#' . $r['id_pembiayaan'] . ' - ' . $r['jenis_akad']],
                    ['label' => 'Angsuran ke', 'value' => fn($r) => $r['angsuran_ke'] . ' / ' . $r['tenor']],
                    ['label' => 'Nominal',  'align' => 'end', 'value' => fn($r) => rupiah($r['nominal_bayar'])],
                    ['label' => 'Sisa',     'align' => 'end', 'value' => fn($r) => rupiah($r['sisa_kewajiban'])],
                    ['label' => 'Status',   'value' => fn($r) => $r['status'] === 'lunas' ? 'Lunas' : 'Belum lunas'],
                ],
                'summary' => fn($rows) => [
                    'Jumlah pembayaran' => (string)count($rows),
                    'Total diterima' => rupiah($sum($rows, 'nominal_bayar')),
                ],
            ],
        };
    }
}
