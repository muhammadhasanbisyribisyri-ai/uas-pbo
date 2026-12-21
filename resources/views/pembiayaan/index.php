<?php
$pageUrl = fn(int $p) => url('pembiayaan') . '?' . http_build_query(array_filter(['q' => $q, 'status' => $status, 'page' => $p > 1 ? $p : null]));
$offset = ($page - 1) * $perPage;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green">Pembiayaan</h4><div class="text-muted small"><?= (int)$total ?> pengajuan ditemukan</div></div>
  <a href="<?= url('pembiayaan/create') ?>" class="btn btn-green"><i class="bi bi-plus-lg me-1"></i> Ajukan Pembiayaan</a>
</div>

<div class="card card-clean mb-3"><div class="card-body">
  <form method="get" action="<?= url('pembiayaan') ?>" class="row g-2">
    <div class="col-12 col-md-6">
      <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama atau kode anggota..." maxlength="100"></div>
    </div>
    <div class="col-6 col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua status</option>
        <?php foreach (Pembiayaan::STATUS_LABEL as $k => $label): ?>
          <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-3 d-flex gap-2">
      <button class="btn btn-green flex-fill">Cari</button>
      <a href="<?= url('pembiayaan') ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>
</div></div>

<div class="card card-clean"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>ID</th><th>Tanggal</th><th>Anggota</th><th>Akad</th><th class="text-end">Pembiayaan</th><th>Tenor</th>
      <th class="text-end">Total Kewajiban</th><th class="text-end">Angsuran/bln</th><th class="text-end">Sisa</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="11" class="text-center text-muted py-4">Belum ada data pembiayaan.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $r):
        $sisa = in_array($r['status'], ['menunggu', 'ditolak'], true) ? null : max(0, (float)$r['total_kewajiban'] - (float)$r['dibayar']); ?>
      <tr>
        <td><code>#<?= (int)$r['id_pembiayaan'] ?></code></td>
        <td class="text-nowrap"><?= e(tgl_id($r['tanggal_pengajuan'])) ?></td>
        <td class="fw-semibold"><?= e($r['nama_anggota']) ?><div class="small text-muted fw-normal"><?= e($r['kode_anggota']) ?></div></td>
        <td><?= e($r['jenis_akad']) ?></td>
        <td class="text-end text-nowrap"><?= e(rupiah($r['jumlah_pembiayaan'])) ?></td>
        <td><?= (int)$r['tenor'] ?> bln</td>
        <td class="text-end text-nowrap"><?= e(rupiah($r['total_kewajiban'])) ?></td>
        <td class="text-end text-nowrap"><?= e(rupiah($r['nominal_angsuran'])) ?></td>
        <td class="text-end text-nowrap"><?= $sisa === null ? '-' : e(rupiah($sisa)) ?></td>
        <td><span class="badge <?= e(Pembiayaan::STATUS_BADGE[$r['status']]) ?>"><?= e(Pembiayaan::STATUS_LABEL[$r['status']]) ?></span></td>
        <td class="text-end"><a href="<?= url('pembiayaan/' . (int)$r['id_pembiayaan']) ?>" class="btn btn-sm btn-outline-success" title="Detail"><i class="bi bi-eye"></i></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require ROOT_PATH . '/resources/views/partials/pagination.php'; ?>
</div>
