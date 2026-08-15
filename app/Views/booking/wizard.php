<?php $solidNav = true; ?>
<section class="section" style="padding-top:calc(var(--nav-h) + 2rem);">
  <div class="container" style="max-width:900px;">
    <h1 style="margin-bottom:0.5rem;">Book: <?= e($package['title']) ?></h1>
    <p class="text-muted mb-3"><?= money($displayPrice) ?> / person · <?= (int)$package['duration_days'] ?> days</p>

    <div class="wizard-steps">
      <?php foreach (['Date', 'Guests', 'Extras', 'Review', 'Payment'] as $i => $label): ?>
        <div class="wizard-step <?= $i === 0 ? 'active' : '' ?>" data-step="<?= $i + 1 ?>">
          <span class="num"><?= $i + 1 ?></span> <?= $label ?>
        </div>
      <?php endforeach; ?>
    </div>

    <form id="bookingForm" method="post" action="<?= url('/booking') ?>" class="tour-card" style="padding:2rem;">
      <?= csrf_field() ?>
      <input type="hidden" name="package_id" value="<?= (int)$package['id'] ?>">

      <!-- Step 1: Date -->
      <div class="wizard-panel" id="wizardStep1">
        <h2 style="margin-bottom:1.25rem;">Choose Your Date</h2>
        <?php if (!empty($availability)): ?>
          <div class="form-group">
            <label>Available departures</label>
            <select name="availability_id" class="form-control" onchange="const o=this.options[this.selectedIndex];document.getElementById('travel_date').value=o.dataset.date;">
              <?php foreach ($availability as $a): ?>
                <option value="<?= (int)$a['id'] ?>" data-date="<?= e($a['start_date']) ?>">
                  <?= date('F j, Y', strtotime($a['start_date'])) ?> — <?= (int)$a['available_slots'] ?> spots left
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div class="form-group">
          <label for="travel_date">Travel date</label>
          <input type="date" id="travel_date" name="travel_date" class="form-control" required
            value="<?= e($availability[0]['start_date'] ?? date('Y-m-d', strtotime('+14 days'))) ?>"
            min="<?= date('Y-m-d', strtotime('+3 days')) ?>">
        </div>
        <button type="button" class="btn btn-primary" onclick="wizardGo(2)">Continue</button>
      </div>

      <!-- Step 2: Guests -->
      <div class="wizard-panel" id="wizardStep2" style="display:none;">
        <h2 style="margin-bottom:1.25rem;">Guest Details</h2>
        <div class="form-row">
          <div class="form-group">
            <label>First name</label>
            <input type="text" name="guest_first_name" class="form-control" required value="<?= e(auth_user()['first_name'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Last name</label>
            <input type="text" name="guest_last_name" class="form-control" required value="<?= e(auth_user()['last_name'] ?? '') ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="guest_email" class="form-control" required value="<?= e(auth_user()['email'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="guest_phone" class="form-control" value="<?= e(auth_user()['phone'] ?? '') ?>">
          </div>
        </div>
        <div class="form-row-3">
          <div class="form-group">
            <label>Adults</label>
            <input type="number" name="adults" class="form-control" value="2" min="1" max="<?= (int)$package['max_guests'] ?>" onchange="recalcBooking()">
          </div>
          <div class="form-group">
            <label>Children</label>
            <input type="number" name="children" class="form-control" value="0" min="0" onchange="recalcBooking()">
          </div>
          <div class="form-group">
            <label>Infants</label>
            <input type="number" name="infants" class="form-control" value="0" min="0">
          </div>
        </div>
        <div class="form-group">
          <label>Special requests</label>
          <textarea name="special_requests" class="form-control" rows="3"></textarea>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);" onclick="wizardGo(1)">Back</button>
          <button type="button" class="btn btn-primary" onclick="wizardGo(3)">Continue</button>
        </div>
      </div>

      <!-- Step 3: Extras -->
      <div class="wizard-panel" id="wizardStep3" style="display:none;">
        <h2 style="margin-bottom:1.25rem;">Add Extras</h2>
        <?php if (empty($extras)): ?>
          <p class="text-muted">No extras available for this package.</p>
        <?php else: ?>
          <?php foreach ($extras as $ex): ?>
            <label style="display:flex;align-items:center;gap:1rem;padding:1rem;border:1px solid var(--gray-200);border-radius:var(--radius-sm);margin-bottom:0.75rem;cursor:pointer;">
              <input type="checkbox" name="extras[<?= (int)$ex['id'] ?>]" value="1" onchange="recalcBooking()">
              <div style="flex:1;">
                <strong><?= e($ex['name']) ?></strong>
                <div class="text-muted" style="font-size:0.85rem;"><?= e($ex['description'] ?? '') ?></div>
              </div>
              <span class="price" style="font-size:1.1rem;"><?= money($ex['price']) ?></span>
            </label>
          <?php endforeach; ?>
        <?php endif; ?>
        <div class="form-group mt-2">
          <label>Coupon code</label>
          <input type="text" name="coupon_code" class="form-control" placeholder="Optional" onchange="recalcBooking()">
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);" onclick="wizardGo(2)">Back</button>
          <button type="button" class="btn btn-primary" onclick="wizardGo(4);recalcBooking();">Continue</button>
        </div>
      </div>

      <!-- Step 4: Review -->
      <div class="wizard-panel" id="wizardStep4" style="display:none;">
        <h2 style="margin-bottom:1.25rem;">Review Your Booking</h2>
        <div style="background:var(--gray-100);border-radius:var(--radius-sm);padding:1.5rem;">
          <div class="d-flex justify-between mb-2"><span>Subtotal</span><strong id="sumSubtotal">—</strong></div>
          <div class="d-flex justify-between mb-2"><span>Extras</span><strong id="sumExtras">—</strong></div>
          <div class="d-flex justify-between mb-2"><span>Discount</span><strong id="sumDiscount">—</strong></div>
          <div class="d-flex justify-between mb-2"><span>Tax (18% VAT)</span><strong id="sumTax">—</strong></div>
          <hr style="margin:1rem 0;border:none;border-top:1px solid var(--gray-200);">
          <div class="d-flex justify-between"><span style="font-size:1.1rem;">Total</span><strong class="price" id="sumTotal" style="font-size:1.75rem;">—</strong></div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button type="button" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);" onclick="wizardGo(3)">Back</button>
          <button type="button" class="btn btn-primary" onclick="wizardGo(5)">Proceed to Payment</button>
        </div>
      </div>

      <!-- Step 5: Payment -->
      <div class="wizard-panel" id="wizardStep5" style="display:none;">
        <h2 style="margin-bottom:1.25rem;">Payment Method</h2>
        <div class="payment-grid">
          <?php
          $methods = [
            'stripe' => 'Stripe / Card',
            'paypal' => 'PayPal',
            'mtn_momo' => 'MTN Mobile Money',
            'airtel_money' => 'Airtel Money',
            'bank_transfer' => 'Bank Transfer',
            'cash' => 'Pay on Arrival',
          ];
          foreach ($methods as $val => $label): ?>
            <label style="display:flex;align-items:center;gap:0.75rem;padding:1rem;border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);cursor:pointer;">
              <input type="radio" name="payment_method" value="<?= $val ?>" <?= $val === 'stripe' ? 'checked' : '' ?> required>
              <?= e($label) ?>
            </label>
          <?php endforeach; ?>
        </div>
        <p class="text-muted mt-2" style="font-size:0.85rem;">Demo mode: payments are simulated and bookings confirmed instantly. Connect live Stripe/PayPal/MoMo keys in .env for production.</p>
        <div class="d-flex gap-2 mt-3">
          <button type="button" class="btn btn-outline" style="color:var(--green-700);border-color:var(--green-700);" onclick="wizardGo(4)">Back</button>
          <button type="submit" class="btn btn-gold"><i class="fas fa-lock"></i> Confirm & Pay</button>
        </div>
      </div>
    </form>
  </div>
</section>