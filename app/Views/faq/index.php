<?php $solidNav = true; ?>
<section class="page-hero" style="height:320px;">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=1600&q=80" alt="FAQ"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content"><h1>Frequently Asked Questions</h1></div>
</section>
<section class="section">
  <div class="container" style="max-width:800px;">
    <form method="get" class="inline-form mb-3">
      <input type="search" name="q" class="form-control" placeholder="Search FAQ..." value="<?= e($q ?? '') ?>">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.5rem;">
      <a href="<?= url('/faq') ?>" class="badge badge-info" style="padding:0.4rem 0.9rem;">All</a>
      <?php foreach ($categories as $c): ?>
        <a href="<?= url('/faq?category=' . urlencode($c['category'])) ?>" class="badge <?= ($activeCategory ?? '') === $c['category'] ? 'badge-success' : 'badge-info' ?>" style="padding:0.4rem 0.9rem;"><?= e(ucfirst($c['category'])) ?></a>
      <?php endforeach; ?>
    </div>
    <?php foreach ($faqs as $i => $faq): ?>
      <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
        <button type="button" class="faq-q"><?= e($faq['question']) ?> <i class="fas fa-chevron-down"></i></button>
        <div class="faq-a"><?= nl2br(e($faq['answer'])) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
