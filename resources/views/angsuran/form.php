<?php
$cls = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$err = fn(string $k) => $errors[$k] ?? '';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0 fw-bold text-green">Catat Pembayaran Angsuran</h4>
  <a href="<?= url('angsuran') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<?php if (!empty($errors['form'])): ?><div class="alert alert-danger"><?= e($errors['form']) ?></div><?php endif; ?>

<div class="row g-3">
<div class="col-lg-7"><div class="card card-clean"><div class="card-body p-4">
<?php if (!$payable): ?>
  <p class="text-muted mb-0">Belum ada pembiayaan yang disetujui/berjalan. Setujui pengajuan di menu Pembiayaan terlebih dahulu.</p>
<?php else: ?>
<form method="post" action="<?= url('angsuran/store') ?>" novalidate>
  <?= CSRF::field() ?>
  <div class="row g-3">
    <div class="col-12">
      <label class="form-label" for="id_pembiayaan">Pembiayaan <span class="text-danger">*</span></label>
      <select id="id_pembiayaan" name="id_pembiayaan" class="form-select<?= $cls('id_pembiayaan') ?>" required>
        <option value="">-- Pilih pembiayaan --</option>
        <?php foreach ($payable as $p):
            $sisa = max(0, (int)round((float)$p['total_kewajiban'] - (float)$p['dibayar'])); ?>
          <option value="<?= (int)$p['id_pembiayaan'] ?>"
                  data-total="<?= (int)round((float)$p['total_kewajiban']) ?>" data-dibayar="<?= (int)round((float)$p['dibayar']) ?>"
                  data-sisa="<?= $sisa ?>" data-angsuran="<?= (int)round((float)$p['nominal_angsuran']) ?>"
                  <?= (string)$old['id_pembiayaan'] === (string)$p['id_pembiayaan'] ? 'selected' : '' ?>>
            #<?= (int)$p['id_pembiayaan'] ?> - <?= e($p['nama_anggota']) ?> (<?= e($p['kode_anggota']) ?>) - sisa <?= e(rupiah($sisa)) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($err('id_pembiayaan')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="tanggal_bayar">Tanggal Pembayaran <span class="text-danger">*</span></label>
      <input type="date" id="tanggal_bayar" name="tanggal_bayar" class="form-control<?= $cls('tanggal_bayar') ?>" max="<?= date('Y-m-d') ?>" value="<?= e($old['tanggal_bayar']) ?>" required>
      <div class="invalid-feedback"><?= e($err('tanggal_bayar')) ?></div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="nominal">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
      <div class="input-group has-validation"><span class="input-group-text">Rp</span>
        <input type="text" inputmode="numeric" id="nominal" name="nominal" class="form-control<?= $cls('nominal') ?>" value="<?= e($old['nominal']) ?>" required>
        <div class="invalid-feedback"><?= e($err('nominal')) ?></div></div>
      <div class="mt-1 d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAng">Angsuran bulanan</button>
        <button type="button" class="btn btn-sm btn-outline-success" id="btnLunas">Lunasi sisa</button>
      </div>
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-green"><i class="bi bi-check-lg me-1"></i> Simpan Pembayaran</button>
    <a href="<?= url('angsuran') ?>" class="btn btn-light">Batal</a>
  </div>
  <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle"></i> Pembayaran yang sudah disimpan tidak dapat diubah atau dihapus. Nomor angsuran, sisa kewajiban, dan status dihitung otomatis.</p>
</form>
<?php endif; ?>
</div></div></div>

<div class="col-lg-5"><div class="card card-clean d-none" id="infoBox"><div class="card-header">Informasi Pembiayaan</div><div class="card-body">
  <div class="d-flex justify-content-between"><span class="text-muted">Total kewajiban</span><strong id="iTotal"></strong></div>
  <div class="d-flex justify-content-between"><span class="text-muted">Sudah dibayar</span><strong id="iDibayar"></strong></div>
  <div class="d-flex justify-content-between"><span class="text-muted">Angsuran per bulan</span><strong id="iAng"></strong></div>
  <hr>
  <div class="d-flex justify-content-between"><span class="text-muted">Sisa kewajiban</span><strong class="text-danger fs-5" id="iSisa"></strong></div>
</div></div></div>
</div>

<script>
(function () {
  const sel = document.getElementById('id_pembiayaan'), nom = document.getElementById('nominal'), box = document.getElementById('infoBox');
  if (!sel) return;
  const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  const opt = () => sel.options[sel.selectedIndex];
  let auto = false;
  function update(fill) {
    const o = opt();
    if (!o || !o.value) { box.classList.add('d-none'); return; }
    document.getElementById('iTotal').textContent = fmt(o.dataset.total);
    document.getElementById('iDibayar').textContent = fmt(o.dataset.dibayar);
    document.getElementById('iAng').textContent = fmt(o.dataset.angsuran);
    document.getElementById('iSisa').textContent = fmt(o.dataset.sisa);
    box.classList.remove('d-none');
    if (fill && (nom.value === '' || auto)) { nom.value = Math.min(+o.dataset.angsuran, +o.dataset.sisa); auto = true; }
  }
  sel.addEventListener('change', () => update(true));
  nom.addEventListener('input', () => { auto = false; });
  document.getElementById('btnAng').addEventListener('click', () => { const o = opt(); if (o.value) { nom.value = Math.min(+o.dataset.angsuran, +o.dataset.sisa); auto = true; } });
  document.getElementById('btnLunas').addEventListener('click', () => { const o = opt(); if (o.value) { nom.value = o.dataset.sisa; auto = true; } });
  update(true);
})();
</script>
