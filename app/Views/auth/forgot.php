<div class="auth-page">
  <div class="auth-visual"><div class="auth-visual-content"><h1>Reset password</h1><p>We'll email you a secure link.</p></div></div>
  <div class="auth-form-wrap">
    <div class="auth-card">
      <h2 style="margin-bottom:1rem;">Forgot Password</h2>
      <?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
      <form method="post" action="<?= url('/forgot-password') ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Send Reset Link</button>
      </form>
      <p class="text-center mt-3"><a href="<?= url('/login') ?>">Back to login</a></p>
    </div>
  </div>
</div>
