<?php $lang = Language::current(); ?>
<div class="p-card" style="max-width:680px;">
  <h3 style="margin-bottom:18px;"><?= $lang === 'en' ? 'Create New Batch & Open Slot' : 'নতুন ব্যাচ ও স্লট তৈরি করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/batches/create')) ?>">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label"><?= e(__('select_course')) ?></label>
      <select class="form-control" name="course_id" required>
        <?php foreach ($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= e(Language::field($c, 'title')) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Batch Name (Bangla) *</label><input class="form-control" type="text" name="name_bn" required></div>
      <div class="form-group"><label class="form-label">Batch Name (English)</label><input class="form-control" type="text" name="name_en"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label"><?= e(__('class_type')) ?></label>
        <select class="form-control" name="batch_type">
          <option value="group"><?= e(__('group_batch')) ?></option>
          <option value="personal"><?= e(__('personal_1on1')) ?></option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Day(s) of Week *</label><input class="form-control" type="text" name="day_of_week" placeholder="e.g. Friday & Saturday" required></div>
    </div>
    <div class="p-grid-3">
      <div class="form-group"><label class="form-label">Start Time *</label><input class="form-control" type="time" name="start_time" value="18:00" required></div>
      <div class="form-group"><label class="form-label">End Time *</label><input class="form-control" type="time" name="end_time" value="19:00" required></div>
      <div class="form-group"><label class="form-label">Max Seats *</label><input class="form-control" type="number" name="max_students" value="8" min="1" required></div>
    </div>
    <div class="form-group"><label class="form-label">Google Meet URL</label><input class="form-control" type="url" name="meet_link" placeholder="https://meet.google.com/..."></div>
    <div class="form-group">
      <label><input type="checkbox" name="publish_slot" checked> <?= $lang === 'en' ? 'Publish as open enrollment slot on public website' : 'পাবলিক ওয়েবসাইটে খোলা স্লট হিসেবে প্রকাশ করুন' ?></label>
    </div>
    <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Save Batch' : 'ব্যাচ সংরক্ষণ করুন' ?></button>
  </form>
</div>
