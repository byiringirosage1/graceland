/**
 * Graceland Tourism - Frontend JS
 */
(function () {
  'use strict';

  const nav = document.getElementById('siteNav');
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  const navBackdrop = document.getElementById('navBackdrop');

  function closeMobileNav() {
    navLinks?.classList.remove('open');
    navBackdrop?.classList.remove('show');
    document.body.classList.remove('nav-open');
    if (navToggle) {
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Open menu');
      navToggle.innerHTML = '<i class="fas fa-bars"></i>';
    }
  }

  function openMobileNav() {
    navLinks?.classList.add('open');
    navBackdrop?.classList.add('show');
    document.body.classList.add('nav-open');
    if (navToggle) {
      navToggle.setAttribute('aria-expanded', 'true');
      navToggle.setAttribute('aria-label', 'Close menu');
      navToggle.innerHTML = '<i class="fas fa-times"></i>';
    }
  }

  navToggle?.addEventListener('click', () => {
    if (navLinks?.classList.contains('open')) closeMobileNav();
    else openMobileNav();
  });

  navBackdrop?.addEventListener('click', closeMobileNav);

  navLinks?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 992) closeMobileNav();
    });
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 992) closeMobileNav();
  });

  // Sticky nav
  function onScroll() {
    if (!nav) return;
    if (window.scrollY > 60) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Theme toggle
  const themeToggle = document.getElementById('themeToggle');
  themeToggle?.addEventListener('click', async () => {
    const html = document.documentElement;
    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    themeToggle.innerHTML = next === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
    try {
      await fetch((window.GRACELAND?.url || '') + '/theme', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-CSRF-TOKEN': window.GRACELAND?.csrf || '',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: 'theme=' + next + '&_csrf_token=' + encodeURIComponent(window.GRACELAND?.csrf || ''),
      });
    } catch (e) {}
  });

  // AOS
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 800, once: true, offset: 60 });
  }

  // GSAP hero
  if (typeof gsap !== 'undefined' && document.querySelector('.hero-brand')) {
    gsap.from('.hero-brand', { y: 60, opacity: 0, duration: 1.2, ease: 'power3.out', delay: 0.2 });
    gsap.from('.hero-tagline', { y: 40, opacity: 0, duration: 1, ease: 'power3.out', delay: 0.5 });
    gsap.from('.hero-cta', { y: 30, opacity: 0, duration: 0.9, ease: 'power3.out', delay: 0.75 });
  }

  // Swiper testimonials
  if (typeof Swiper !== 'undefined' && document.querySelector('.testimonial-swiper')) {
    new Swiper('.testimonial-swiper', {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: { delay: 5000 },
      pagination: { el: '.swiper-pagination', clickable: true },
      breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });
  }

  // FAQ accordion
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      document.querySelectorAll('.faq-item.open').forEach((el) => {
        if (el !== item) el.classList.remove('open');
      });
      item?.classList.toggle('open');
    });
  });

  // Newsletter
  const newsForm = document.getElementById('newsletterForm');
  newsForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(newsForm);
    fd.append('_csrf_token', window.GRACELAND?.csrf || '');
    const res = await fetch((window.GRACELAND?.url || '') + '/newsletter', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': window.GRACELAND?.csrf || '' },
      body: fd,
    });
    const data = await res.json();
    const msg = document.getElementById('newsletterMsg');
    if (msg) {
      msg.textContent = data.message || (data.success ? 'Subscribed!' : 'Something went wrong');
      msg.style.color = data.success ? '#8f8' : '#f88';
    }
    if (data.success) newsForm.reset();
  });

  // AI Chat
  const chatToggle = document.getElementById('aiChatToggle');
  const chatPanel = document.getElementById('aiChatPanel');
  const chatForm = document.getElementById('aiChatForm');
  const chatMessages = document.getElementById('aiChatMessages');
  const chatInput = document.getElementById('aiChatInput');

  chatToggle?.addEventListener('click', () => chatPanel?.classList.toggle('open'));

  chatForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = chatInput.value.trim();
    if (!message) return;

    const userMsg = document.createElement('div');
    userMsg.className = 'ai-msg user';
    userMsg.textContent = message;
    chatMessages.appendChild(userMsg);
    chatInput.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;

    const typing = document.createElement('div');
    typing.className = 'ai-msg bot';
    typing.textContent = 'Thinking...';
    chatMessages.appendChild(typing);

    try {
      const res = await fetch((window.GRACELAND?.url || '') + '/ai/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': window.GRACELAND?.csrf || '',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ message, _csrf_token: window.GRACELAND?.csrf }),
      });
      const data = await res.json();
      typing.textContent = data.reply || 'Sorry, I could not respond right now.';
    } catch (err) {
      typing.textContent = 'Connection error. Please try again.';
    }
    chatMessages.scrollTop = chatMessages.scrollHeight;
  });

  // Live search
  const searchInput = document.getElementById('globalSearch');
  const searchResults = document.getElementById('searchResults');
  let searchTimer;
  searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    const q = searchInput.value.trim();
    if (q.length < 2) {
      if (searchResults) searchResults.innerHTML = '';
      return;
    }
    searchTimer = setTimeout(async () => {
      const res = await fetch((window.GRACELAND?.url || '') + '/search?q=' + encodeURIComponent(q), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const data = await res.json();
      if (!searchResults) return;
      let html = '';
      (data.packages || []).forEach((p) => {
        html += `<a href="${window.GRACELAND.url}/packages/${p.slug}" style="display:block;padding:0.5rem 0;border-bottom:1px solid #eee;">${p.title}</a>`;
      });
      (data.destinations || []).forEach((d) => {
        html += `<a href="${window.GRACELAND.url}/destinations/${d.slug}" style="display:block;padding:0.5rem 0;border-bottom:1px solid #eee;"><i class="fas fa-map-marker-alt"></i> ${d.name}</a>`;
      });
      searchResults.innerHTML = html || '<p class="text-muted">No results</p>';
    }, 300);
  });

  // Booking calculate
  window.recalcBooking = async function () {
    const form = document.getElementById('bookingForm');
    if (!form) return;
    const fd = new FormData(form);
    const res = await fetch((window.GRACELAND?.url || '') + '/booking/calculate', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': window.GRACELAND?.csrf || '' },
      body: fd,
    });
    const data = await res.json();
    if (data.success && data.calculation) {
      const c = data.calculation;
      const el = (id) => document.getElementById(id);
      if (el('sumSubtotal')) el('sumSubtotal').textContent = '$' + c.subtotal.toFixed(2);
      if (el('sumExtras')) el('sumExtras').textContent = '$' + c.extras_amount.toFixed(2);
      if (el('sumDiscount')) el('sumDiscount').textContent = '-$' + c.discount_amount.toFixed(2);
      if (el('sumTax')) el('sumTax').textContent = '$' + c.tax_amount.toFixed(2);
      if (el('sumTotal')) el('sumTotal').textContent = '$' + c.total_amount.toFixed(2);
    }
  };

  // Wizard steps
  window.wizardGo = function (step) {
    document.querySelectorAll('.wizard-panel').forEach((p) => p.style.display = 'none');
    const panel = document.getElementById('wizardStep' + step);
    if (panel) panel.style.display = 'block';
    document.querySelectorAll('.wizard-step').forEach((s, i) => {
      s.classList.remove('active', 'done');
      if (i + 1 < step) s.classList.add('done');
      if (i + 1 === step) s.classList.add('active');
    });
    if (step >= 4) window.recalcBooking?.();
    window.scrollTo({ top: 200, behavior: 'smooth' });
  };
})();
