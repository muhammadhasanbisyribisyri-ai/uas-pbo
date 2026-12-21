<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | <?= e(APP_CONFIG['app']['name']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= asset('css/style.css') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/style.css') ?: 1 ?>" rel="stylesheet"></head>
<body class="auth-body"><div class="container text-center text-white py-5">
  <h1 class="display-1 fw-bold"><?= (int)http_response_code() ?></h1>
  <h2><?= e($title) ?></h2>
  <?php if ($message !== ''): ?><p class="lead"><?= e($message) ?></p><?php endif; ?>
  <a href="<?= url('dashboard') ?>" class="btn btn-gold mt-3">Kembali ke Dashboard</a>
</div></body></html>
