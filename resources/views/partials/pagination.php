<?php /* Butuh: $page, $pages, $pageUrl (fungsi: nomor halaman -> URL) */ ?>
<?php if ($pages > 1): ?>
  <div class="card-footer bg-white border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small text-muted">Halaman <?= (int)$page ?> dari <?= (int)$pages ?></div>
    <nav><ul class="pagination pagination-sm mb-0">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($pageUrl($page - 1)) ?>">&laquo;</a></li>
      <?php for ($p = max(1, $page - 2); $p <= min($pages, $page + 2); $p++): ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e($pageUrl($p)) ?>"><?= $p ?></a></li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($pageUrl($page + 1)) ?>">&raquo;</a></li>
    </ul></nav>
  </div>
<?php endif; ?>
