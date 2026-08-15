<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80" alt="Safaris"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Safaris</li></ul>
    <h1>Safaris & Adventures</h1>
    <p>Luxury, budget, family, gorilla trekking, and more.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:2rem;">
      <a href="<?= url('/safaris') ?>" class="badge <?= !$activeCategory ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;">All</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= url('/safaris?category=' . $cat['slug']) ?>" class="badge <?= $activeCategory === $cat['slug'] ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="card-grid">
      <?php foreach ($packages['data'] as $pkg): ?>
        <article class="tour-card" data-aos="fade-up">
          <div class="tour-card-body">
            <div class="tour-card-meta"><span><?= (int)$pkg['duration_days'] ?> days</span><span><?= e(ucfirst(str_replace('-', ' ', $pkg['safari_type'] ?? 'safari'))) ?></span></div>
            <h3 class="tour-card-title"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($pkg['short_description'] ?? '', 90)) ?></p>
            <div class="tour-card-footer">
              <div class="price"><?= money($pkg['discount_price'] ?? $pkg['price']) ?></div>
              <a href="<?= url('/book/' . $pkg['slug']) ?>" class="btn btn-primary" style="padding:0.45rem 1rem;font-size:0.85rem;">Book</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (empty($packages['data'])): ?>
        <p class="text-muted">No safari packages in this category yet. <a href="<?= url('/packages') ?>">Browse all packages</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
