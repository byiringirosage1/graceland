<h1 style="margin-bottom:1.5rem;">Wishlist</h1>
<div class="card-grid">
  <?php foreach ($items as $item): ?>
    <article class="tour-card">
      <div class="tour-card-body">
        <h3 class="tour-card-title"><a href="<?= url('/packages/' . $item['slug']) ?>"><?= e($item['title']) ?></a></h3>
        <div class="price"><?= money($item['discount_price'] ?? $item['price']) ?></div>
        <a href="<?= url('/book/' . $item['slug']) ?>" class="btn btn-gold mt-2" style="padding:0.45rem 1rem;font-size:0.85rem;">Book Now</a>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (empty($items)): ?><p class="text-muted">Your wishlist is empty. <a href="<?= url('/packages') ?>">Explore packages</a></p><?php endif; ?>
</div>
