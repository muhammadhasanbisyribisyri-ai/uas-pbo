<?php
$qsFilters = array_filter($f, fn($v) => $v !== '');
$printUrl = url('laporan/' . $jenis) . '?' . http_build_query($qsFilters + ['cetak' => 1]);
?>
<?php if ($cetak): ?>
<style>@page{size:A4 landscape;margin:12mm}.report-table{font-size:.8rem}</style>
<div class="print-sheet" style="max-width:100%">
  <div class="text-center border-bottom pb-2 mb-3" style="border-color:#0b6b3a!important;border-bottom-width:3px!important">
    <h5 class="mb-0 fw-bold text-green"><?= e(APP_CONFIG['app']['name']) ?></h5>
    <div class="fw-semibold"><?= e($cfg['title']) ?></div>
    <?php foreach ($desc as $d): ?><div class="small"><?= e($d) ?></div><?php endforeach; ?>
    <div class="small text-muted">Dicetak: <?= date('d-m-Y H:i') ?> oleh <?= e(Auth::user()['nama']) ?></div>
  </div>
  <div class="no-print mb-3 d-flex gap-2">
    <button onclick="window.print()" class="btn btn-green btn-sm"><i class="bi bi-printer"></i> Cetak</button>
    <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
  </div>
<?php else: ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green"><?= e($cfg['title']) ?></h4><div class="text-muted small"><?= count($rows) ?> data</div></div>
  <div class="d-flex gap-2">
    <a href="<?= url('laporan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Semua Laporan</a>
    <a href="<?= e($printUrl) ?>" target="_blank" class="btn btn-green btn-sm"><i class="bi bi-printer"></i> Cetak</a>
  </div>
</div>

<div class="card card-clean mb-3"><div class="card-body">
  <form method="get" action="<?= url('laporan/' . $jenis) ?>" class="row g-2 align-items-end">
    <div class="col-6 col-lg-2"><label class="form-label small mb-1"><?= e($cfg['dateLabel']) ?> dari</label>
      <input type="date" name="dari" value="<?= e($f['dari']) ?>" class="form-control"></div>
    <div class="col-6 col-lg-2"><label class="form-label small mb-1">Sampai</label>
      <input type="date" name="sampai" value="<?= e($f['sampai']) ?>" class="form-control"></div>
    <div class="col-12 col-lg-3"><label class="form-label small mb-1">Anggota</label>
      <select name="anggota" class="form-select"><option value="">Semua anggota</option>
        <?php foreach ($anggotaOpts as $id => $label): ?>
          <option value="<?= (int)$id ?>" <?= (string)$f['anggota'] === (string)$id ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?></select></div>
    <?php if ($cfg['opsi']): ?>
    <div class="col-6 col-lg-2"><label class="form-label small mb-1"><?= e($cfg['opsi']['label']) ?></label>
      <select name="opsi" class="form-select"><option value="">Semua</option>
        <?php foreach ($cfg['opsi']['options'] as $k => $label): ?>
          <option value="<?= e($k) ?>" <?= $f['opsi'] === (string)$k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?></select></div>
    <?php endif; ?>
    <div class="col-6 col-lg-3 d-flex gap-2">
      <button class="btn btn-green flex-fill">Tampilkan</button>
      <a href="<?= url('laporan/' . $jenis) ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<?php if ($truncated): ?><div class="alert alert-warning small">Menampilkan maksimal <?= number_format(Laporan::LIMIT, 0, ',', '.') ?> baris pertama. Persempit filter untuk melihat data lainnya.</div><?php endif; ?>

<div class="<?= $cetak ? '' : 'card card-clean' ?>"><div class="table-responsive">
  <table class="table table-sm <?= $cetak ? 'table-bordered' : 'table-hover' ?> align-middle mb-0 report-table">
    <thead><tr><th>No</th>
      <?php foreach ($cfg['columns'] as $c): ?><th class="<?= ($c['align'] ?? '') === 'end' ? 'text-end' : '' ?>"><?= e($c['label']) ?></th><?php endforeach; ?>
    </tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="<?= count($cfg['columns']) + 1 ?>" class="text-center text-muted py-4">Tidak ada data untuk filter ini.</td></tr><?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr><td><?= $i + 1 ?></td>
        <?php foreach ($cfg['columns'] as $c): ?><td class="<?= ($c['align'] ?? '') === 'end' ? 'text-end text-nowrap' : '' ?>"><?= e(($c['value'])($r)) ?></td><?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>

<div class="mt-3 p-3 summary-box">
  <div class="fw-semibold text-green mb-1">Ringkasan</div>
  <div class="row g-1">
  <?php foreach ($summary as $label => $val): ?>
    <div class="col-sm-6 col-lg-4 d-flex justify-content-between"><span class="text-muted"><?= e($label) ?></span><strong><?= e($val) ?></strong></div>
  <?php endforeach; ?>
  </div>
</div>
<?php if ($cetak): ?></div><?php endif; ?>
