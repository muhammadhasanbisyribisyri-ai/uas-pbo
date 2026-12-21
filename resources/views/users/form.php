<?php
$old = fn(string $k) => $user[$k] ?? '';
$cls = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$err = fn(string $k) => $errors[$k] ?? '';
$isEdit = isset($user['id_user']);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0 fw-bold text-green"><?= e($title) ?></h4>
  <a href="<?= url('users') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card card-clean"><div class="card-body p-4">
<form method="post" action="<?= e($action) ?>" novalidate autocomplete="off">
  <?= CSRF::field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
      <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" class="form-control<?= $cls('nama_lengkap') ?>" value="<?= e($old('nama_lengkap')) ?>" required>
      <div class="invalid-feedback"><?= e($err('nama_lengkap')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
      <input type="text" id="username" name="username" maxlength="50" class="form-control<?= $cls('username') ?>" value="<?= e($old('username')) ?>" required>
      <div class="invalid-feedback"><?= e($err('username')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="password">Password <?= $isEdit ? '' : '<span class="text-danger">*</span>' ?></label>
      <input type="password" id="password" name="password" maxlength="72" class="form-control<?= $cls('password') ?>" autocomplete="new-password">
      <div class="invalid-feedback"><?= e($err('password')) ?></div>
      <div class="form-text"><?= $isEdit ? 'Kosongkan jika tidak ingin mengganti password. ' : '' ?>Minimal 8 karakter.</div>
    </div>
    <div class="col-md-3">
      <label class="form-label" for="role">Hak Akses (Role) <span class="text-danger">*</span></label>
      <select id="role" name="role" class="form-select<?= $cls('role') ?>" <?= $self ? 'disabled' : '' ?>>
        <option value="admin" <?= $old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="petugas" <?= $old('role') === 'petugas' ? 'selected' : '' ?>>Petugas</option>
      </select>
      <div class="invalid-feedback"><?= e($err('role')) ?></div>
    </div>
    <div class="col-md-3">
      <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
      <select id="status" name="status" class="form-select<?= $cls('status') ?>" <?= $self ? 'disabled' : '' ?>>
        <option value="aktif" <?= $old('status') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $old('status') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
      <div class="invalid-feedback"><?= e($err('status')) ?></div>
    </div>
  </div>
  <?php if ($self): ?><div class="alert alert-info small mt-3 mb-0">Role dan status akun Anda sendiri tidak dapat diubah agar Anda tidak terkunci dari sistem.</div><?php endif; ?>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-green"><i class="bi bi-check-lg me-1"></i> Simpan</button>
    <a href="<?= url('users') ?>" class="btn btn-light">Batal</a>
  </div>
</form>
</div></div>
