<?php
$sisa = in_array($pb['status'], ['menunggu', 'ditolak'], true) ? null : max(0, (float)$pb['total_kewajiban'] - (float)$pb['dibayar']);
$persen = (float)$pb['total_kewajiban'] > 0 ? min(100, round((float)$pb['dibayar'] / (float)$pb['total_kewajiban'] * 100)) : 0;
$row = fn(string $label, string $value) => '<dt class="col-sm-5 text-muted fw-normal">' . e($label) . '</dt><dd class="col-sm-7 fw-semibold">' . $value . '</dd>';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h4 class="mb-0 fw-bold text-green">Pembiayaan #<?= (int)$pb['id_pembiayaan'] ?>
      <span class="badge fs-6 <?= e(Pembiayaan::STATUS_BADGE[$pb['status']]) ?>"><?= e(Pembiayaan::STATUS_LABEL[$pb['status']]) ?></span></h4>
    <div class="text-muted small"><?= e($pb['nama_anggota']) ?> &middot; <code><?= e($pb['kode_anggota']) ?></code></div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('pembiayaan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    <?php if (in_array($pb['status'], ['disetujui', 'berjalan'], true)): ?>
      <a href="<?= url('angsuran/create?pembiayaan=' . (int)$pb['id_pembiayaan']) ?>" class="btn btn-green btn-sm"><i class="bi bi-cash"></i> Catat Pembayaran</a>
    <?php endif; ?>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7"><div class="card card-clean h-100"><div class="card-header">Data Pembiayaan</div><div class="card-body">
    <dl class="row mb-0">
      <?= $row('Anggota', e($pb['nama_anggota']) . ' (' . e($pb['no_telepon']) . ')') ?>
      <?= $row('Tanggal pengajuan', e(tgl_id($pb['tanggal_pengajuan']))) ?>
      <?= $row('Jenis akad', e($pb['jenis_akad'])) ?>
      <?= $row('Jumlah pembiayaan', e(rupiah($pb['jumlah_pembiayaan']))) ?>
      <?= $row('Margin / ujrah', e(rupiah($pb['margin_nominal']))) ?>
      <?= $row('Total kewajiban', e(rupiah($pb['total_kewajiban']))) ?>
      <?= $row('Tenor', (int)$pb['tenor'] . ' bulan') ?>
      <?= $row('Angsuran per bulan', e(rupiah($pb['nominal_angsuran']))) ?>
      <?= $row('Dicatat oleh', e($pb['pencatat'] ?? '-')) ?>
      <?php if ($pb['tanggal_keputusan']): ?>
        <?= $row('Diputuskan', e(tgl_id($pb['tanggal_keputusan'])) . ' oleh ' . e($pb['pemutus'] ?? '-')) ?>
        <?= $row('Catatan', e($pb['catatan'] ?? '-')) ?>
      <?php endif; ?>
    </dl>
  </div></div></div>

  <div class="col-lg-5"><div class="card card-clean h-100"><div class="card-header">Ringkasan Pembayaran</div><div class="card-body">
    <?php if ($sisa === null): ?>
      <p class="text-muted mb-0">Belum ada kewajiban berjalan (pengajuan <?= e(strtolower(Pembiayaan::STATUS_LABEL[$pb['status']])) ?>).</p>
    <?php else: ?>
      <div class="stat-label">Sudah dibayar</div><div class="stat-value text-green"><?= e(rupiah($pb['dibayar'])) ?></div>
      <div class="stat-label mt-3">Sisa kewajiban</div><div class="stat-value <?= $sisa > 0 ? 'text-danger' : 'text-green' ?>"><?= e(rupiah($sisa)) ?></div>
      <div class="progress mt-3" style="height:10px"><div class="progress-bar bg-success" style="width:<?= (int)$persen ?>%"></div></div>
      <div class="small text-muted mt-1"><?= (int)$persen ?>% terbayar</div>
    <?php endif; ?>
  </div></div></div>
</div>

<?php if ($pb['status'] === 'menunggu' && Auth::hasRole('admin')): ?>
<div class="card card-clean mb-3"><div class="card-header">Keputusan Pengajuan</div><div class="card-body">
  <form method="post" action="">
    <?= CSRF::field() ?>
    <label class="form-label" for="catatan">Catatan (opsional)</label>
    <textarea id="catatan" name="catatan" rows="2" maxlength="255" class="form-control mb-3" placeholder="Alasan persetujuan/penolakan"></textarea>
    <button type="submit" formaction="<?= url('pembiayaan/' . (int)$pb['id_pembiayaan'] . '/approve') ?>" class="btn btn-green"
            onclick="return confirm('Setujui pengajuan pembiayaan ini?')"><i class="bi bi-check-lg"></i> Setujui</button>
    <button type="submit" formaction="<?= url('pembiayaan/' . (int)$pb['id_pembiayaan'] . '/reject') ?>" class="btn btn-outline-danger"
            onclick="return confirm('Tolak pengajuan pembiayaan ini?')"><i class="bi bi-x-lg"></i> Tolak</button>
  </form>
</div></div>
<?php elseif ($pb['status'] === 'menunggu'): ?>
  <div class="alert alert-info small">Pengajuan ini menunggu keputusan admin.</div>
<?php endif; ?>

<div class="card card-clean"><div class="card-header">Riwayat Angsuran</div><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Angsuran ke</th><th>Tanggal bayar</th><th class="text-end">Nominal</th><th class="text-end">Sisa kewajiban</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (!$angsuran): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada pembayaran angsuran.</td></tr><?php endif; ?>
    <?php foreach ($angsuran as $g): ?>
      <tr>
        <td><a class="text-green fw-semibold" href="<?= url('angsuran/' . (int)$g['id_angsuran']) ?>" title="Lihat bukti"><?= (int)$g['angsuran_ke'] ?></a></td>
        <td><?= e(tgl_id($g['tanggal_bayar'])) ?></td>
        <td class="text-end"><?= e(rupiah($g['nominal_bayar'])) ?></td>
        <td class="text-end"><?= e(rupiah($g['sisa_kewajiban'])) ?></td>
        <td><span class="badge <?= $g['status'] === 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= $g['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
