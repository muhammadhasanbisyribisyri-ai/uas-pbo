<?php
$qs = fn(int $p) => url('anggota') . '?' . http_build_query(array_filter(['q' => $q, 'status' => $status, 'page' => $p > 1 ? $p : null]));
$isAdmin = Auth::hasRole('admin');
$offset = ($page - 1) * $perPage;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green">Data Anggota</h4><div class="text-muted small"><?= (int)$total ?> anggota ditemukan</div></div>
  <a href="<?= url('anggota/create') ?>" class="btn btn-green"><i class="bi bi-plus-lg me-1"></i> Tambah Anggota</a>
</div>

<div class="card card-clean mb-3"><div class="card-body">
  <form method="get" action="<?= url('anggota') ?>" class="row g-2">
    <div class="col-12 col-md-6">
      <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama, kode, atau telepon..." maxlength="100"></div>
    </div>
    <div class="col-6 col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua status</option>
        <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </div>
    <div class="col-6 col-md-3 d-flex gap-2">
      <button class="btn btn-green flex-fill">Cari</button>
      <a href="<?= url('anggota') ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>
</div></div>

<div class="card card-clean"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>No</th><th>Kode</th><th>Nama</th><th>JK</th><th>Telepon</th><th>Bergabung</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="8" class="text-center text-muted py-4">Data anggota tidak ditemukan.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $a): ?>
      <tr>
        <td><?= $offset + $i + 1 ?></td>
        <td><code><?= e($a['kode_anggota']) ?></code></td>
        <td class="fw-semibold"><?= e($a['nama_anggota']) ?><div class="small text-muted fw-normal text-truncate" style="max-width:260px"><?= e($a['alamat']) ?></div></td>
        <td><?= $a['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
        <td><?= e($a['no_telepon']) ?></td>
        <td class="text-nowrap"><?= e(tgl_id($a['tanggal_bergabung'])) ?></td>
        <td><span class="badge <?= $a['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($a['status'])) ?></span></td>
        <td class="text-end text-nowrap">
          <a href="<?= url('simpanan/anggota/' . (int)$a['id_anggota']) ?>" class="btn btn-sm btn-outline-secondary" title="Riwayat simpanan"><i class="bi bi-wallet2"></i></a>
          <a href="<?= url('anggota/' . (int)$a['id_anggota'] . '/edit') ?>" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
          <?php if ($isAdmin): ?>
            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-delete-url="<?= e(url('anggota/' . (int)$a['id_anggota'] . '/delete')) ?>"
                    data-delete-name="<?= e($a['nama_anggota']) ?>"><i class="bi bi-trash"></i></button>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if ($pages > 1): ?>
  <div class="card-footer bg-white border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small text-muted">Halaman <?= (int)$page ?> dari <?= (int)$pages ?></div>
    <nav><ul class="pagination pagination-sm mb-0">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs($page - 1)) ?>">&laquo;</a></li>
      <?php for ($p = max(1, $page - 2); $p <= min($pages, $page + 2); $p++): ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e($qs($p)) ?>"><?= $p ?></a></li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($qs($page + 1)) ?>">&raquo;</a></li>
    </ul></nav>
  </div>
<?php endif; ?>
</div>

<?php if ($isAdmin): ?>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><form method="post" id="deleteForm" action="" class="modal-content">
    <?= CSRF::field() ?>
    <div class="modal-header"><h5 class="modal-title">Hapus Anggota</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">Yakin ingin menghapus anggota <strong id="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.</div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger">Ya, Hapus</button></div>
  </form></div>
</div>
<?php endif; ?>
