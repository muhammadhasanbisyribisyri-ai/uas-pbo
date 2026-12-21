<?php
$cardMeta = [
  'santri'        => ['bi-mortarboard', 'icon-green'],
  'santri_smart'  => ['bi-stars',       'icon-blue'],
  'qurban_aqiqah' => ['bi-moon-stars',  'icon-gold'],
  'haji_umroh'    => ['bi-airplane',    'icon-teal'],
  'idul_fitri'    => ['bi-calendar-heart', 'icon-purple'],
  'umum_sukarela' => ['bi-heart',       'icon-red'],
  'anggota'       => ['bi-bank',        'icon-green'],
];
$cards = [];
foreach (Simpanan::JENIS_LABEL as $k => $label) {
  [$icon, $cls] = $cardMeta[$k];
  $cards[] = [$label, $totals[$k] ?? 0, $icon, $cls];
}
$cards[] = ['Total Simpanan', $totals['total'], 'bi-wallet2', 'icon-gold'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h4 class="mb-0 fw-bold text-green"><?= e($anggota['nama_anggota']) ?></h4>
    <div class="text-muted small"><code><?= e($anggota['kode_anggota']) ?></code> &middot;
      <span class="badge <?= $anggota['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($anggota['status'])) ?></span></div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('anggota') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Data Anggota</a>
    <?php if ($anggota['status'] === 'aktif'): ?>
      <a href="<?= url('simpanan/create?anggota=' . (int)$anggota['id_anggota']) ?>" class="btn btn-green btn-sm"><i class="bi bi-plus-lg"></i> Catat Simpanan</a>
    <?php endif; ?>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($cards as [$label, $val, $icon, $cls]): ?>
    <div class="col-12 col-sm-6 col-xl-4"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
      <div class="stat-icon <?= $cls ?>"><i class="bi <?= $icon ?>"></i></div>
      <div><div class="stat-label"><?= e($label) ?></div><div class="stat-value"><?= e(rupiah($val)) ?></div></div>
    </div></div></div>
  <?php endforeach; ?>
</div>

<div class="card card-clean"><div class="card-header">Riwayat Transaksi</div>
<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>No</th><th>Tanggal</th><th>Jenis</th><th class="text-end">Nominal</th><th>Keterangan</th><th>Dicatat Oleh</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi simpanan.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap"><?= e(tgl_id($r['tanggal_transaksi'])) ?></td>
        <td><span class="badge <?= e(Simpanan::badgeClass($r['jenis_simpanan'])) ?>"><?= e(Simpanan::label($r['jenis_simpanan'])) ?></span></td>
        <td class="text-end fw-semibold text-nowrap"><?= e(rupiah($r['nominal'])) ?></td>
        <td><?= e($r['keterangan'] ?? '-') ?></td>
        <td class="small text-muted"><?= e($r['pencatat'] ?? '-') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
