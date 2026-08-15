<?php
$solidNav = true;
$images = [
  'volcanoes-national-park' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1600&q=80',
  'akagera-national-park' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80',
  'nyungwe-forest' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1600&q=80',
  'lake-kivu' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80',
  'kigali' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=1600&q=80',
];
$hero = $images[$destination['slug']] ?? $images['akagera-national-park'];
?>
<section class="page-hero" style="height:520px;">
  <div class="hero-media"><img src="<?= e($hero) ?>" alt="<?= e($destination['name']) ?>"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb">
      <li><a href="<?= url('/') ?>">Home</a></li><li>/</li>
      <li><a href="<?= url('/destinations') ?>">Destinations</a></li><li>/</li>
      <li><?= e($destination['name']) ?></li>
    </ul>
    <h1><?= e($destination['name']) ?></h1>
    <p><?= e($destination['short_description'] ?? '') ?></p>
  </div>
</section>

<section class="section">
  <div class="container split-layout split-layout--aside">
    <div>
      <div data-aos="fade-up"><?= $destination['description'] ?></div>

      <?php if (!empty($activities)): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Activities</h2>
      <div style="display:flex;flex-wrap:wrap;gap:0.75rem;">
        <?php foreach ($activities as $act): ?>
          <span class="badge badge-success" style="padding:0.5rem 1rem;font-size:0.85rem;"><?= e($act) ?></span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Weather & Climate</h2>
      <div class="tour-card" style="padding:1.5rem;">
        <p><strong>Climate:</strong> <?= e($destination['climate'] ?? 'N/A') ?></p>
        <p><strong>Best season:</strong> <?= e($destination['best_season'] ?? 'Year-round') ?></p>
        <p class="text-muted mt-1"><?= e($destination['weather_info'] ?? '') ?></p>
      </div>

      <?php if ($destination['latitude'] && $destination['longitude']): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Location</h2>
      <div id="destMap" class="map-box" data-lat="<?= e($destination['latitude']) ?>" data-lng="<?= e($destination['longitude']) ?>" data-name="<?= e($destination['name']) ?>"></div>
      <?php endif; ?>

      <?php if (!empty($packages)): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Tour Packages</h2>
      <div class="card-grid">
        <?php foreach ($packages as $pkg): ?>
          <article class="tour-card">
            <div class="tour-card-body">
              <h3 class="tour-card-title" style="font-size:1.2rem;"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
              <div class="tour-card-footer">
                <div class="price" style="font-size:1.25rem;"><?= money($pkg['discount_price'] ?? $pkg['price']) ?></div>
                <a href="<?= url('/book/' . $pkg['slug']) ?>" class="btn btn-primary" style="padding:0.5rem 1rem;font-size:0.85rem;">Book</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if (!empty($hotels)): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Nearby Hotels</h2>
      <div class="card-grid">
        <?php foreach ($hotels as $h): ?>
          <article class="tour-card">
            <div class="tour-card-body">
              <h3 class="tour-card-title" style="font-size:1.15rem;"><a href="<?= url('/accommodation/' . $h['slug']) ?>"><?= e($h['name']) ?></a></h3>
              <p class="text-muted"><?= str_repeat('★', (int)$h['star_rating']) ?> · from <?= money($h['price_from']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <aside>
      <div class="tour-card sticky-aside" style="padding:1.75rem;">
        <h3 style="margin-bottom:1rem;">Plan Your Visit</h3>
        <p class="text-muted mb-2"><?= e($destination['region'] ?? '') ?>, <?= e($destination['country']) ?></p>
        <a href="<?= url('/packages?destination=' . $destination['id']) ?>" class="btn btn-gold" style="width:100%;margin-bottom:0.75rem;">View Packages</a>
        <a href="<?= url('/contact') ?>" class="btn btn-outline" style="width:100%;color:var(--green-700);border-color:var(--green-700);">Ask an Expert</a>
        <hr style="margin:1.5rem 0;border:none;border-top:1px solid var(--gray-200);">
        <p style="font-size:0.85rem;"><i class="fas fa-calendar"></i> Best: <?= e($destination['best_season'] ?? 'Year-round') ?></p>
      </div>
    </aside>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const el = document.getElementById('destMap');
  if (!el || typeof L === 'undefined') return;
  const lat = parseFloat(el.dataset.lat), lng = parseFloat(el.dataset.lng);
  const map = L.map('destMap').setView([lat, lng], 10);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OSM' }).addTo(map);
  L.marker([lat, lng]).addTo(map).bindPopup(el.dataset.name);
});
</script>
