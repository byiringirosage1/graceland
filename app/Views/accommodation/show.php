<?php $solidNav = true; $amenities = $amenities ?? []; ?>
<section class="page-hero" style="height:400px;">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&q=80" alt="<?= e($accommodation['name']) ?>"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <h1><?= e($accommodation['name']) ?></h1>
    <p><?= str_repeat('★', (int)$accommodation['star_rating']) ?> · <?= e(ucfirst($accommodation['type'])) ?> · <?= e($accommodation['destination_name'] ?? '') ?></p>
  </div>
</section>
<section class="section">
  <div class="container split-layout split-layout--aside">
    <div>
      <p><?= e($accommodation['short_description'] ?? '') ?></p>
      <div class="mt-3"><?= $accommodation['description'] ?></div>
      <h2 class="mt-4 mb-2">Amenities</h2>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
        <?php foreach ($amenities as $a): ?>
          <span class="badge badge-success"><?= e($a) ?></span>
        <?php endforeach; ?>
      </div>
      <?php if ($accommodation['latitude']): ?>
      <h2 class="mt-4 mb-2">Location</h2>
      <div id="accMap" class="map-box"></div>
      <script>
      document.addEventListener('DOMContentLoaded',()=>{
        const map=L.map('accMap').setView([<?= $accommodation['latitude'] ?>,<?= $accommodation['longitude'] ?>],12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([<?= $accommodation['latitude'] ?>,<?= $accommodation['longitude'] ?>]).addTo(map);
      });
      </script>
      <?php endif; ?>
    </div>
    <aside>
      <div class="tour-card" style="padding:1.75rem;">
        <div class="price">from <?= money($accommodation['price_from']) ?></div>
        <p class="text-muted mb-3">per night</p>
        <a href="<?= url('/contact') ?>" class="btn btn-gold" style="width:100%;">Inquire</a>
        <p class="mt-2" style="font-size:0.85rem;"><i class="fas fa-clock"></i> Check-in <?= e(substr($accommodation['check_in_time']??'14:00',0,5)) ?> · Check-out <?= e(substr($accommodation['check_out_time']??'11:00',0,5)) ?></p>
      </div>
    </aside>
  </div>
</section>