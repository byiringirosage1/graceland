<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80" alt="Gallery"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <h1>Gallery</h1>
    <p>Images, videos, drone footage & virtual tours.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:2rem;">
      <a href="<?= url('/gallery') ?>" class="badge <?= !$activeType ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;">All</a>
      <?php foreach ($types as $t): ?>
        <a href="<?= url('/gallery?type=' . $t) ?>" class="badge <?= $activeType === $t ? 'badge-success' : 'badge-info' ?>" style="padding:0.5rem 1rem;"><?= e(ucfirst(str_replace('_', ' ', $t))) ?></a>
      <?php endforeach; ?>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
      <?php
      $placeholders = [
        'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=600&q=80',
        'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80',
        'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80',
        'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=600&q=80',
        'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&q=80',
      ];
      if (empty($items['data'])):
        foreach ($placeholders as $img): ?>
          <div style="aspect-ratio:1;border-radius:var(--radius-sm);overflow:hidden;">
            <img src="<?= $img ?>" alt="Rwanda" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
          </div>
        <?php endforeach;
      else:
        foreach ($items['data'] as $item): ?>
          <div style="aspect-ratio:1;border-radius:var(--radius-sm);overflow:hidden;background:var(--green-100);">
            <img src="<?= e($item['file_path']) ?>" alt="<?= e($item['alt_text'] ?? $item['title'] ?? '') ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
          </div>
        <?php endforeach;
      endif; ?>
    </div>
  </div>
</section>
