<?php
$current = trim($_GET['url'] ?? '', '/');
$menu = [
  ['dashboard',  'Dashboard',           'bi-speedometer2',          null],
  ['anggota',    'Data Anggota',        'bi-people',                null],
  ['simpanan',   'Simpanan',            'bi-wallet2',               null],
  ['pembiayaan', 'Pembiayaan',          'bi-cash-coin',             null],
  ['angsuran',   'Pembayaran Angsuran', 'bi-receipt',               null],
  ['laporan',    'Laporan',             'bi-file-earmark-bar-graph',null],
  ['users',      'Manajemen Pengguna',  'bi-person-gear',           'admin'],
];
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Dashboard') ?> | <?= e(APP_CONFIG['app']['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('css/style.css') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/style.css') ?: 1 ?>" rel="stylesheet">
</head>
<body>
<div class="app-wrapper">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-logo">
        <img
          src="<?= asset('img/logo-kopsyah.webp.png') ?>"
          alt="Logo Kopsyah"
          class="logo-sidebar"
        >
      </div>
      <div>
        <div class="brand-title lh-1">Kopsyah Talun</div>
        <div class="brand-sub">Institut Attanwir</div>
      </div>
    </div>
    <nav class="sidebar-menu">
      <?php foreach ($menu as [$path, $label, $icon, $role]): ?>
        <?php if ($role && !Auth::hasRole($role)) continue; ?>
        <a href="<?= url($path) ?>" class="<?= str_starts_with($current, $path) ? 'active' : '' ?>">
          <i class="bi <?= $icon ?>"></i><span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
      <form method="post" action="<?= url('logout') ?>" class="mt-2">
        <?= CSRF::field() ?>
        <button type="submit" class="logout-btn"><i class="bi bi-box-arrow-left"></i><span>Logout</span></button>
      </form>
    </nav>
  </aside>
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="main-area">
    <header class="topbar">
      <button class="btn btn-light d-lg-none" id="toggleSidebar" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
      <h5 class="mb-0 topbar-title d-none d-md-flex align-items-center gap-2"><span class="topbar-dot"></span><?= e($title ?? '') ?></h5>
      <div class="ms-auto d-flex align-items-center gap-2">
        <div class="text-end lh-sm d-none d-sm-block">
          <div class="fw-semibold small"><?= e($user['nama']) ?></div>
          <span class="badge bg-green-soft text-capitalize"><?= e($user['role']) ?></span>
        </div>
        <div class="avatar"><i class="bi bi-person-fill"></i></div>
      </div>
    </header>

    <main class="content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($flash['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?= $content ?>
    </main>
    <footer class="footer">&copy; <?= date('Y') ?> <?= e(APP_CONFIG['app']['name']) ?></footer>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/js/app.js') ?: 1 ?>"></script>
<?= $extraScripts ?? '' ?>
</body>
</html>
