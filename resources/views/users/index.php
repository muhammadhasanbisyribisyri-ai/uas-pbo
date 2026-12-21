<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h4 class="mb-0 fw-bold text-green">Manajemen Pengguna</h4><div class="text-muted small"><?= count($users) ?> pengguna</div></div>
  <a href="<?= url('users/create') ?>" class="btn btn-green"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a>
</div>

<div class="card card-clean"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Terakhir Login</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($users as $i => $u): $me = (int)$u['id_user'] === Auth::id(); ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td class="fw-semibold"><?= e($u['nama_lengkap']) ?><?= $me ? ' <span class="badge bg-green-soft">Anda</span>' : '' ?></td>
        <td><code><?= e($u['username']) ?></code></td>
        <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-dark' : 'bg-secondary' ?>"><?= e(ucfirst($u['role'])) ?></span></td>
        <td><span class="badge <?= $u['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst($u['status'])) ?></span></td>
        <td class="small text-muted text-nowrap"><?= $u['last_login'] ? e(date('d-m-Y H:i', strtotime($u['last_login']))) : '-' ?></td>
        <td class="text-end text-nowrap">
          <a href="<?= url('users/' . (int)$u['id_user'] . '/edit') ?>" class="btn btn-sm btn-outline-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
          <?php if (!$me): ?>
            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-delete-url="<?= e(url('users/' . (int)$u['id_user'] . '/delete')) ?>"
                    data-delete-name="<?= e($u['username']) ?>"><i class="bi bi-trash"></i></button>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><form method="post" id="deleteForm" action="" class="modal-content">
    <?= CSRF::field() ?>
    <div class="modal-header"><h5 class="modal-title">Hapus Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">Yakin ingin menghapus pengguna <strong id="deleteName"></strong>? Pengguna yang sudah punya riwayat aktivitas tidak dapat dihapus (nonaktifkan saja).</div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger">Ya, Hapus</button></div>
  </form></div>
</div>
