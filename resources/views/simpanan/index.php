<?php
$pageUrl = fn(int $p) => url('simpanan') . '?' . http_build_query(array_filter($filters + ['page' => $p > 1 ? $p : null]));
$offset = ($page - 1) * $perPage;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green">Simpanan</h4>
    <div class="text-muted small"><?= (int)$total ?> transaksi &middot; total <strong class="text-green"><?= e(rupiah($sum)) ?></strong> (sesuai filter)</div></div>
  <a href="<?= url('simpanan/create') ?>" class="btn btn-green"><i class="bi bi-plus-lg me-1"></i> Catat Simpanan</a>
</div>

<div class="card card-clean mb-3"><div class="card-body">
  <form method="get" action="<?= url('simpanan') ?>" class="row g-2">
    <div class="col-12 col-lg-3">
      <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Cari nama atau kode anggota..." maxlength="100"></div>
    </div>
    <div class="col-6 col-lg-3">
      <select name="jenis" class="form-select">
        <option value="">Semua jenis</option>
        <?php foreach (Simpanan::JENIS_LABEL as $j => $label): ?>
          <option value="<?= e($j) ?>" <?= $filters['jenis'] === $j ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-lg-2"><input type="date" name="dari" value="<?= e($filters['dari']) ?>" class="form-control" title="Dari tanggal"></div>
    <div class="col-6 col-lg-2"><input type="date" name="sampai" value="<?= e($filters['sampai']) ?>" class="form-control" title="Sampai tanggal"></div>
    <div class="col-6 col-lg-2 d-flex gap-2">
      <button class="btn btn-green flex-fill">Filter</button>
      <a href="<?= url('simpanan') ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>
</div></div>

<div class="card card-clean"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jenis</th><th class="text-end">Nominal</th><th>Keterangan</th><th>Dicatat Oleh</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi yang sesuai.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr>
        <td><?= $offset + $i + 1 ?></td>
        <td class="text-nowrap"><?= e(tgl_id($r['tanggal_transaksi'])) ?></td>
        <td><a class="fw-semibold text-decoration-none text-green" href="<?= url('simpanan/anggota/' . (int)$r['id_anggota']) ?>"><?= e($r['nama_anggota']) ?></a>
            <div class="small text-muted"><?= e($r['kode_anggota']) ?></div></td>
        <td><span class="badge <?= e(Simpanan::badgeClass($r['jenis_simpanan'])) ?>"><?= e(Simpanan::label($r['jenis_simpanan'])) ?></span></td>
        <td class="text-end fw-semibold text-nowrap"><?= e(rupiah($r['nominal'])) ?></td>
        <td><?= e($r['keterangan'] ?? '-') ?></td>
        <td class="small text-muted"><?= e($r['pencatat'] ?? '-') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require ROOT_PATH . '/resources/views/partials/pagination.php'; ?>
</div>
