<h1 style="margin-bottom:1.5rem;">Notifications</h1>
<?php foreach ($notifications as $n): ?>
  <div class="tour-card" style="padding:1.25rem;margin-bottom:0.75rem;">
    <strong><?= e($n['title']) ?></strong>
    <p class="text-muted mt-1"><?= e($n['message']) ?></p>
    <small class="text-muted"><?= date('M j, Y H:i', strtotime($n['created_at'])) ?></small>
  </div>
<?php endforeach; ?>
<?php if (empty($notifications)): ?><p class="text-muted">No notifications</p><?php endif; ?>
