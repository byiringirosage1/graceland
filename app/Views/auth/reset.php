<div class="auth-page">
  <div class="auth-visual"><div class="auth-visual-content"><h1>New password</h1></div></div>
  <div class="auth-form-wrap">
    <div class="auth-card">
      <h2 style="margin-bottom:1rem;">Reset Password</h2>
      <?php if (!empty($flashError)): ?><div class="alert alert-error"><?= e($flashError) ?></div><?php endif; ?>
      <form method="post" action="<?= url('/reset-password') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
        <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
        <div class="form-group"><label>New password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
        <div class="form-group"><label>Confirm</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Update Password</button>
      </form>
    </div>
  </div>
</div>
