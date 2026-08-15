<!DOCTYPE html>
<html lang="en" data-theme="<?= e(\Core\Session::get('theme', 'light')) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Admin') ?> | Graceland</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="brand"><span class="brand-mark"><i class="fas fa-mountain"></i></span> Graceland</div>
    <ul class="admin-nav">
      <li><a href="<?= url('/admin') ?>" class="<?= active_class('/admin') ?>"><i class="fas fa-chart-line"></i> Dashboard</a></li>
      <li><a href="<?= url('/admin/bookings') ?>" class="<?= active_class('/admin/bookings') ?>"><i class="fas fa-calendar-check"></i> Bookings</a></li>
      <li><a href="<?= url('/admin/packages') ?>" class="<?= active_class('/admin/packages') ?>"><i class="fas fa-suitcase"></i> Packages</a></li>
      <li><a href="<?= url('/admin/destinations') ?>" class="<?= active_class('/admin/destinations') ?>"><i class="fas fa-map"></i> Destinations</a></li>
      <li><a href="<?= url('/admin/customers') ?>" class="<?= active_class('/admin/customers') ?>"><i class="fas fa-users"></i> Customers</a></li>
      <li><a href="<?= url('/admin/reviews') ?>" class="<?= active_class('/admin/reviews') ?>"><i class="fas fa-star"></i> Reviews</a></li>
      <li><a href="<?= url('/admin/messages') ?>" class="<?= active_class('/admin/messages') ?>"><i class="fas fa-envelope"></i> Messages</a></li>
      <li><a href="<?= url('/admin/settings') ?>" class="<?= active_class('/admin/settings') ?>"><i class="fas fa-cog"></i> Settings</a></li>
      <li><a href="<?= url('/') ?>" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
      <li>
        <form method="post" action="<?= url('/logout') ?>"><?= csrf_field() ?>
          <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.7);padding:0.75rem 1.5rem;width:100%;text-align:left;cursor:pointer;font-size:0.9rem;">
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </form>
      </li>
    </ul>
  </aside>
  <div class="admin-main">
    <div class="admin-topbar">
      <h2 style="font-size:1.25rem;margin:0;"><?= e($title ?? 'Dashboard') ?></h2>
      <div class="d-flex align-center gap-2">
        <span class="text-muted"><?= e(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?></span>
      </div>
    </div>
    <div class="admin-content">
      <?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?= $content ?? '' ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>window.GRACELAND={url:<?= json_encode(rtrim(config('app.url'),'/')) ?>,csrf:<?= json_encode(csrf_token()) ?>};</script>
</body>
</html>
