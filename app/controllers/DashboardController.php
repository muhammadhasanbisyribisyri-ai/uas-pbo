<?php
class DashboardController extends Controller
{
    public function redirectHome(): void
    {
        $this->redirect('dashboard');
    }

    public function index(): void
    {
        $anggota    = new Anggota();
        $simpanan   = new Simpanan();
        $pembiayaan = new Pembiayaan();
        $angsuran   = new Angsuran();

        $stats = [
            'anggota'    => $anggota->countAll(),
            'simpanan'   => $simpanan->total(),
            'pembiayaan' => $pembiayaan->totalDisalurkan(),
            'angsuran'   => $angsuran->total(),
            'aktif'      => $pembiayaan->countByStatus('berjalan'),
            'lunas'      => $pembiayaan->countByStatus('lunas'),
        ];

        // Grafik: 6 bulan berakhir pada bulan transaksi terbaru (atau bulan ini jika belum ada transaksi)
        $dates  = array_filter([$simpanan->latestDate(), $angsuran->latestDate()]);
        $anchor = $dates ? max($dates) : date('Y-m-d');
        $end    = (new DateTimeImmutable($anchor))->modify('first day of this month');
        $start  = $end->modify('-5 months');
        $from   = $start->format('Y-m-d');
        $to     = $end->modify('last day of this month')->format('Y-m-d');

        $sMon = $simpanan->monthlyTotals($from, $to);
        $aMon = $angsuran->monthlyTotals($from, $to);
        $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $chart = ['labels' => [], 'simpanan' => [], 'angsuran' => []];
        for ($i = 0; $i < 6; $i++) {
            $m = $start->modify("+$i months");
            $key = $m->format('Y-m');
            $chart['labels'][]   = $bulan[(int)$m->format('n')] . ' ' . $m->format('Y');
            $chart['simpanan'][] = (float)($sMon[$key] ?? 0);
            $chart['angsuran'][] = (float)($aMon[$key] ?? 0);
        }

        // Transaksi terbaru: gabungan simpanan + angsuran
        $recent = [];
        foreach ($simpanan->recent(8) as $r) {
            $recent[] = ['tanggal' => $r['tanggal'], 'nama' => $r['nama_anggota'], 'nominal' => $r['nominal'],
                         'label' => Simpanan::label($r['jenis']), 'tipe' => 'simpanan'];
        }
        foreach ($angsuran->recent(8) as $r) {
            $recent[] = ['tanggal' => $r['tanggal'], 'nama' => $r['nama_anggota'], 'nominal' => $r['nominal'],
                         'label' => 'Angsuran ke-' . $r['angsuran_ke'], 'tipe' => 'angsuran'];
        }
        usort($recent, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));
        $recent = array_slice($recent, 0, 8);

        $this->view('dashboard/index', [
            'title'  => 'Dashboard',
            'stats'  => $stats,
            'chart'  => $chart,
            'recent' => $recent,
            'chartRange' => $chart['labels'][0] . ' - ' . $chart['labels'][5],
        ]);
    }
}
