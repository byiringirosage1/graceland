<div class="table-card">
  <table>
    <thead><tr><th>Name</th><th>Region</th><th>Country</th><th>Featured</th><th>Views</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($destinations['data'] as $d): ?>
        <tr>
          <td><a href="<?= url('/destinations/' . $d['slug']) ?>" target="_blank"><?= e($d['name']) ?></a></td>
          <td><?= e($d['region'] ?? '') ?></td>
          <td><?= e($d['country']) ?></td>
          <td><?= $d['is_featured'] ? 'Yes' : 'No' ?></td>
          <td><?= (int)$d['view_count'] ?></td>
          <td><span class="badge badge-<?= $d['is_active']?'success':'danger' ?>"><?= $d['is_active']?'Active':'Off' ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
