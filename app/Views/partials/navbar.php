<div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>
<nav class="site-nav <?= !empty($solidNav) ? 'solid' : '' ?>" id="siteNav" role="navigation" aria-label="Main">
  <div class="nav-inner">
    <a href="<?= url('/') ?>" class="brand" aria-label="Graceland Tourism Home">
      <span class="brand-mark"><i class="fas fa-mountain"></i></span>
      Graceland
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="<?= url('/') ?>" class="<?= active_class('/') ?>">Home</a></li>
      <li><a href="<?= url('/destinations') ?>" class="<?= active_class('/destinations') ?>">Destinations</a></li>
      <li><a href="<?= url('/packages') ?>" class="<?= active_class('/packages') ?>">Packages</a></li>
      <li><a href="<?= url('/safaris') ?>" class="<?= active_class('/safaris') ?>">Safaris</a></li>
      <li><a href="<?= url('/experiences') ?>" class="<?= active_class('/experiences') ?>">Experiences</a></li>
      <li><a href="<?= url('/accommodation') ?>" class="<?= active_class('/accommodation') ?>">Stay</a></li>
      <li><a href="<?= url('/blog') ?>" class="<?= active_class('/blog') ?>">Blog</a></li>
      <li><a href="<?= url('/about') ?>" class="<?= active_class('/about') ?>">About</a></li>
      <li><a href="<?= url('/contact') ?>" class="<?= active_class('/contact') ?>">Contact</a></li>
      <li class="nav-mobile-actions">
        <?php if (is_auth()): ?>
          <a href="<?= is_admin() ? url('/admin') : url('/dashboard') ?>" class="btn btn-primary">
            <i class="fas fa-user"></i> My Account
          </a>
        <?php else: ?>
          <a href="<?= url('/login') ?>" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);">Login</a>
          <a href="<?= url('/packages') ?>" class="btn btn-gold">Book Now</a>
        <?php endif; ?>
      </li>
    </ul>

    <div class="nav-actions">
      <button type="button" class="icon-btn" id="themeToggle" aria-label="Toggle dark mode">
        <i class="fas fa-moon"></i>
      </button>
      <button type="button" class="icon-btn nav-desktop-only" id="searchToggle" aria-label="Search" onclick="document.getElementById('globalSearch')?.focus()">
        <i class="fas fa-search"></i>
      </button>
      <?php if (is_auth()): ?>
        <a href="<?= is_admin() ? url('/admin') : url('/dashboard') ?>" class="btn btn-primary nav-desktop-only" style="padding:0.55rem 1.1rem;font-size:0.85rem;">
          <i class="fas fa-user"></i> Account
        </a>
      <?php else: ?>
        <a href="<?= url('/login') ?>" class="btn btn-outline nav-desktop-only" style="padding:0.55rem 1.1rem;font-size:0.85rem;">Login</a>
        <a href="<?= url('/packages') ?>" class="btn btn-gold nav-desktop-only" style="padding:0.55rem 1.1rem;font-size:0.85rem;">Book Now</a>
      <?php endif; ?>
      <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </div>
</nav>
