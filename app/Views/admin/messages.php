<div class="table-card">
  <table>
    <thead><tr><th>From</th><th>Subject</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($messages as $m): ?>
        <tr>
          <td><?= e($m['name'] ?? $m['email']) ?><br><small class="text-muted"><?= e($m['email']) ?></small></td>
          <td><?= e($m['subject']) ?><br><small class="text-muted"><?= e(str_limit($m['body'], 80)) ?></small></td>
          <td><?= e($m['type']) ?></td>
          <td><span class="badge badge-<?= $m['status']==='new'?'warning':'info' ?>"><?= e($m['status']) ?></span></td>
          <td><?= date('M j, H:i', strtotime($m['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
