<div class="table-card">
  <table>
    <thead><tr><th>Title</th><th>Type</th><th>Price</th><th>Duration</th><th>Rating</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($packages['data'] as $p): ?>
        <tr>
          <td><a href="<?= url('/packages/' . $p['slug']) ?>" target="_blank"><?= e($p['title']) ?></a></td>
          <td><?= e($p['package_type']) ?></td>
          <td><?= money($p['discount_price'] ?? $p['price']) ?></td>
          <td><?= (int)$p['duration_days'] ?>d</td>
          <td><?= number_format((float)$p['average_rating'], 1) ?></td>
          <td><span class="badge badge-<?= $p['is_active']?'success':'danger' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
