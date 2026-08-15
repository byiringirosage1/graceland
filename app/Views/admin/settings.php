<form method="post" action="<?= url('/admin/settings') ?>" class="card-grid split-layout">
  <?= csrf_field() ?>
  <div class="tour-card" style="padding:1.75rem;">
    <h3 style="margin-bottom:1rem;">General</h3>
    <?php foreach (['site_name'=>'Site Name','site_tagline'=>'Tagline','site_email'=>'Email','site_phone'=>'Phone','site_whatsapp'=>'WhatsApp','site_address'=>'Address','working_hours'=>'Hours'] as $key => $label): ?>
      <div class="form-group">
        <label><?= $label ?></label>
        <input type="text" name="<?= $key ?>" class="form-control" value="<?= e($general[$key] ?? '') ?>">
      </div>
    <?php endforeach; ?>
  </div>
  <div>
    <div class="tour-card" style="padding:1.75rem;margin-bottom:1.25rem;">
      <h3 style="margin-bottom:1rem;">SEO</h3>
      <div class="form-group"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="<?= e($seo['meta_title'] ?? '') ?>"></div>
      <div class="form-group"><label>Meta Description</label><textarea name="meta_description" class="form-control" rows="3"><?= e($seo['meta_description'] ?? '') ?></textarea></div>
    </div>
    <div class="tour-card" style="padding:1.75rem;">
      <h3 style="margin-bottom:1rem;">Social</h3>
      <?php foreach (['facebook','instagram','twitter','youtube'] as $s): ?>
        <div class="form-group"><label><?= ucfirst($s) ?></label><input type="url" name="<?= $s ?>" class="form-control" value="<?= e($social[$s] ?? '') ?>"></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div style="grid-column:1/-1;"><button type="submit" class="btn btn-primary">Save Settings</button></div>
</form>
