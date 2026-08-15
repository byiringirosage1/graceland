<h1 style="margin-bottom:1.5rem;">My Bookings</h1>
<div class="table-card">
  <table>
    <thead><tr><th>Number</th><th>Package</th><th>Travel Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($bookings['data'] as $b): ?>
        <tr>
          <td><?= e($b['booking_number']) ?></td>
          <td><?= e($b['package_title'] ?? '') ?></td>
          <td><?= date('M j, Y', strtotime($b['travel_date'])) ?></td>
          <td><?= money($b['total_amount'], $b['currency']) ?></td>
          <td><span class="badge badge-<?= in_array($b['status'],['paid','confirmed','completed'])?'success':'warning' ?>"><?= e($b['status']) ?></span></td>
          <td><a href="<?= url('/dashboard/bookings/' . $b['booking_number']) ?>">Details</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
