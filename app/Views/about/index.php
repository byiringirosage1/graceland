<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media">
    <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1600&q=80" alt="About Graceland Tourism" loading="eager">
  </div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <ul class="breadcrumb"><li><a href="<?= url('/') ?>">Home</a></li><li>/</li><li>About</li></ul>
    <h1>About Graceland</h1>
    <p style="max-width:560px;margin:0 auto;">Rwanda's storyteller of the wild — crafting premium journeys since day one.</p>
  </div>
</section>

<section class="section">
  <div class="container split-layout">
    <div data-aos="fade-right">
      <span class="section-eyebrow">Our Story</span>
      <h2 class="section-title" style="text-align:left;">Born from a love of Rwanda</h2>
      <p class="text-muted mb-2">Graceland Tourism was founded to share Rwanda's extraordinary landscapes, wildlife, and people with the world — responsibly, luxuriously, and with heart.</p>
      <p class="text-muted">From mountain gorilla encounters in the Virungas to Big Five safaris in Akagera and serene escapes on Lake Kivu, every itinerary is designed by locals who know every trail, lodge, and hidden viewpoint.</p>
    </div>
    <div data-aos="fade-left" style="border-radius:var(--radius);overflow:hidden;aspect-ratio:4/3;">
      <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&q=80" alt="Safari experience" style="width:100%;height:100%;object-fit:cover;">
    </div>
  </div>
</section>

<section class="section" style="background:var(--white);">
  <div class="container">
    <div class="card-grid grid-3">
      <div class="tour-card" style="padding:2rem;" data-aos="fade-up">
        <h3 style="color:var(--gold-500);margin-bottom:0.75rem;">Mission</h3>
        <p class="text-muted">To deliver world-class, sustainable travel experiences that celebrate Rwanda's natural and cultural heritage.</p>
      </div>
      <div class="tour-card" style="padding:2rem;" data-aos="fade-up" data-aos-delay="100">
        <h3 style="color:var(--gold-500);margin-bottom:0.75rem;">Vision</h3>
        <p class="text-muted">To be Africa's most trusted premium tourism brand — where every journey transforms guests and communities alike.</p>
      </div>
      <div class="tour-card" style="padding:2rem;" data-aos="fade-up" data-aos-delay="200">
        <h3 style="color:var(--gold-500);margin-bottom:0.75rem;">Values</h3>
        <p class="text-muted">Integrity, excellence, conservation, community empowerment, and genuine hospitality in everything we do.</p>
      </div>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="container">
    <div class="stats-row">
      <?php foreach ($statistics as $stat): ?>
        <div class="stat-item"><h3><?= e($stat['value']) ?></h3><p><?= e($stat['label']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header" data-aos="fade-up">
      <span class="section-eyebrow">The People</span>
      <h2 class="section-title">Our Team</h2>
    </div>
    <div class="card-grid">
      <?php foreach ($team as $member): ?>
        <div class="tour-card" style="text-align:center;padding:2rem;" data-aos="fade-up">
          <div style="width:100px;height:100px;margin:0 auto 1rem;border-radius:50%;background:linear-gradient(135deg,var(--green-600),var(--gold-500));display:grid;place-items:center;color:#fff;font-size:2rem;font-family:var(--font-display);">
            <?= e(strtoupper(substr($member['name'], 0, 1))) ?>
          </div>
          <h3 style="font-size:1.3rem;"><?= e($member['name']) ?></h3>
          <p style="color:var(--gold-600);font-size:0.9rem;margin-bottom:0.75rem;"><?= e($member['position']) ?></p>
          <p class="text-muted" style="font-size:0.9rem;"><?= e($member['bio'] ?? '') ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--white);">
  <div class="container">
    <div class="section-header"><span class="section-eyebrow">Impact</span><h2 class="section-title">Corporate Social Responsibility</h2></div>
    <div class="card-grid grid-3">
      <div class="tour-card" style="padding:1.75rem;"><h3 style="font-size:1.2rem;margin-bottom:0.5rem;"><i class="fas fa-leaf" style="color:var(--green-600);"></i> Conservation</h3><p class="text-muted">We support park fees and conservation partners protecting gorillas, chimps, and savannah wildlife.</p></div>
      <div class="tour-card" style="padding:1.75rem;"><h3 style="font-size:1.2rem;margin-bottom:0.5rem;"><i class="fas fa-hands-holding-heart" style="color:var(--green-600);"></i> Communities</h3><p class="text-muted">Cultural visits and local employment ensure tourism benefits the people who call Rwanda home.</p></div>
      <div class="tour-card" style="padding:1.75rem;"><h3 style="font-size:1.2rem;margin-bottom:0.5rem;"><i class="fas fa-recycle" style="color:var(--green-600);"></i> Sustainability</h3><p class="text-muted">Eco-lodges, plastic reduction, and carbon-conscious itineraries guide how we operate.</p></div>
    </div>
  </div>
</section>
