<div class="d-flex justify-between align-center mb-3">
  <div style="display:flex;gap:0.5rem;">
    <a href="<?= url('/admin/bookings') ?>" class="badge badge-info" style="padding:0.4rem 0.9rem;">All</a>
    <?php foreach (['pending','confirmed','paid','cancelled','completed'] as $s): ?>
      <a href="<?= url('/admin/bookings?status=' . $s) ?>" class="badge <?= ($status ?? '') === $s ? 'badge-success' : 'badge-info' ?>" style="padding:0.4rem 0.9rem;"><?= ucfirst($s) ?></a>
    <?php endforeach; ?>
  </div>
</div>
<div class="table-card">
  <table>
    <thead><tr><th>Number</th><th>Guest</th><th>Package</th><th>Travel</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($bookings['data'] as $b): ?>
        <tr>
          <td><?= e($b['booking_number']) ?></td>
          <td><?= e($b['guest_first_name'] . ' ' . $b['guest_last_name']) ?></td>
          <td><?= e($b['package_title'] ?? '—') ?></td>
          <td><?= date('M j, Y', strtotime($b['travel_date'])) ?></td>
          <td><?= money($b['total_amount'], $b['currency']) ?></td>
          <td><span class="badge badge-<?= $b['status']==='paid'||$b['status']==='confirmed'?'success':($b['status']==='pending'?'warning':'danger') ?>"><?= e($b['status']) ?></span></td>
          <td>
            <form method="post" action="<?= url('/admin/bookings/' . $b['id'] . '/status') ?>" style="display:flex;gap:0.35rem;">
              <?= csrf_field() ?>
              <select name="status" class="form-control" style="padding:0.3rem;font-size:0.8rem;">
                <?php foreach (['pending','confirmed','paid','cancelled','completed','refunded'] as $s): ?>
                  <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary" style="padding:0.3rem 0.6rem;font-size:0.8rem;">Save</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
