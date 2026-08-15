<?php $solidNav = true; ?>
<section class="page-hero" style="height:280px;">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&q=80" alt="Search"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content"><h1>Search<?= $q ? ': "' . e($q) . '"' : '' ?></h1></div>
</section>
<section class="section">
  <div class="container">
    <form method="get" class="inline-form mb-3">
      <input type="search" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Search tours & destinations...">
      <button class="btn btn-primary">Search</button>
    </form>
    <h2 style="font-size:1.4rem;margin-bottom:1rem;">Packages (<?= (int)$packages['total'] ?>)</h2>
    <div class="card-grid mb-3">
      <?php foreach ($packages['data'] as $pkg): ?>
        <article class="tour-card"><div class="tour-card-body">
          <h3 class="tour-card-title"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
          <div class="price"><?= money($pkg['discount_price'] ?? $pkg['price']) ?></div>
        </div></article>
      <?php endforeach; ?>
    </div>
    <h2 style="font-size:1.4rem;margin-bottom:1rem;">Destinations (<?= (int)$destinations['total'] ?>)</h2>
    <div class="card-grid">
      <?php foreach ($destinations['data'] as $d): ?>
        <article class="tour-card"><div class="tour-card-body">
          <h3 class="tour-card-title"><a href="<?= url('/destinations/' . $d['slug']) ?>"><?= e($d['name']) ?></a></h3>
          <p class="text-muted"><?= e(str_limit($d['short_description'] ?? '', 80)) ?></p>
        </div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
