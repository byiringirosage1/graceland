<?php $solidNav = true; ?>
<section class="page-hero">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=1600&q=80" alt="Contact"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content">
    <h1>Contact Us</h1>
    <p>We're here to craft your perfect Rwanda journey.</p>
  </div>
</section>
<section class="section">
  <div class="container split-layout">
    <div>
      <h2 style="margin-bottom:1.5rem;">Send a Message</h2>
      <?php if (!empty($flashErrors)): ?>
        <div class="alert alert-error">Please fix the errors below.</div>
      <?php endif; ?>
      <form method="post" action="<?= url('/contact') ?>" class="tour-card" style="padding:2rem;">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" class="form-control" required value="<?= e(old('name')) ?>">
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" required value="<?= e(old('email')) ?>">
        </div>
        <div class="form-group">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone" class="form-control" value="<?= e(old('phone')) ?>">
        </div>
        <div class="form-group">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" class="form-control" required value="<?= e(old('subject')) ?>">
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" class="form-control" rows="5" required><?= e(old('message')) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
      </form>
    </div>
    <div>
      <h2 style="margin-bottom:1.5rem;">Get in Touch</h2>
      <div class="tour-card" style="padding:1.75rem;margin-bottom:1.5rem;">
        <p class="mb-2"><i class="fas fa-map-marker-alt" style="color:var(--gold-500);width:24px;"></i> <?= e($address) ?></p>
        <p class="mb-2"><i class="fas fa-phone" style="color:var(--gold-500);width:24px;"></i> <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></p>
        <p class="mb-2"><i class="fas fa-envelope" style="color:var(--gold-500);width:24px;"></i> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
        <p class="mb-2"><i class="fab fa-whatsapp" style="color:var(--gold-500);width:24px;"></i> <a href="https://wa.me/<?= e(ltrim($whatsapp, '+')) ?>" target="_blank" rel="noopener">WhatsApp us</a></p>
        <p><i class="fas fa-clock" style="color:var(--gold-500);width:24px;"></i> <?= e($hours) ?></p>
      </div>
      <div id="contactMap" class="map-box"></div>
      <script>
      document.addEventListener('DOMContentLoaded',()=>{
        const map=L.map('contactMap').setView([-1.9441,30.0619],14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([-1.9441,30.0619]).addTo(map).bindPopup('Graceland Tourism<br>Kigali, Rwanda');
      });
      </script>
    </div>
  </div>
</section>