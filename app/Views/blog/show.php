<?php $solidNav = true; ?>
<section class="page-hero" style="height:360px;">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&q=80" alt="<?= e($post['title']) ?>"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/blog') ?>">Blog</a></li><li>/</li><li><?= e(str_limit($post['title'], 40)) ?></li></ul>
    <h1><?= e($post['title']) ?></h1>
    <p>By <?= e($post['first_name'] . ' ' . $post['last_name']) ?> · <?= date('F j, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:800px;">
    <article style="font-size:1.1rem;line-height:1.8;">
      <?php if ($post['excerpt']): ?><p class="lead" style="font-size:1.25rem;color:var(--gray-600);margin-bottom:2rem;"><?= e($post['excerpt']) ?></p><?php endif; ?>
      <?= $post['content'] ?>
    </article>
  </div>
</section>
