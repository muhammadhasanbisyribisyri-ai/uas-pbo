<?php
$pageUrl = fn(int $p) => url('angsuran') . '?' . http_build_query(array_filter($filters + ['page' => $p > 1 ? $p : null]));
$offset = ($page - 1) * $perPage;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green">Pembayaran Angsuran</h4>
    <div class="text-muted small"><?= (int)$total ?> pembayaran &middot; total <strong class="text-green"><?= e(rupiah($sum)) ?></strong> (sesuai filter)</div></div>
  <a href="<?= url('angsuran/create') ?>" class="btn btn-green"><i class="bi bi-plus-lg me-1"></i> Catat Pembayaran</a>
</div>

<div class="card card-clean mb-3"><div class="card-body">
  <form method="get" action="<?= url('angsuran') ?>" class="row g-2">
    <div class="col-12 col-lg-5">
      <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control" placeholder="Cari nama atau kode anggota..." maxlength="100"></div>
    </div>
    <div class="col-6 col-lg-2"><input type="date" name="dari" value="<?= e($filters['dari']) ?>" class="form-control" title="Dari tanggal"></div>
    <div class="col-6 col-lg-2"><input type="date" name="sampai" value="<?= e($filters['sampai']) ?>" class="form-control" title="Sampai tanggal"></div>
    <div class="col-12 col-lg-3 d-flex gap-2">
      <button class="btn btn-green flex-fill">Filter</button>
      <a href="<?= url('angsuran') ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>
</div></div>

<div class="card card-clean"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>No</th><th>ID Bayar</th><th>Tanggal</th><th>Anggota</th><th>Pembiayaan</th><th>Angsuran ke</th>
      <th class="text-end">Nominal</th><th class="text-end">Sisa</th><th>Status</th><th class="text-end">Bukti</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="10" class="text-center text-muted py-4">Belum ada pembayaran yang sesuai.</td></tr><?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
      <tr>
        <td><?= $offset + $i + 1 ?></td>
        <td><code>BYR-<?= sprintf('%06d', (int)$r['id_angsuran']) ?></code></td>
        <td class="text-nowrap"><?= e(tgl_id($r['tanggal_bayar'])) ?></td>
        <td class="fw-semibold"><?= e($r['nama_anggota']) ?><div class="small text-muted fw-normal"><?= e($r['kode_anggota']) ?></div></td>
        <td><a class="text-green text-decoration-none" href="<?= url('pembiayaan/' . (int)$r['id_pembiayaan']) ?>">#<?= (int)$r['id_pembiayaan'] ?></a></td>
        <td><?= (int)$r['angsuran_ke'] ?> <span class="text-muted small">/ <?= (int)$r['tenor'] ?></span></td>
        <td class="text-end fw-semibold text-nowrap"><?= e(rupiah($r['nominal_bayar'])) ?></td>
        <td class="text-end text-nowrap"><?= e(rupiah($r['sisa_kewajiban'])) ?></td>
        <td><span class="badge <?= $r['status'] === 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= $r['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?></span></td>
        <td class="text-end"><a href="<?= url('angsuran/' . (int)$r['id_angsuran']) ?>" class="btn btn-sm btn-outline-success" title="Bukti pembayaran"><i class="bi bi-printer"></i></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require ROOT_PATH . '/resources/views/partials/pagination.php'; ?>
</div>
