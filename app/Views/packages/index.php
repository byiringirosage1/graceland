<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80" alt="Packages"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Packages</li></ul>
    <h1>Tour Packages</h1>
    <p>Premium Rwanda journeys for every traveler.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form method="get" action="<?= url('/packages') ?>" id="packageFilters" class="filter-bar">
      <div style="flex:2;min-width:180px;">
        <label class="sr-only">Search</label>
        <input type="search" name="q" class="form-control" placeholder="Search packages..." value="<?= e($filters['q'] ?? '') ?>">
      </div>
      <div style="min-width:160px;">
        <select name="destination" class="form-control">
          <option value="">All destinations</option>
          <?php foreach ($destinations as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ($filters['destination'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="min-width:120px;">
        <select name="duration" class="form-control">
          <option value="">Duration</option>
          <option value="3" <?= ($filters['duration'] ?? '') == '3' ? 'selected' : '' ?>>≤ 3 days</option>
          <option value="7" <?= ($filters['duration'] ?? '') == '7' ? 'selected' : '' ?>>≤ 7 days</option>
        </select>
      </div>
      <div style="min-width:140px;">
        <select name="sort" class="form-control">
          <option value="featured">Featured</option>
          <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price ↑</option>
          <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price ↓</option>
          <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Top rated</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <p class="text-muted mb-3"><?= (int)$packages['total'] ?> packages found</p>

    <div class="card-grid" id="packageGrid">
      <?php
      $pkgImages = [
        'mountain-gorilla-trekking' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80',
        'akagera-big-five-safari' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
        'nyungwe-chimpanzee-canopy' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
        'lake-kivu-weekend' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
        'kigali-city-cultural-tour' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80',
      ];
      foreach ($packages['data'] as $i => $pkg):
        $price = $pkg['discount_price'] ?? $pkg['price'];
        $img = $pkgImages[$pkg['slug']] ?? 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80';
      ?>
        <article class="tour-card" data-aos="fade-up" data-aos-delay="<?= min($i * 50, 200) ?>">
          <div class="tour-card-img">
            <img src="<?= e($img) ?>" alt="<?= e($pkg['title']) ?>" loading="lazy">
            <?php if (!empty($pkg['discount_percent'])): ?><span class="tour-card-badge">-<?= (int)$pkg['discount_percent'] ?>%</span><?php endif; ?>
          </div>
          <div class="tour-card-body">
            <div class="tour-card-meta">
              <span><i class="fas fa-clock"></i> <?= (int)$pkg['duration_days'] ?> days</span>
              <span><i class="fas fa-signal"></i> <?= e(ucfirst($pkg['difficulty'] ?? 'easy')) ?></span>
            </div>
            <h3 class="tour-card-title"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($pkg['short_description'] ?? '', 90)) ?></p>
            <div class="tour-card-footer">
              <div class="price">
                <?php if (!empty($pkg['discount_price'])): ?><span class="old"><?= money($pkg['price']) ?></span><?php endif; ?>
                <?= money($price) ?><small>/ person</small>
              </div>
              <div class="rating"><?= stars((float)($pkg['average_rating'] ?? 0)) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($packages['last_page'] > 1): ?>
      <div class="pagination">
        <?php for ($p = 1; $p <= $packages['last_page']; $p++): ?>
          <a href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>" class="<?= $p === $packages['current_page'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
