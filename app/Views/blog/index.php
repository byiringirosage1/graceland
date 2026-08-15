<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&q=80" alt="Blog"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>Blog</li></ul>
    <h1>Travel Blog</h1>
    <p>Tips, visa info, wildlife stories, and Rwanda culture.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:2rem;">
      <a href="<?= url('/blog') ?>" class="badge <?= !$activeCategory ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;">All</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= url('/blog?category=' . $cat['slug']) ?>" class="badge <?= $activeCategory === $cat['slug'] ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if (empty($posts['data'])): ?>
      <div class="tour-card" style="padding:3rem;text-align:center;">
        <h3>Coming Soon</h3>
        <p class="text-muted">Our travel writers are preparing fresh stories. Check back soon, or <a href="<?= url('/faq') ?>">browse our FAQ</a>.</p>
      </div>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($posts['data'] as $post): ?>
          <article class="tour-card">
            <div class="tour-card-body">
              <div class="tour-card-meta"><span><?= e($post['category_name'] ?? 'Travel') ?></span></div>
              <h3 class="tour-card-title"><a href="<?= url('/blog/' . $post['slug']) ?>"><?= e($post['title']) ?></a></h3>
              <p class="tour-card-desc"><?= e(str_limit($post['excerpt'] ?? '', 120)) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
