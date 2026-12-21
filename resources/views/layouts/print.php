<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Cetak') ?> | <?= e(APP_CONFIG['app']['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('css/style.css') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/style.css') ?: 1 ?>" rel="stylesheet">
  <style>
    body{background:linear-gradient(135deg,#e7f6ee 0%,#f5f8f2 50%,#fdf4de 100%)!important;background-attachment:fixed}
    .print-sheet{max-width:760px;margin:1.5rem auto;background:#fff;padding:2.2rem;border-radius:1rem;box-shadow:0 16px 40px -12px rgba(6,63,34,.16);border:1px solid rgba(11,107,58,.08)}
    @media print{ body{background:#fff!important} .no-print{display:none!important} .print-sheet{box-shadow:none;border:0;margin:0;max-width:100%;padding:0} }
  </style>
</head>
<body>
  <?php if ($flash): ?><div class="container no-print pt-3"><div class="alert alert-<?= e($flash['type']) ?> mb-0"><?= e($flash['message']) ?></div></div><?php endif; ?>
  <?= $content ?>
  <script src="<?= asset('js/app.js') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/js/app.js') ?: 1 ?>"></script>
</body>
</html>
