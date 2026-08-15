<?php $solidNav = true; ?>
<section class="section" style="padding-top:calc(var(--nav-h) + 3rem);">
  <div class="container" style="max-width:640px;text-align:center;">
    <div style="width:80px;height:80px;margin:0 auto 1.5rem;border-radius:50%;background:var(--green-100);display:grid;place-items:center;font-size:2rem;color:var(--green-700);">
      <i class="fas fa-check"></i>
    </div>
    <h1 style="margin-bottom:0.5rem;">Booking Confirmed!</h1>
    <p class="text-muted mb-3">Thank you, <?= e($booking['guest_first_name']) ?>. A confirmation email has been sent to <?= e($booking['guest_email']) ?>.</p>
    <div class="tour-card" style="padding:2rem;text-align:left;">
      <p><strong>Booking #:</strong> <?= e($booking['booking_number']) ?></p>
      <p><strong>Package:</strong> <?= e($booking['package_title']) ?></p>
      <p><strong>Travel date:</strong> <?= date('F j, Y', strtotime($booking['travel_date'])) ?></p>
      <p><strong>Guests:</strong> <?= (int)$booking['adults'] ?> adult(s)<?= $booking['children'] ? ', ' . (int)$booking['children'] . ' child(ren)' : '' ?></p>
      <p><strong>Total:</strong> <span class="price"><?= money($booking['total_amount'], $booking['currency']) ?></span></p>
      <p><strong>Status:</strong> <span class="badge badge-success"><?= e(ucfirst($booking['status'])) ?></span></p>
    </div>
    <div class="d-flex gap-2 justify-between mt-3" style="justify-content:center;">
      <a href="<?= url('/') ?>" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);">Back Home</a>
      <?php if (is_auth()): ?>
        <a href="<?= url('/dashboard/bookings/' . $booking['booking_number']) ?>" class="btn btn-primary">View in Dashboard</a>
      <?php endif; ?>
    </div>
  </div>
</section>
