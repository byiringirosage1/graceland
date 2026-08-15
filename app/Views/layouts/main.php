<?php
$theme = \Core\Session::get('theme', 'light');
$pageTitle = $title ?? 'Graceland Tourism';
$metaDesc = $metaDescription ?? 'Experience Rwanda with Graceland Tourism – gorilla trekking, Big Five safaris, and luxury adventures.';
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir && str_starts_with($reqPath, $scriptDir)) {
    $reqPath = substr($reqPath, strlen($scriptDir)) ?: '/';
}
$canonical = $canonical ?? url($reqPath === '/' ? '/' : $reqPath);
$isHome = ($title ?? '') && str_contains($pageTitle, 'Premium Rwanda');
$solidNav = !empty($solidNav);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= e($canonical) ?>">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDesc) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:site_name" content="Graceland Tourism">
  <meta property="og:image" content="<?= e($ogImage ?? asset('images/og-default.jpg')) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($metaDesc) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "TravelAgency",
    "name": "Graceland Tourism",
    "url": "<?= e(url('/')) ?>",
    "description": "<?= e($metaDesc) ?>",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Kigali",
      "addressCountry": "RW"
    },
    "telephone": "+250788000000"
  }
  </script>
</head>
<body>
  <?php include BASE_PATH . '/app/Views/partials/navbar.php'; ?>

  <?php if (!empty($flashSuccess)): ?>
    <div class="container" style="padding-top: calc(var(--nav-h) + 1rem);">
      <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    </div>
  <?php endif; ?>
  <?php if (!empty($flashError)): ?>
    <div class="container" style="padding-top: calc(var(--nav-h) + 1rem);">
      <div class="alert alert-error"><?= e($flashError) ?></div>
    </div>
  <?php endif; ?>

  <main>
    <?= $content ?? '' ?>
  </main>

  <?php include BASE_PATH . '/app/Views/partials/footer.php'; ?>
  <?php include BASE_PATH . '/app/Views/partials/widgets.php'; ?>

  <script>
    window.GRACELAND = {
      url: <?= json_encode(rtrim(config('app.url'), '/')) ?>,
      csrf: <?= json_encode(csrf_token()) ?>,
      whatsapp: <?= json_encode(env('WHATSAPP_NUMBER', '+250788000000')) ?>
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="<?= asset('js/app.js') ?>"></script>
  <?php if (!empty($extraScripts)): ?>
    <?= $extraScripts ?>
  <?php endif; ?>
</body>
</html>
