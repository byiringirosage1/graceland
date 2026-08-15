<h1 style="margin-bottom:1rem;">Booking <?= e($booking['booking_number']) ?></h1>
<div class="tour-card" style="padding:2rem;max-width:640px;">
  <p><strong>Package:</strong> <?= e($booking['package_title']) ?></p>
  <p><strong>Destination:</strong> <?= e($booking['destination_name'] ?? '') ?></p>
  <p><strong>Travel:</strong> <?= date('F j, Y', strtotime($booking['travel_date'])) ?><?= $booking['end_date'] ? ' – ' . date('F j, Y', strtotime($booking['end_date'])) : '' ?></p>
  <p><strong>Guests:</strong> <?= (int)$booking['adults'] ?> adults<?= $booking['children'] ? ', '.(int)$booking['children'].' children' : '' ?></p>
  <p><strong>Total:</strong> <?= money($booking['total_amount'], $booking['currency']) ?></p>
  <p><strong>Payment:</strong> <?= e($booking['payment_status']) ?></p>
  <p><strong>Status:</strong> <span class="badge badge-success"><?= e($booking['status']) ?></span></p>
  <?php if ($booking['special_requests']): ?><p><strong>Requests:</strong> <?= e($booking['special_requests']) ?></p><?php endif; ?>
</div>
<a href="<?= url('/dashboard/bookings') ?>" class="btn btn-outline mt-3" style="color:var(--green-700);border-color:var(--green-700);">Back</a>
