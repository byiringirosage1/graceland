<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80" alt="Experiences"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Experiences</li></ul>
    <h1>Experiences</h1>
    <p>Lake Kivu, canopy walks, coffee tours, and luxury moments.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:2rem;">
      <a href="<?= url('/experiences') ?>" class="badge <?= !$activeCategory ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;">All</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= url('/experiences?category=' . $cat['slug']) ?>" class="badge <?= $activeCategory === $cat['slug'] ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="card-grid">
      <?php foreach ($packages['data'] as $pkg): ?>
        <article class="tour-card" data-aos="fade-up">
          <div class="tour-card-body">
            <h3 class="tour-card-title"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($pkg['short_description'] ?? '', 100)) ?></p>
            <div class="tour-card-footer">
              <div class="price"><?= money($pkg['discount_price'] ?? $pkg['price']) ?></div>
              <a href="<?= url('/book/' . $pkg['slug']) ?>" class="btn btn-gold" style="padding:0.45rem 1rem;font-size:0.85rem;">Book</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (empty($packages['data'])): ?>
        <p class="text-muted">Explore our <a href="<?= url('/packages') ?>">full package list</a> for experiences.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
