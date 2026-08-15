<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&q=80" alt="Accommodation"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Accommodation</li></ul>
    <h1>Where to Stay</h1>
    <p>Hotels, lodges, resorts, camping & guesthouses.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <form class="filter-bar" method="get">
      <input type="search" name="q" class="form-control" placeholder="Search..." value="<?= e($filters['q'] ?? '') ?>" style="flex:2;">
      <select name="type" class="form-control">
        <option value="">All types</option>
        <?php foreach ($types as $t): ?>
          <option value="<?= $t ?>" <?= ($filters['type'] ?? '') === $t ? 'selected' : '' ?>><?= e(ucfirst($t)) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="destination" class="form-control">
        <option value="">Destination</option>
        <?php foreach ($destinations as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= ($filters['destination'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-primary" type="submit">Filter</button>
    </form>
    <div class="card-grid">
      <?php foreach ($accommodations['data'] as $acc): ?>
        <article class="tour-card" data-aos="fade-up">
          <div class="tour-card-img">
            <div class="img-placeholder"><i class="fas fa-hotel"></i></div>
          </div>
          <div class="tour-card-body">
            <div class="tour-card-meta">
              <span><?= e(ucfirst($acc['type'])) ?></span>
              <span><?= str_repeat('★', (int)$acc['star_rating']) ?></span>
            </div>
            <h3 class="tour-card-title"><a href="<?= url('/accommodation/' . $acc['slug']) ?>"><?= e($acc['name']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($acc['short_description'] ?? '', 90)) ?></p>
            <div class="tour-card-footer">
              <div class="price">from <?= money($acc['price_from']) ?></div>
              <div class="rating"><?= stars((float)$acc['average_rating']) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
