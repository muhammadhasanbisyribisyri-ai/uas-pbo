<?php
$cls = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$err = fn(string $k) => $errors[$k] ?? '';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0 fw-bold text-green">Pengajuan Pembiayaan</h4>
  <a href="<?= url('pembiayaan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="alert alert-warning small"><i class="bi bi-exclamation-triangle"></i>
  Margin/ujrah diisi manual sesuai <strong>kesepakatan akad dan kebijakan resmi koperasi</strong>. Aplikasi hanya menjumlahkan pembiayaan + margin lalu membaginya per bulan, tanpa bunga berjalan.</div>

<div class="row g-3">
<div class="col-lg-8"><div class="card card-clean"><div class="card-body p-4">
<form method="post" action="<?= url('pembiayaan/store') ?>" novalidate>
  <?= CSRF::field() ?>
  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label" for="id_anggota">Anggota <span class="text-danger">*</span></label>
      <select id="id_anggota" name="id_anggota" class="form-select<?= $cls('id_anggota') ?>" required>
        <option value="">-- Pilih anggota aktif --</option>
        <?php foreach ($anggotaList as $a): ?>
          <option value="<?= (int)$a['id_anggota'] ?>" <?= (string)$old['id_anggota'] === (string)$a['id_anggota'] ? 'selected' : '' ?>><?= e($a['kode_anggota'] . ' - ' . $a['nama_anggota']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($err('id_anggota')) ?></div>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="tanggal_pengajuan">Tanggal Pengajuan <span class="text-danger">*</span></label>
      <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control<?= $cls('tanggal_pengajuan') ?>" max="<?= date('Y-m-d') ?>" value="<?= e($old['tanggal_pengajuan']) ?>" required>
      <div class="invalid-feedback"><?= e($err('tanggal_pengajuan')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="jenis_akad">Jenis Akad <span class="text-danger">*</span></label>
      <select id="jenis_akad" name="jenis_akad" class="form-select<?= $cls('jenis_akad') ?>" required>
        <option value="">-- Pilih akad --</option>
        <?php foreach ($akadList as $ak): ?>
          <option value="<?= e($ak) ?>" <?= $old['jenis_akad'] === $ak ? 'selected' : '' ?>><?= e($ak) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($err('jenis_akad')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="tenor">Tenor (bulan) <span class="text-danger">*</span></label>
      <input type="number" id="tenor" name="tenor" min="<?= (int)$tenorMin ?>" max="<?= (int)$tenorMax ?>" class="form-control<?= $cls('tenor') ?>" value="<?= e($old['tenor']) ?>" required>
      <div class="invalid-feedback"><?= e($err('tenor')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="jumlah_pembiayaan">Jumlah Pembiayaan (Rp) <span class="text-danger">*</span></label>
      <div class="input-group has-validation"><span class="input-group-text">Rp</span>
        <input type="text" inputmode="numeric" id="jumlah_pembiayaan" name="jumlah_pembiayaan" class="form-control<?= $cls('jumlah_pembiayaan') ?>" value="<?= e($old['jumlah_pembiayaan']) ?>" placeholder="5000000" required>
        <div class="invalid-feedback"><?= e($err('jumlah_pembiayaan')) ?></div></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="margin_nominal">Total Margin / Ujrah (Rp)</label>
      <div class="input-group has-validation"><span class="input-group-text">Rp</span>
        <input type="text" inputmode="numeric" id="margin_nominal" name="margin_nominal" class="form-control<?= $cls('margin_nominal') ?>" value="<?= e($old['margin_nominal']) ?>" placeholder="0">
        <div class="invalid-feedback"><?= e($err('margin_nominal')) ?></div></div>
      <div class="form-text">Total margin yang disepakati untuk seluruh tenor.</div>
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-green"><i class="bi bi-send me-1"></i> Ajukan</button>
    <a href="<?= url('pembiayaan') ?>" class="btn btn-light">Batal</a>
  </div>
</form>
</div></div></div>

<div class="col-lg-4"><div class="card card-clean"><div class="card-header">Perkiraan Perhitungan</div><div class="card-body">
  <div class="stat-label">Total kewajiban</div><div class="stat-value mb-3" id="pvTotal">Rp 0</div>
  <div class="stat-label">Angsuran per bulan</div><div class="stat-value" id="pvAngsuran">-</div>
  <p class="small text-muted mt-3 mb-0">Angsuran dibulatkan ke atas ke rupiah penuh; angsuran terakhir mengikuti sisa kewajiban. Nilai final dihitung ulang oleh server saat disimpan.</p>
</div></div></div>
</div>

<script>
(function () {
  const el = id => document.getElementById(id);
  const num = id => parseInt((el(id).value || '').replace(/[.\s]/g, ''), 10) || 0;
  const fmt = n => 'Rp ' + n.toLocaleString('id-ID');
  function hitung() {
    const total = num('jumlah_pembiayaan') + num('margin_nominal');
    const t = parseInt(el('tenor').value, 10) || 0;
    el('pvTotal').textContent = fmt(total);
    el('pvAngsuran').textContent = t > 0 ? fmt(Math.ceil(total / t)) : '-';
  }
  ['jumlah_pembiayaan', 'margin_nominal', 'tenor'].forEach(id => el(id).addEventListener('input', hitung));
  hitung();
})();
</script>
