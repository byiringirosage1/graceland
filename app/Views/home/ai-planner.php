<?php $solidNav = true; ?>
<section class="page-hero" style="height:280px;">
  <div class="hero-media"><img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&q=80" alt="AI Planner"></div>
  <div class="hero-overlay"></div>
  <div class="page-hero-content"><h1>AI Trip Planner</h1><p>Tell us your dream trip — we'll craft an itinerary.</p></div>
</section>
<section class="section">
  <div class="container split-layout">
    <form id="plannerForm" class="tour-card" style="padding:2rem;">
      <div class="form-group">
        <label>Number of days</label>
        <input type="number" name="days" class="form-control" value="5" min="1" max="21">
      </div>
      <div class="form-group">
        <label>Budget (USD)</label>
        <input type="number" name="budget" class="form-control" value="2000" min="100">
      </div>
      <div class="form-group">
        <label>Main interest</label>
        <select name="interests[]" class="form-control">
          <option value="gorillas">Gorilla Trekking</option>
          <option value="wildlife">Wildlife Safari</option>
          <option value="nature">Rainforest / Chimps</option>
          <option value="relax">Lake & Relaxation</option>
          <option value="culture">Culture</option>
          <option value="adventure">Adventure</option>
        </select>
      </div>
      <button type="submit" class="btn btn-gold" style="width:100%;"><i class="fas fa-magic"></i> Generate Plan</button>
    </form>
    <div id="plannerResult" class="tour-card" style="padding:2rem;min-height:300px;">
      <p class="text-muted">Your personalized itinerary will appear here.</p>
    </div>
  </div>
</section>
<script>
document.getElementById('plannerForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const body = Object.fromEntries(fd.entries());
  body.interests = [body['interests[]']];
  delete body['interests[]'];
  const res = await fetch(window.GRACELAND.url + '/ai/plan', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.GRACELAND.csrf, 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({ ...body, _csrf_token: window.GRACELAND.csrf }),
  });
  const data = await res.json();
  const d = data.data;
  let html = '<h2 style="margin-bottom:1rem;">Your Itinerary</h2>';
  (d.itinerary || []).forEach(day => {
    html += `<div style="padding:1rem 0;border-bottom:1px solid var(--gray-200);"><strong>Day ${day.day}: ${day.title}</strong><p class="text-muted">${day.desc}</p></div>`;
  });
  html += '<h3 class="mt-3 mb-2">Checklist</h3><ul>';
  (d.checklist || []).forEach(c => { html += `<li>${c}</li>`; });
  html += '</ul>';
  if (d.recommended_packages?.length) {
    html += '<h3 class="mt-3 mb-2">Recommended Packages</h3>';
    d.recommended_packages.forEach(p => {
      html += `<a href="${window.GRACELAND.url}/packages/${p.slug}" style="display:block;padding:0.5rem 0;">${p.title} — $${p.discount_price || p.price}</a>`;
    });
  }
  document.getElementById('plannerResult').innerHTML = html;
});
</script>