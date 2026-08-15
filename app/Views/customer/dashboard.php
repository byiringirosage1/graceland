<h1 style="margin-bottom:0.35rem;">Welcome, <?= e($user['first_name']) ?></h1>
<p class="text-muted mb-3">Loyalty points: <strong><?= (int)($fullUser['loyalty_points'] ?? 0) ?></strong></p>

<div class="stat-cards stat-cards--3">
  <div class="stat-card"><div class="label">Total Bookings</div><div class="value"><?= (int)($stats['total_bookings'] ?? 0) ?></div></div>
  <div class="stat-card"><div class="label">Active / Upcoming</div><div class="value"><?= (int)($stats['upcoming'] ?? 0) ?></div></div>
  <div class="stat-card"><div class="label">Total Spent</div><div class="value" style="font-size:1.5rem;"><?= money($stats['spent'] ?? 0) ?></div></div>
</div>

<h2 style="margin:1.5rem 0 1rem;font-size:1.4rem;">Recent Bookings</h2>
<div class="table-card">
  <table>
    <thead><tr><th>Booking</th><th>Package</th><th>Date</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($recentBookings as $b): ?>
        <tr>
          <td><?= e($b['booking_number']) ?></td>
          <td><?= e($b['package_title']) ?></td>
          <td><?= date('M j, Y', strtotime($b['travel_date'])) ?></td>
          <td><span class="badge badge-success"><?= e($b['status']) ?></span></td>
          <td><a href="<?= url('/dashboard/bookings/' . $b['booking_number']) ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentBookings)): ?>
        <tr><td colspan="5" class="text-muted">No bookings yet. <a href="<?= url('/packages') ?>">Browse packages</a></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<style>@media(max-width:768px){.stat-cards{grid-template-columns:1fr!important;}}</style>
