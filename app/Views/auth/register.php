<div class="auth-page">
  <div class="auth-visual">
    <div class="auth-visual-content">
      <h1>Join Graceland</h1>
      <p>Create your account and start planning unforgettable Rwanda journeys.</p>
    </div>
  </div>
  <div class="auth-form-wrap">
    <div class="auth-card">
      <a href="<?= url('/') ?>" class="brand" style="color:var(--green-800);margin-bottom:1.5rem;display:inline-flex;">
        <span class="brand-mark"><i class="fas fa-mountain"></i></span> Graceland
      </a>
      <h2 style="margin-bottom:1rem;">Create Account</h2>
      <?php if (!empty($flashErrors)): ?>
        <div class="alert alert-error">
          <?php foreach ($flashErrors as $errs): foreach ((array)$errs as $err): ?>
            <div><?= e($err) ?></div>
          <?php endforeach; endforeach; ?>
        </div>
      <?php endif; ?>
      <form method="post" action="<?= url('/register') ?>">
        <?= csrf_field() ?>
        <div class="form-row">
          <div class="form-group"><label>First name</label><input type="text" name="first_name" class="form-control" required value="<?= e(old('first_name')) ?>"></div>
          <div class="form-group"><label>Last name</label><input type="text" name="last_name" class="form-control" required value="<?= e(old('last_name')) ?>"></div>
        </div>
        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required value="<?= e(old('email')) ?>"></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="phone" class="form-control" value="<?= e(old('phone')) ?>"></div>
        <div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="<?= e(old('country')) ?>"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
        <div class="form-group"><label>Confirm password</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
      </form>
      <p class="text-center mt-3 text-muted">Already registered? <a href="<?= url('/login') ?>">Login</a></p>
    </div>
  </div>
</div>
