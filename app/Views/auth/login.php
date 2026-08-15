<div class="auth-page">
  <div class="auth-visual">
    <div class="auth-visual-content">
      <h1>Welcome back</h1>
      <p>Sign in to manage bookings, wishlists, and your Rwanda adventures.</p>
    </div>
  </div>
  <div class="auth-form-wrap">
    <div class="auth-card">
      <a href="<?= url('/') ?>" class="brand" style="color:var(--green-800);margin-bottom:1.5rem;display:inline-flex;">
        <span class="brand-mark"><i class="fas fa-mountain"></i></span> Graceland
      </a>
      <h2 style="margin-bottom:0.35rem;">Login</h2>
      <p class="text-muted mb-3">Enter your credentials to continue</p>
      <?php if (!empty($flashError)): ?><div class="alert alert-error"><?= e($flashError) ?></div><?php endif; ?>
      <?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
      <form method="post" action="<?= url('/login') ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required value="<?= e(old('email')) ?>" autocomplete="email">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required autocomplete="current-password">
        </div>
        <div class="d-flex justify-between align-center mb-3">
          <label style="font-weight:400;font-size:0.9rem;"><input type="checkbox" name="remember" value="1"> Remember me</label>
          <a href="<?= url('/forgot-password') ?>" style="font-size:0.9rem;">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
      </form>
      <p class="text-center mt-3 text-muted">Don't have an account? <a href="<?= url('/register') ?>">Register</a></p>
      <p class="text-center mt-2" style="font-size:0.8rem;color:var(--gray-400);">Demo: admin@gracelandtourism.com / password</p>
    </div>
  </div>
</div>
