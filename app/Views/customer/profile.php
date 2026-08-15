<h1 style="margin-bottom:1.5rem;">My Profile</h1>
<form method="post" action="<?= url('/dashboard/profile') ?>" class="tour-card" style="padding:2rem;max-width:560px;">
  <?= csrf_field() ?>
  <div class="form-row">
    <div class="form-group"><label>First name</label><input name="first_name" class="form-control" value="<?= e($profile['first_name']) ?>" required></div>
    <div class="form-group"><label>Last name</label><input name="last_name" class="form-control" value="<?= e($profile['last_name']) ?>" required></div>
  </div>
  <div class="form-group"><label>Email</label><input class="form-control" value="<?= e($profile['email']) ?>" disabled></div>
  <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?= e($profile['phone'] ?? '') ?>"></div>
  <div class="form-group"><label>Country</label><input name="country" class="form-control" value="<?= e($profile['country'] ?? '') ?>"></div>
  <div class="form-group"><label>City</label><input name="city" class="form-control" value="<?= e($profile['city'] ?? '') ?>"></div>
  <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"><?= e($profile['address'] ?? '') ?></textarea></div>
  <button type="submit" class="btn btn-primary">Save Profile</button>
</form>
