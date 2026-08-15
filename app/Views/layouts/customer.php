<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Dashboard') ?> | Graceland</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<?php $solidNav = true; $isHome = false; include BASE_PATH . '/app/Views/partials/navbar.php'; ?>
<div class="customer-layout">
  <aside class="customer-sidebar">
    <ul class="customer-nav">
      <li><a href="<?= url('/dashboard') ?>" class="<?= active_class('/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="<?= url('/dashboard/bookings') ?>" class="<?= active_class('/dashboard/bookings') ?>"><i class="fas fa-suitcase"></i> Bookings</a></li>
      <li><a href="<?= url('/dashboard/wishlist') ?>" class="<?= active_class('/dashboard/wishlist') ?>"><i class="fas fa-heart"></i> Wishlist</a></li>
      <li><a href="<?= url('/dashboard/invoices') ?>" class="<?= active_class('/dashboard/invoices') ?>"><i class="fas fa-file-invoice"></i> Invoices</a></li>
      <li><a href="<?= url('/dashboard/notifications') ?>" class="<?= active_class('/dashboard/notifications') ?>"><i class="fas fa-bell"></i> Notifications</a></li>
      <li><a href="<?= url('/dashboard/profile') ?>" class="<?= active_class('/dashboard/profile') ?>"><i class="fas fa-user"></i> Profile</a></li>
      <li>
        <form method="post" action="<?= url('/logout') ?>"><?= csrf_field() ?>
          <button type="submit" style="background:none;border:none;padding:0.75rem 1.5rem;width:100%;text-align:left;cursor:pointer;font-size:0.9rem;color:var(--dark-800);">
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </form>
      </li>
    </ul>
  </aside>
  <div class="customer-main">
    <?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
    <?= $content ?? '' ?>
  </div>
</div>
<?php include BASE_PATH . '/app/Views/partials/footer.php'; ?>
<script>window.GRACELAND={url:<?= json_encode(rtrim(config('app.url'),'/')) ?>,csrf:<?= json_encode(csrf_token()) ?>};</script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
