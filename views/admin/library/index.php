<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Add Learning Material (YouTube / Google Drive / Lyrics)' : 'নতুন পাঠ্য উপকরণ যুক্ত করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/library/create')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en"></div>
    </div>
    <div class="p-grid-3">
      <div class="form-group">
        <label class="form-label">Media Type *</label>
        <select class="form-control" name="media_type">
          <option value="youtube">YouTube Video</option>
          <option value="drive_audio">Google Drive Audio</option>
          <option value="lyrics_text">Poem Lyrics Text</option>
          <option value="drive_pdf">Google Drive PDF</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Course Scope</label>
        <select class="form-control" name="course_id">
          <option value="">All Courses</option>
          <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e(Language::field($c, 'title')) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Batch Scope</label>
        <select class="form-control" name="batch_id">
          <option value="">All Batches</option>
          <?php foreach ($batches as $b): ?><option value="<?= (int)$b['id'] ?>"><?= e(Language::field($b, 'name')) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group"><label class="form-label">YouTube / Google Drive URL</label><input class="form-control" type="url" name="media_url" placeholder="https://youtu.be/... or https://drive.google.com/file/d/..."></div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Poem Lyrics (Bangla)</label><textarea class="form-control" name="lyrics_bn" rows="4"></textarea></div>
      <div class="form-group"><label class="form-label">Poem Lyrics / Notes (English)</label><textarea class="form-control" name="lyrics_en" rows="4"></textarea></div>
    </div>
    <div class="form-group"><label><input type="checkbox" name="is_published" checked> Publish immediately</label></div>
    <button type="submit" class="btn btn-gold">+ Save Material</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Library Items</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Title</th><th>Type</th><th>Scope</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= e(Language::field($it, 'title')) ?></td>
            <td><span class="badge badge-info"><?= e($it['media_type']) ?></span></td>
            <td><?= e($it['batch_name_bn'] ?: ($it['course_title_bn'] ?? 'All')) ?></td>
            <td><span class="badge badge-<?= $it['is_published'] ? 'success' : 'warning' ?>"><?= $it['is_published'] ? 'Published' : 'Draft' ?></span></td>
            <td><a href="<?= e(base_url('admin/library/toggle/' . $it['id'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">Toggle</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
