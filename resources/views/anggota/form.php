<?php
$old = fn(string $k) => $anggota[$k] ?? '';
$err = fn(string $k) => $errors[$k] ?? null;
$cls = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0 fw-bold text-green"><?= e($title) ?><?= $kode ? ' <small class="text-muted fs-6">(' . e($kode) . ')</small>' : '' ?></h4>
  <a href="<?= url('anggota') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card card-clean"><div class="card-body p-4">
<form method="post" action="<?= e($action) ?>" novalidate>
  <?= CSRF::field() ?>
  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label" for="nama_anggota">Nama Anggota <span class="text-danger">*</span></label>
      <input type="text" id="nama_anggota" name="nama_anggota" class="form-control<?= $cls('nama_anggota') ?>" maxlength="100" value="<?= e($old('nama_anggota')) ?>" required>
      <div class="invalid-feedback"><?= e($err('nama_anggota')) ?></div>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
      <select id="jenis_kelamin" name="jenis_kelamin" class="form-select<?= $cls('jenis_kelamin') ?>" required>
        <option value="">-- Pilih --</option>
        <option value="L" <?= $old('jenis_kelamin') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= $old('jenis_kelamin') === 'P' ? 'selected' : '' ?>>Perempuan</option>
      </select>
      <div class="invalid-feedback"><?= e($err('jenis_kelamin')) ?></div>
    </div>
    <div class="col-12">
      <label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label>
      <textarea id="alamat" name="alamat" rows="3" maxlength="500" class="form-control<?= $cls('alamat') ?>" required><?= e($old('alamat')) ?></textarea>
      <div class="invalid-feedback"><?= e($err('alamat')) ?></div>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="no_telepon">Nomor Telepon <span class="text-danger">*</span></label>
      <input type="text" id="no_telepon" name="no_telepon" class="form-control<?= $cls('no_telepon') ?>" maxlength="20" value="<?= e($old('no_telepon')) ?>" required>
      <div class="invalid-feedback"><?= e($err('no_telepon')) ?></div>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="tanggal_bergabung">Tanggal Bergabung <span class="text-danger">*</span></label>
      <input type="date" id="tanggal_bergabung" name="tanggal_bergabung" class="form-control<?= $cls('tanggal_bergabung') ?>" max="<?= date('Y-m-d') ?>" value="<?= e($old('tanggal_bergabung')) ?>" required>
      <div class="invalid-feedback"><?= e($err('tanggal_bergabung')) ?></div>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="status">Status Keanggotaan <span class="text-danger">*</span></label>
      <select id="status" name="status" class="form-select<?= $cls('status') ?>" required>
        <option value="aktif" <?= $old('status') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $old('status') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
      <div class="invalid-feedback"><?= e($err('status')) ?></div>
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-green"><i class="bi bi-check-lg me-1"></i> Simpan</button>
    <a href="<?= url('anggota') ?>" class="btn btn-light">Batal</a>
  </div>
</form>
</div></div>
