<div class="login-orb orb-1" aria-hidden="true"></div>
<div class="login-orb orb-2" aria-hidden="true"></div>
<div class="login-star" aria-hidden="true"></div>
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
  <div class="card login-card border-0">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="login-logo-wrap">
          <img
            src="<?= asset('img/logo-kopsyah-transparent.png') ?>"
            alt="Logo Kopsyah"
            class="logo-login"
          >
        </div>
        <h4 class="login-brand-main mb-0">Kopsyah Talun</h4>
        <h3 class="login-brand-accent mb-0">Institut Attanwir</h3>
        <div class="login-divider"></div>
        <p class="text-muted small mb-0">Aplikasi Manajemen Simpanan &amp; Pembiayaan</p>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> py-2 small"><?= e($flash['message']) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('login') ?>" autocomplete="off">
        <?= CSRF::field() ?>
        <div class="mb-3">
          <label class="form-label" for="username">Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" id="username" name="username" required autofocus maxlength="50">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required>
            <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePw" aria-label="Tampilkan password" style="border-color:#dce7e0">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn btn-green w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
      </form>
    </div>
  </div>
</div>
<script>
document.getElementById('togglePw')?.addEventListener('click', function () {
  const pw = document.getElementById('password');
  const icon = this.querySelector('i');
  const show = pw.type === 'password';
  pw.type = show ? 'text' : 'password';
  icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
