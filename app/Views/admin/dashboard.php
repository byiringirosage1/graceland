<div class="stat-cards">
  <div class="stat-card">
    <div class="icon"><i class="fas fa-dollar-sign"></i></div>
    <div class="label">Revenue</div>
    <div class="value"><?= money($stats['revenue'] ?? 0) ?></div>
  </div>
  <div class="stat-card">
    <div class="icon"><i class="fas fa-calendar-check"></i></div>
    <div class="label">Bookings</div>
    <div class="value"><?= (int)($stats['total'] ?? 0) ?></div>
  </div>
  <div class="stat-card">
    <div class="icon"><i class="fas fa-users"></i></div>
    <div class="label">Customers</div>
    <div class="value"><?= (int)$customerCount ?></div>
  </div>
  <div class="stat-card">
    <div class="icon"><i class="fas fa-chart-pie"></i></div>
    <div class="label">Conversion</div>
    <div class="value"><?= e((string)$conversion) ?>%</div>
  </div>
</div>

<div class="split-layout split-layout--wide" style="margin-bottom:1.5rem;">
  <div class="table-card" style="padding:1.5rem;">
    <h3 style="margin-bottom:1rem;">Revenue (12 months)</h3>
    <canvas id="revenueChart" height="120"></canvas>
  </div>
  <div class="table-card" style="padding:1.5rem;">
    <h3 style="margin-bottom:1rem;">Quick Stats</h3>
    <p class="mb-2">Packages: <strong><?= (int)$packageCount ?></strong></p>
    <p class="mb-2">Destinations: <strong><?= (int)$destinationCount ?></strong></p>
    <p class="mb-2">Pending: <strong><?= (int)($stats['pending'] ?? 0) ?></strong></p>
    <p class="mb-2">Today's bookings: <strong><?= (int)($stats['today'] ?? 0) ?></strong></p>
    <p>Visitors (30d): <strong><?= (int)$visitors ?></strong></p>
  </div>
</div>

<div class="grid-2" style="margin-bottom:1.5rem;">
  <div class="table-card">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--gray-200);"><strong>Top Packages</strong></div>
    <table>
      <thead><tr><th>Package</th><th>Bookings</th><th>Revenue</th></tr></thead>
      <tbody>
        <?php foreach ($topPackages as $tp): ?>
          <tr><td><?= e($tp['title']) ?></td><td><?= (int)$tp['bookings'] ?></td><td><?= money($tp['revenue'] ?? 0) ?></td></tr>
        <?php endforeach; ?>
        <?php if (empty($topPackages)): ?><tr><td colspan="3" class="text-muted">No data yet</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-card">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--gray-200);"><strong>Top Destinations</strong></div>
    <table>
      <thead><tr><th>Destination</th><th>Bookings</th></tr></thead>
      <tbody>
        <?php foreach ($topDestinations as $td): ?>
          <tr><td><?= e($td['name']) ?></td><td><?= (int)$td['bookings'] ?></td></tr>
        <?php endforeach; ?>
        <?php if (empty($topDestinations)): ?><tr><td colspan="2" class="text-muted">No data yet</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="table-card">
  <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--gray-200);display:flex;justify-content:space-between;">
    <strong>Recent Bookings</strong>
    <a href="<?= url('/admin/bookings') ?>">View all</a>
  </div>
  <table>
    <thead><tr><th>#</th><th>Guest</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($recentBookings as $b): ?>
        <tr>
          <td><?= e($b['booking_number']) ?></td>
          <td><?= e(($b['first_name'] ?? $b['guest_first_name'] ?? '') . ' ' . ($b['last_name'] ?? $b['guest_last_name'] ?? '')) ?></td>
          <td><?= e($b['package_title'] ?? '') ?></td>
          <td><?= money($b['total_amount'], $b['currency']) ?></td>
          <td><span class="badge badge-<?= in_array($b['status'], ['paid','confirmed','completed']) ? 'success' : ($b['status']==='pending'?'warning':'danger') ?>"><?= e($b['status']) ?></span></td>
          <td><?= date('M j', strtotime($b['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script>
const months = <?= json_encode(array_column($monthlyRevenue, 'month')) ?>;
const revenues = <?= json_encode(array_map('floatval', array_column($monthlyRevenue, 'revenue'))) ?>;
if (document.getElementById('revenueChart') && typeof Chart !== 'undefined') {
  new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
      labels: months.length ? months : ['No data'],
      datasets: [{
        label: 'Revenue',
        data: revenues.length ? revenues : [0],
        borderColor: '#1a5c3a',
        backgroundColor: 'rgba(26,92,58,0.1)',
        fill: true,
        tension: 0.4,
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
}
</script>