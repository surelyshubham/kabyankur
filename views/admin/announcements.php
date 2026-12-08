<div class="p-card">
  <h3 style="margin-bottom:14px;">Publish Announcement & Google Meet URL</h3>
  <form method="POST" action="<?= e(base_url('admin/announcements')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label">Target Audience</label>
        <select class="form-control" name="target_type">
          <option value="all">All Students</option>
          <option value="batch">Specific Batch</option>
          <option value="course">Specific Course</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Target Batch / Course (if specific)</label>
        <select class="form-control" name="target_id">
          <option value="">— None —</option>
          <?php foreach ($batches as $b): ?><option value="<?= (int)$b['id'] ?>">Batch: <?= e($b['name_bn']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Content (Bangla) *</label><textarea class="form-control" name="content_bn" rows="3" required></textarea></div>
      <div class="form-group"><label class="form-label">Content (English)</label><textarea class="form-control" name="content_en" rows="3"></textarea></div>
    </div>
    <div class="form-group"><label class="form-label">Google Meet URL (automatically gated after 15th if unpaid)</label><input class="form-control" type="url" name="meet_link" placeholder="https://meet.google.com/..."></div>
    <div class="form-group"><label><input type="checkbox" name="is_highlighted"> Highlight banner</label></div>
    <button type="submit" class="btn btn-gold">Publish Announcement</button>
  </form>
</div>
