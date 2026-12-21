<?php
$items = [
  ['anggota',    'Laporan Data Anggota',          'Daftar anggota beserta total simpanan masing-masing.', 'bi-people-fill',       'icon-green'],
  ['simpanan',   'Laporan Simpanan',              'Transaksi simpanan santri, S3, qurban & aqiqah, umum/sukarela, dan anggota.', 'bi-wallet2', 'icon-gold'],
  ['pembiayaan', 'Laporan Pembiayaan',            'Pengajuan, status, total kewajiban, dan sisa.',         'bi-cash-coin',         'icon-blue'],
  ['angsuran',   'Laporan Pembayaran Angsuran',   'Seluruh pembayaran angsuran yang diterima.',            'bi-receipt',           'icon-teal'],
];
?>
<h4 class="fw-bold text-green mb-1">Laporan</h4>
<p class="text-muted">Pilih laporan, atur filter, lalu tampilkan atau cetak.</p>
<div class="row g-3">
<?php foreach ($items as [$path, $judul, $ket, $icon, $cls]): ?>
  <div class="col-md-6"><a href="<?= url('laporan/' . $path) ?>" class="text-decoration-none text-reset">
    <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
      <div class="stat-icon <?= $cls ?>"><i class="bi <?= $icon ?>"></i></div>
      <div><div class="fw-bold text-green"><?= e($judul) ?></div><div class="small text-muted"><?= e($ket) ?></div></div>
      <i class="bi bi-chevron-right ms-auto text-muted"></i>
    </div></div></a></div>
<?php endforeach; ?>
</div>
