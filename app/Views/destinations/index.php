<?php
$solidNav = true;
$images = [
  'volcanoes-national-park' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80',
  'akagera-national-park' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
  'nyungwe-forest' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
  'lake-kivu' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
  'kigali' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80',
];
?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80" alt="Destinations"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Destinations</li></ul>
    <h1>Destinations</h1>
    <p>Explore Rwanda's most captivating places.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid">
      <?php foreach ($destinations['data'] as $i => $dest): ?>
        <a href="<?= url('/destinations/' . $dest['slug']) ?>" class="dest-card" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
          <img src="<?= e($images[$dest['slug']] ?? 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80') ?>" alt="<?= e($dest['name']) ?>" loading="lazy">
          <div class="dest-card-overlay">
            <h3><?= e($dest['name']) ?></h3>
            <p><?= e(str_limit($dest['short_description'] ?? '', 80)) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
