<div class="table-card">
  <table>
    <thead><tr><th>User</th><th>Package</th><th>Rating</th><th>Comment</th><th>Approved</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($reviews as $r): ?>
        <tr>
          <td><?= e(($r['first_name'] ?? 'Guest') . ' ' . ($r['last_name'] ?? '')) ?></td>
          <td><?= e($r['package_title'] ?? '—') ?></td>
          <td><?= stars((float)$r['rating']) ?></td>
          <td><?= e(str_limit($r['comment'], 80)) ?></td>
          <td><?= $r['is_approved'] ? 'Yes' : 'No' ?></td>
          <td>
            <?php if (!$r['is_approved']): ?>
              <form method="post" action="<?= url('/admin/reviews/' . $r['id'] . '/approve') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-primary" style="padding:0.3rem 0.7rem;font-size:0.8rem;">Approve</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
