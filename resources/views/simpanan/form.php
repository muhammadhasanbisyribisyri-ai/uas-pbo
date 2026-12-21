<?php
$cls = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$err = fn(string $k) => $errors[$k] ?? '';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0 fw-bold text-green">Catat Transaksi Simpanan</h4>
  <a href="<?= url('simpanan') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card card-clean"><div class="card-body p-4">
<form method="post" action="<?= url('simpanan/store') ?>" novalidate>
  <?= CSRF::field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="id_anggota">Anggota <span class="text-danger">*</span></label>
      <select id="id_anggota" name="id_anggota" class="form-select<?= $cls('id_anggota') ?>" required>
        <option value="">-- Pilih anggota aktif --</option>
        <?php foreach ($anggotaList as $a): ?>
          <option value="<?= (int)$a['id_anggota'] ?>" <?= (string)$old['id_anggota'] === (string)$a['id_anggota'] ? 'selected' : '' ?>>
            <?= e($a['kode_anggota'] . ' - ' . $a['nama_anggota']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($err('id_anggota')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="jenis_simpanan">Jenis Simpanan <span class="text-danger">*</span></label>
      <select id="jenis_simpanan" name="jenis_simpanan" class="form-select<?= $cls('jenis_simpanan') ?>" required>
        <option value="">-- Pilih jenis --</option>
        <?php foreach (Simpanan::JENIS_LABEL as $j => $label): ?>
          <option value="<?= e($j) ?>" <?= $old['jenis_simpanan'] === $j ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($err('jenis_simpanan')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="nominal">Nominal (Rp) <span class="text-danger">*</span></label>
      <div class="input-group has-validation">
        <span class="input-group-text">Rp</span>
        <input type="text" inputmode="numeric" id="nominal" name="nominal" class="form-control<?= $cls('nominal') ?>" value="<?= e($old['nominal']) ?>" placeholder="500000" required>
        <div class="invalid-feedback"><?= e($err('nominal')) ?></div>
      </div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi <span class="text-danger">*</span></label>
      <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control<?= $cls('tanggal_transaksi') ?>" max="<?= date('Y-m-d') ?>" value="<?= e($old['tanggal_transaksi']) ?>" required>
      <div class="invalid-feedback"><?= e($err('tanggal_transaksi')) ?></div>
    </div>
    <div class="col-12">
      <label class="form-label" for="keterangan">Keterangan</label>
      <input type="text" id="keterangan" name="keterangan" maxlength="255" class="form-control<?= $cls('keterangan') ?>" value="<?= e($old['keterangan']) ?>" placeholder="Opsional, mis. Setoran bulan Mei">
      <div class="invalid-feedback"><?= e($err('keterangan')) ?></div>
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-green"><i class="bi bi-check-lg me-1"></i> Simpan Transaksi</button>
    <a href="<?= url('simpanan') ?>" class="btn btn-light">Batal</a>
  </div>
  <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle"></i> Transaksi yang sudah disimpan tidak dapat diubah atau dihapus agar catatan keuangan tetap utuh.</p>
</form>
</div></div>
