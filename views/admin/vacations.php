<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Add Scheduled Holiday / Break' : 'নতুন ছুটি যুক্ত করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/vacations/create')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Holiday Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">Holiday Title (English)</label><input class="form-control" type="text" name="title_en"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Start Date *</label><input class="form-control" type="date" name="start_date" required></div>
      <div class="form-group"><label class="form-label">End Date *</label><input class="form-control" type="date" name="end_date" required></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Description (Bangla)</label><textarea class="form-control" name="description_bn" rows="2"></textarea></div>
      <div class="form-group"><label class="form-label">Description (English)</label><textarea class="form-control" name="description_en" rows="2"></textarea></div>
    </div>
    <button type="submit" class="btn btn-gold">+ Save Holiday</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Scheduled Holidays</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Holiday</th><th>Dates</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($vacations as $v): ?>
          <tr>
            <td><strong><?= e(Language::field($v, 'title')) ?></strong></td>
            <td class="font-en"><?= e($v['start_date']) ?> → <?= e($v['end_date']) ?></td>
            <td><a href="<?= e(base_url('admin/vacations/delete/' . $v['id'])) ?>" class="btn btn-danger" style="padding:4px 10px; font-size:12px;">Delete</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
