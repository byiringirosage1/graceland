<div class="table-card">
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Country</th><th>Points</th><th>Status</th><th>Joined</th></tr></thead>
    <tbody>
      <?php foreach ($customers['data'] as $c): ?>
        <tr>
          <td><?= e($c['first_name'] . ' ' . $c['last_name']) ?></td>
          <td><?= e($c['email']) ?></td>
          <td><?= e($c['phone'] ?? '—') ?></td>
          <td><?= e($c['country'] ?? '—') ?></td>
          <td><?= (int)$c['loyalty_points'] ?></td>
          <td><span class="badge badge-<?= $c['status']==='active'?'success':'warning' ?>"><?= e($c['status']) ?></span></td>
          <td><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
