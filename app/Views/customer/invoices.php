<h1 style="margin-bottom:1.5rem;">Invoices</h1>
<div class="table-card">
  <table>
    <thead><tr><th>Invoice</th><th>Booking</th><th>Package</th><th>Amount</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td><?= e($inv['invoice_number']) ?></td>
          <td><?= e($inv['booking_number']) ?></td>
          <td><?= e($inv['package_title']) ?></td>
          <td><?= money($inv['total_amount'], $inv['currency']) ?></td>
          <td><span class="badge badge-<?= $inv['status']==='paid'?'success':'warning' ?>"><?= e($inv['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($invoices)): ?><tr><td colspan="5" class="text-muted">No invoices yet</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
