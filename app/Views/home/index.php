<?php
$heroImages = [
  'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1920&q=80',
  'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1920&q=80',
];
$destImages = [
  'volcanoes-national-park' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80',
  'akagera-national-park' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
  'nyungwe-forest' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
  'lake-kivu' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
  'kigali' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80',
];
$pkgImages = [
  'mountain-gorilla-trekking' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=800&q=80',
  'akagera-big-five-safari' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
  'nyungwe-chimpanzee-canopy' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
  'lake-kivu-weekend' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
  'kigali-city-cultural-tour' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80',
];
?>

<!-- HERO -->
<section class="hero" aria-label="Welcome to Graceland Tourism">
  <div class="hero-media">
    <img src="<?= $heroImages[0] ?>" alt="Rwanda safari landscape" fetchpriority="high">
  </div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1 class="hero-brand">Graceland<br><span>Tourism</span></h1>
    <p class="hero-tagline">Discover the Land of a Thousand Hills — gorilla trekking, Big Five safaris, and lakeside luxury crafted for the discerning traveler.</p>
    <div class="hero-cta">
      <a href="<?= url('/packages') ?>" class="btn btn-gold">Explore Packages</a>
      <a href="<?= url('/ai-planner') ?>" class="btn btn-ghost"><i class="fas fa-magic"></i> AI Trip Planner</a>
    </div>
  </div>
</section>

<!-- SEARCH -->
<div class="hero-search">
  <form class="search-glass" action="<?= url('/packages') ?>" method="get" role="search">
    <div>
      <label for="globalSearch">Where to?</label>
      <input type="search" name="q" id="globalSearch" placeholder="Gorillas, Akagera, Lake Kivu..." autocomplete="off">
      <div id="searchResults"></div>
    </div>
    <div>
      <label for="destFilter">Destination</label>
      <select name="destination" id="destFilter">
        <option value="">All destinations</option>
        <?php foreach ($featuredDestinations as $d): ?>
          <option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="durationFilter">Duration</label>
      <select name="duration" id="durationFilter">
        <option value="">Any</option>
        <option value="1">1 day</option>
        <option value="3">Up to 3 days</option>
        <option value="7">Up to 7 days</option>
        <option value="14">Up to 14 days</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary" style="height:48px;"><i class="fas fa-search"></i> Search</button>
  </form>
</div>

<!-- DESTINATIONS -->
<section class="section">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Explore Rwanda</span>
      <h2 class="section-title">Featured Destinations</h2>
      <p class="section-desc">From misty volcanoes to savannah plains and shimmering lakes — Rwanda's landscapes await.</p>
    </div>
    <div class="card-grid card-grid--dest">
      <?php foreach ($featuredDestinations as $i => $dest): ?>
        <a href="<?= url('/destinations/' . $dest['slug']) ?>" class="dest-card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
          <img src="<?= e($destImages[$dest['slug']] ?? $heroImages[0]) ?>" alt="<?= e($dest['name']) ?>" loading="lazy">
          <div class="dest-card-overlay">
            <h3><?= e($dest['name']) ?></h3>
            <p><?= e($dest['region'] ?? $dest['country']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= url('/destinations') ?>" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);">View All Destinations</a>
    </div>
  </div>
</section>

<!-- PACKAGES -->
<section class="section" style="background:var(--white);">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Handcrafted Journeys</span>
      <h2 class="section-title">Popular Packages</h2>
      <p class="section-desc">Curated experiences designed for adventure, luxury, and unforgettable wildlife encounters.</p>
    </div>
    <div class="card-grid">
      <?php foreach ($featuredPackages as $i => $pkg): ?>
        <?php
          $price = $pkg['discount_price'] ?? $pkg['price'];
          $img = $pkgImages[$pkg['slug']] ?? $heroImages[0];
        ?>
        <article class="tour-card" data-aos="fade-up" data-aos-delay="<?= $i * 70 ?>">
          <div class="tour-card-img">
            <img src="<?= e($img) ?>" alt="<?= e($pkg['title']) ?>" loading="lazy">
            <?php if (!empty($pkg['discount_percent'])): ?>
              <span class="tour-card-badge">-<?= (int)$pkg['discount_percent'] ?>%</span>
            <?php elseif (!empty($pkg['is_featured'])): ?>
              <span class="tour-card-badge">Featured</span>
            <?php endif; ?>
          </div>
          <div class="tour-card-body">
            <div class="tour-card-meta">
              <span><i class="fas fa-clock"></i> <?= (int)$pkg['duration_days'] ?> days</span>
              <span><i class="fas fa-map-marker-alt"></i> <?= e($pkg['destination_name'] ?? 'Rwanda') ?></span>
            </div>
            <h3 class="tour-card-title"><a href="<?= url('/packages/' . $pkg['slug']) ?>"><?= e($pkg['title']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($pkg['short_description'] ?? '', 90)) ?></p>
            <div class="tour-card-footer">
              <div class="price">
                <?php if (!empty($pkg['discount_price'])): ?>
                  <span class="old"><?= money($pkg['price'], $pkg['currency'] ?? 'USD') ?></span>
                <?php endif; ?>
                <?= money($price, $pkg['currency'] ?? 'USD') ?>
                <small>/ person</small>
              </div>
              <div class="rating"><?= stars((float)($pkg['average_rating'] ?? 5)) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= url('/packages') ?>" class="btn btn-primary">Browse All Packages</a>
    </div>
  </div>
</section>

<!-- EXPERIENCES STRIP -->
<section class="section">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Beyond the Ordinary</span>
      <h2 class="section-title">Travel Experiences</h2>
    </div>
    <div class="card-grid card-grid--compact">
      <?php
      $experiences = [
        ['icon' => 'fa-paw', 'title' => 'Gorilla Trekking', 'url' => '/safaris?category=gorilla-trekking'],
        ['icon' => 'fa-binoculars', 'title' => 'Big Five Safari', 'url' => '/safaris?category=luxury-safaris'],
        ['icon' => 'fa-water', 'title' => 'Lake Kivu', 'url' => '/experiences?category=lake-kivu'],
        ['icon' => 'fa-tree', 'title' => 'Canopy Walk', 'url' => '/experiences?category=canopy-walk'],
        ['icon' => 'fa-mug-hot', 'title' => 'Coffee Tours', 'url' => '/experiences?category=coffee-tours'],
        ['icon' => 'fa-camera', 'title' => 'Photography', 'url' => '/safaris?category=photography-tours'],
      ];
      foreach ($experiences as $i => $ex): ?>
        <a href="<?= url($ex['url']) ?>" class="tour-card" style="text-align:center;padding:2rem 1.5rem;" data-aos="zoom-in" data-aos-delay="<?= $i * 60 ?>">
          <div style="width:64px;height:64px;margin:0 auto 1rem;border-radius:16px;background:linear-gradient(135deg,var(--green-100),var(--gold-100));display:grid;place-items:center;font-size:1.5rem;color:var(--green-700);">
            <i class="fas <?= $ex['icon'] ?>"></i>
          </div>
          <h3 style="font-size:1.15rem;"><?= e($ex['title']) ?></h3>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats-band">
  <div class="container">
    <div class="stats-row">
      <?php foreach ($statistics as $stat): ?>
        <div class="stat-item" data-aos="fade-up">
          <h3><?= e($stat['value']) ?></h3>
          <p><?= e($stat['label']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Guest Stories</span>
      <h2 class="section-title">What Travelers Say</h2>
    </div>
    <div class="swiper testimonial-swiper">
      <div class="swiper-wrapper">
        <?php foreach ($testimonials as $t): ?>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <div class="stars"><?= stars((float)$t['rating']) ?></div>
              <blockquote>"<?= e($t['content']) ?>"</blockquote>
              <div class="testimonial-author">
                <div class="avatar"><?= e(strtoupper(substr($t['name'], 0, 1))) ?></div>
                <div>
                  <strong><?= e($t['name']) ?></strong>
                  <div class="text-muted" style="font-size:0.85rem;"><?= e($t['title'] ?? '') ?><?= $t['country'] ? ' · ' . e($t['country']) : '' ?></div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination" style="margin-top:1.5rem;position:relative;"></div>
    </div>
  </div>
</section>

<!-- GALLERY PREVIEW -->
<section class="section" style="background:var(--white);">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Visual Journey</span>
      <h2 class="section-title">Gallery</h2>
    </div>
    <div class="gallery-mosaic">
      <?php
      $galleryPreview = [
        'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=600&q=80',
        'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80',
        'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80',
      ];
      foreach ($galleryPreview as $i => $g): ?>
        <a href="<?= url('/gallery') ?>" class="gallery-mosaic__item <?= $i === 0 ? 'gallery-mosaic__item--large' : '' ?>">
          <img src="<?= $g ?>" alt="Rwanda travel" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BLOG -->
<?php if (!empty($latestPosts)): ?>
<section class="section">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">Insights</span>
      <h2 class="section-title">From Our Blog</h2>
    </div>
    <div class="card-grid">
      <?php foreach ($latestPosts as $post): ?>
        <article class="tour-card" data-aos="fade-up">
          <div class="tour-card-body">
            <div class="tour-card-meta">
              <span><?= e($post['category_name'] ?? 'Travel') ?></span>
              <span><?= date('M j, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
            </div>
            <h3 class="tour-card-title"><a href="<?= url('/blog/' . $post['slug']) ?>"><?= e($post['title']) ?></a></h3>
            <p class="tour-card-desc"><?= e(str_limit($post['excerpt'] ?? '', 120)) ?></p>
            <a href="<?= url('/blog/' . $post['slug']) ?>" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);padding:0.5rem 1rem;font-size:0.85rem;">Read More</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- NEWSLETTER -->
<section class="section">
  <div class="container">
    <div class="newsletter-band" data-aos="fade-up">
      <div>
        <h2>Stay Inspired</h2>
        <p style="opacity:0.85;">Travel tips, exclusive offers, and Rwanda stories delivered to your inbox.</p>
      </div>
      <form id="newsletterForm" class="newsletter-form">
        <input type="email" name="email" placeholder="Your email address" required aria-label="Email">
        <button type="submit" class="btn btn-gold">Subscribe</button>
      </form>
      <p id="newsletterMsg" style="grid-column:1/-1;margin:0;font-size:0.9rem;"></p>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<?php if (!empty($partners)): ?>
<section class="section" style="padding-top:0;">
  <div class="container">
    <p class="text-center section-eyebrow mb-3">Trusted Partners</p>
    <div class="partners-row">
      <?php foreach ($partners as $p): ?>
        <span style="font-weight:600;color:var(--gray-600);font-size:1.1rem;"><?= e($p['name']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
