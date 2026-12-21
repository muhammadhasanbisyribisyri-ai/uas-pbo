<?php
$user = Auth::user();
$cards = [
  ['Total Anggota',          $stats['anggota'],              'bi-people-fill',      'icon-green',  false],
  ['Total Simpanan',         rupiah($stats['simpanan']),     'bi-wallet2',          'icon-gold',   true],
  ['Total Pembiayaan',       rupiah($stats['pembiayaan']),   'bi-cash-coin',        'icon-blue',   true],
  ['Total Angsuran Diterima',rupiah($stats['angsuran']),     'bi-receipt',          'icon-teal',   true],
  ['Pembiayaan Aktif',       $stats['aktif'],                'bi-hourglass-split',  'icon-purple', false],
  ['Pembiayaan Lunas',       $stats['lunas'],                'bi-check-circle-fill','icon-green',  false],
];
?>
<div class="card hero-banner mb-4">
  <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <span class="hero-badge mb-2"><i class="bi bi-moon-stars-fill"></i> <?= e(APP_CONFIG['app']['name']) ?></span>
      <h4 class="welcome-title fw-bold mb-1">Assalamu'alaikum, <span class="welcome-name"><?= e($user['nama']) ?></span></h4>
      <p class="mb-0 small opacity-75">Pantau ringkasan simpanan, pembiayaan syariah, dan pembayaran angsuran hari ini (<?= e(tgl_id(date('Y-m-d'))) ?>).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="<?= url('simpanan/create') ?>" class="btn btn-gold btn-sm px-3 py-2"><i class="bi bi-wallet2 me-1"></i> Catat Simpanan</a>
      <a href="<?= url('pembiayaan/create') ?>" class="btn btn-hero-glass btn-sm px-3 py-2"><i class="bi bi-cash-coin me-1"></i> Ajukan Pembiayaan</a>
      <a href="<?= url('angsuran/create') ?>" class="btn btn-hero-glass btn-sm px-3 py-2"><i class="bi bi-receipt me-1"></i> Bayar Angsuran</a>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($cards as [$label, $value, $icon, $cls, $money]): ?>
    <div class="col-12 col-sm-6 col-xl-4">
      <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon <?= $cls ?>"><i class="bi <?= $icon ?>"></i></div>
        <div class="min-w-0">
          <div class="stat-label"><?= e($label) ?></div>
          <div class="stat-value"><?= e($value) ?></div>
        </div>
      </div></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-clean h-100">
      <div class="card-header">Grafik Transaksi (<?= e($chartRange) ?>)</div>
      <div class="card-body"><div style="height:320px"><canvas id="trxChart"></canvas></div></div>
      <div class="card-footer bg-transparent small text-muted border-0 pt-0 pb-3 px-4"><i class="bi bi-info-circle me-1 text-green"></i>Menampilkan 6 bulan hingga bulan transaksi terakhir yang tercatat.</div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-clean h-100">
      <div class="card-header">Transaksi Terbaru</div>
      <div class="card-body py-2">
        <?php if (!$recent): ?>
          <p class="text-muted my-3 text-center">Belum ada transaksi.</p>
        <?php endif; ?>
        <?php foreach ($recent as $t): ?>
          <div class="trx-item">
            <div class="stat-icon <?= $t['tipe'] === 'simpanan' ? 'icon-gold' : 'icon-teal' ?>" style="width:42px;height:42px;font-size:1.1rem;border-radius:0.75rem">
              <i class="bi <?= $t['tipe'] === 'simpanan' ? 'bi-wallet2' : 'bi-receipt' ?>"></i>
            </div>
            <div class="flex-grow-1 min-w-0">
              <div class="fw-semibold text-truncate"><?= e($t['nama']) ?></div>
              <div class="small text-muted"><?= e($t['label']) ?> &middot; <?= e(tgl_id($t['tanggal'])) ?></div>
            </div>
            <div class="fw-semibold text-green text-nowrap"><?= e(rupiah($t['nominal'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const chartData = <?= json_encode($chart, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const rp = v => 'Rp ' + Number(v).toLocaleString('id-ID');
const canvas = document.getElementById('trxChart');
const ctx = canvas.getContext('2d');
const gradGreen = ctx.createLinearGradient(0, 0, 0, 320);
gradGreen.addColorStop(0, '#18b96b');
gradGreen.addColorStop(0.55, '#0d8c83');
gradGreen.addColorStop(1, '#064b29');
const gradGold = ctx.createLinearGradient(0, 0, 0, 320);
gradGold.addColorStop(0, '#ffe066');
gradGold.addColorStop(0.55, '#d4a41c');
gradGold.addColorStop(1, '#b8740b');
new Chart(ctx, {
  type: 'bar',
  data: { labels: chartData.labels, datasets: [
    { label: 'Simpanan', data: chartData.simpanan, backgroundColor: gradGreen, hoverBackgroundColor: '#18b96b', borderRadius: 8, borderSkipped: false },
    { label: 'Angsuran', data: chartData.angsuran, backgroundColor: gradGold, hoverBackgroundColor: '#f3cd55', borderRadius: 8, borderSkipped: false }
  ]},
  options: {
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: 900, easing: 'easeOutQuart' },
    scales: {
      x: { grid: { display: false }, ticks: { font: { family: 'Sora, Poppins, sans-serif', weight: '600' }, color: '#3b5246' } },
      y: { beginAtZero: true, grid: { color: 'rgba(10,122,66,0.08)' }, ticks: { callback: rp, font: { family: 'Poppins, sans-serif', size: 11 }, color: '#5a6f64' } }
    },
    plugins: {
      legend: { position: 'top', labels: { usePointStyle: true, pointStyle: 'circle', padding: 16, font: { family: 'Sora, Poppins, sans-serif', weight: '600', size: 12 }, color: '#21382d' } },
      tooltip: {
        backgroundColor: '#053a20',
        titleFont: { family: 'Sora, Poppins, sans-serif', weight: '700' },
        bodyFont: { family: 'Poppins, sans-serif' },
        padding: 12,
        cornerRadius: 10,
        callbacks: { label: c => ' ' + c.dataset.label + ': ' + rp(c.parsed.y) }
      }
    }
  }
});
</script>
<?php $extraScripts = ob_get_clean(); ?>
