<?php
$solidNav = true;
$pkgImages = [
  'mountain-gorilla-trekking' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1600&q=80',
  'akagera-big-five-safari' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80',
  'nyungwe-chimpanzee-canopy' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1600&q=80',
  'lake-kivu-weekend' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80',
  'kigali-city-cultural-tour' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=1600&q=80',
];
$hero = $pkgImages[$package['slug']] ?? 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1600&q=80';
?>
<section class="page-hero" style="height:480px;">
  <div class="hero-media"><img src="<?= e($hero) ?>" alt="<?= e($package['title']) ?>"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb">
      <li><a href="<?= url('/') ?>">Home</a></li><li>/</li>
      <li><a href="<?= url('/packages') ?>">Packages</a></li><li>/</li>
      <li><?= e(str_limit($package['title'], 40)) ?></li>
    </ul>
    <h1><?= e($package['title']) ?></h1>
    <div class="page-hero-meta">
      <span><i class="fas fa-clock"></i> <?= (int)$package['duration_days'] ?> days / <?= (int)$package['duration_nights'] ?> nights</span>
      <span><i class="fas fa-signal"></i> <?= e(ucfirst($package['difficulty'])) ?></span>
      <span><i class="fas fa-users"></i> Max <?= (int)$package['max_guests'] ?> guests</span>
      <span class="rating"><?= stars((float)$package['average_rating']) ?> (<?= (int)$package['review_count'] ?>)</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-layout split-layout--wide">
    <div>
      <p class="mb-3" style="font-size:1.1rem;"><?= e($package['short_description'] ?? '') ?></p>
      <div><?= $package['description'] ?></div>

      <h2 class="mt-4 mb-2" style="font-size:1.75rem;">Itinerary</h2>
      <div class="tour-card" style="padding:1.75rem;"><?= $package['itinerary'] ?></div>

      <div class="card-grid grid-2 mt-4">
        <div class="tour-card" style="padding:1.5rem;">
          <h3 style="font-size:1.2rem;color:var(--green-700);margin-bottom:0.75rem;"><i class="fas fa-check-circle"></i> Included</h3>
          <div class="text-muted" style="white-space:pre-line;"><?= e($package['included'] ?? '') ?></div>
        </div>
        <div class="tour-card" style="padding:1.5rem;">
          <h3 style="font-size:1.2rem;color:#a1281f;margin-bottom:0.75rem;"><i class="fas fa-times-circle"></i> Excluded</h3>
          <div class="text-muted" style="white-space:pre-line;"><?= e($package['excluded'] ?? '') ?></div>
        </div>
      </div>

      <h2 class="mt-4 mb-2" style="font-size:1.5rem;">Accommodation</h2>
      <p class="text-muted"><?= e($package['accommodation'] ?? '') ?></p>
      <h2 class="mt-3 mb-2" style="font-size:1.5rem;">Meals & Transport</h2>
      <p class="text-muted"><strong>Meals:</strong> <?= e($package['meals'] ?? '') ?></p>
      <p class="text-muted"><strong>Transport:</strong> <?= e($package['transport'] ?? '') ?></p>

      <h2 class="mt-4 mb-2" style="font-size:1.5rem;">Cancellation Policy</h2>
      <p class="text-muted"><?= e($package['cancellation_policy'] ?? '') ?></p>

      <?php if (!empty($availability)): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.5rem;">Available Dates</h2>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
        <?php foreach (array_slice($availability, 0, 10) as $a): ?>
          <span class="badge badge-info"><?= date('M j, Y', strtotime($a['start_date'])) ?> · <?= (int)$a['available_slots'] ?> spots</span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if (!empty($reviews)): ?>
      <h2 class="mt-4 mb-2" style="font-size:1.5rem;">Reviews</h2>
      <?php foreach ($reviews as $r): ?>
        <div class="tour-card" style="padding:1.25rem;margin-bottom:0.75rem;">
          <div class="rating mb-1"><?= stars((float)$r['rating']) ?></div>
          <strong><?= e(($r['first_name'] ?? 'Guest') . ' ' . ($r['last_name'] ?? '')) ?></strong>
          <p class="text-muted mt-1"><?= e($r['comment']) ?></p>
        </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <aside>
      <div class="tour-card sticky-aside" style="padding:1.75rem;">
        <div class="price" style="font-size:2.25rem;margin-bottom:0.25rem;">
          <?php if (!empty($package['discount_price'])): ?>
            <span class="old" style="font-size:1.1rem;"><?= money($package['price']) ?></span>
          <?php endif; ?>
          <?= money($displayPrice) ?>
        </div>
        <p class="text-muted mb-3">per person</p>
        <a href="<?= url('/book/' . $package['slug']) ?>" class="btn btn-gold" style="width:100%;margin-bottom:0.75rem;font-size:1rem;">Book Now</a>
        <?php if (is_auth()): ?>
          <button type="button" class="btn btn-outline" style="width:100%;color:var(--green-700);border-color:var(--green-700);" onclick="toggleWish(<?= (int)$package['id'] ?>)">
            <i class="far fa-heart"></i> Save to Wishlist
          </button>
        <?php endif; ?>
        <hr style="margin:1.5rem 0;border:none;border-top:1px solid var(--gray-200);">
        <p style="font-size:0.85rem;"><i class="fas fa-map-marker-alt"></i> <?= e($package['destination_name'] ?? 'Rwanda') ?></p>
        <p style="font-size:0.85rem;"><i class="fas fa-tag"></i> <?= e(ucfirst($package['package_type'] ?? 'tour')) ?></p>
      </div>
    </aside>
  </div>
</section>

<?php if (!empty($related)): ?>
<section class="section" style="background:var(--white);">
  <div class="container">
    <h2 class="section-title" style="text-align:left;margin-bottom:1.5rem;">You May Also Like</h2>
    <div class="card-grid">
      <?php foreach ($related as $pkg): ?>
        <article class="tour-card">
          <div class="tour-card-body">
            <h3 class="tour-card-title" style="font-size:1.2rem;"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
            <div class="price" style="font-size:1.25rem;"><?= money($pkg['discount_price'] ?? $pkg['price']) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
async function toggleWish(id) {
  const fd = new FormData();
  fd.append('package_id', id);
  fd.append('_csrf_token', window.GRACELAND.csrf);
  const res = await fetch(window.GRACELAND.url + '/dashboard/wishlist', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
  const data = await res.json();
  alert(data.added ? 'Added to wishlist!' : 'Removed from wishlist');
}
</script>