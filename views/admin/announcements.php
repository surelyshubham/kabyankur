<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;">📣 <?= $lang === 'en' ? 'Publish Class Details, Announcement & Google Meet URL' : 'ক্লাসের বিবরণ, নোটিশ ও গুগল মিট লিংক প্রকাশ করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/announcements')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Target Audience *' : 'কাদের জন্য ঘোষণা *' ?></label>
        <select class="form-control" name="target_type" id="ann_target_type" required>
          <option value="all"><?= $lang === 'en' ? 'All Students' : 'সকল শিক্ষার্থী' ?></option>
          <option value="batch"><?= $lang === 'en' ? 'Specific Batch (Group / Batch Class)' : 'নির্দিষ্ট ব্যাচ (গ্রুপ / ব্যাচ ক্লাস)' ?></option>
          <option value="personal"><?= $lang === 'en' ? 'All One-on-One (1-on-1) Students' : 'সকল ১-অন-১ (One-on-One) শিক্ষার্থী' ?></option>
          <option value="student"><?= $lang === 'en' ? 'Specialized / Specific Student(s)' : 'নির্দিষ্ট ১ বা একাধিক শিক্ষার্থী (Specialized)' ?></option>
          <option value="course"><?= $lang === 'en' ? 'Specific Age Division / Course' : 'নির্দিষ্ট বিভাগ / কোর্স' ?></option>
        </select>
      </div>

      <div class="form-group" id="ann_batch_wrap" style="display:none;">
        <label class="form-label"><?= $lang === 'en' ? 'Select Batch *' : 'ব্যাচ নির্বাচন করুন *' ?></label>
        <select class="form-control" name="target_id" id="ann_batch_select" disabled>
          <option value=""><?= $lang === 'en' ? '— Select Batch —' : '— ব্যাচ নির্বাচন করুন —' ?></option>
          <?php foreach ($batches as $b): ?>
            <option value="<?= (int)$b['id'] ?>">
              [<?= $b['batch_type'] === 'personal' ? '1-on-1' : 'Group' ?>] <?= e(Language::field($b, 'name')) ?> (<?= e($b['day_of_week']) ?> · <?= e(substr($b['start_time'], 0, 5)) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" id="ann_course_wrap" style="display:none;">
        <label class="form-label"><?= $lang === 'en' ? 'Select Division / Course *' : 'বিভাগ / কোর্স নির্বাচন করুন *' ?></label>
        <select class="form-control" name="target_id" id="ann_course_select" disabled>
          <option value=""><?= $lang === 'en' ? '— Select Course —' : '— বিভাগ নির্বাচন করুন —' ?></option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e(Language::field($c, 'title')) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group" id="ann_students_wrap" style="display:none; background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:12px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
        <label class="form-label" style="margin:0;"><?= $lang === 'en' ? 'Select Specialized / Individual Student(s) *' : 'নির্দিষ্ট শিক্ষার্থী নির্বাচন করুন *' ?></label>
        <input type="text" id="ann_student_search" class="form-control" style="max-width:260px; padding:5px 10px; font-size:12.5px;" placeholder="<?= $lang === 'en' ? 'Search name or ID...' : 'নাম বা আইডি খুঁজুন...' ?>">
      </div>
      <div id="ann_student_list" style="max-height:190px; overflow-y:auto; display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:8px;">
        <?php foreach ($students as $st): ?>
          <?php
            $stName = trim(($st['name_en'] ?: $st['name_bn']) . ' (' . $st['student_id'] . ')');
            $stMeta = $st['class_type'] === 'personal' ? '1-on-1' : ($st['batch_name_en'] ?: ($st['batch_name_bn'] ?: 'Group'));
          ?>
          <label class="ann-stu-item" data-search="<?= e(strtolower($stName . ' ' . $st['name_bn'] . ' ' . $stMeta)) ?>" style="display:flex; align-items:flex-start; gap:8px; background:#fff; border:1px solid var(--border); border-radius:8px; padding:8px 10px; cursor:pointer; font-size:13px;">
            <input type="checkbox" name="target_student_ids[]" value="<?= (int)$st['id'] ?>" style="margin-top:3px;">
            <span>
              <strong><?= e($stName) ?></strong><br>
              <small style="color:var(--ink-muted);"><?= e($stMeta) ?></small>
            </span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="p-grid-2">
      <div class="form-group"><label class="form-label"><?= $lang === 'en' ? 'Class Date (Optional — for Evening / Extra Class)' : 'ক্লাসের তারিখ (ঐচ্ছিক — সন্ধ্যার বা বিশেষ ক্লাস)' ?></label><input class="form-control" type="date" name="class_date" value="<?= date('Y-m-d') ?>"></div>
      <div class="form-group"><label class="form-label"><?= $lang === 'en' ? 'Class Timing (Optional)' : 'ক্লাসের সময় (ঐচ্ছিক)' ?></label><input class="form-control" type="text" name="class_time" placeholder="e.g. 07:00 PM – 08:00 PM IST"></div>
    </div>

    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required placeholder="যেমন: আজ সন্ধ্যার আবৃত্তি ক্লাস ও পাঠ্য"></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en" placeholder="e.g. Today's Evening Class Details"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Class Details / Content (Bangla) *</label><textarea class="form-control" name="content_bn" rows="3" required placeholder="ক্লাসের বিষয়, কবিতা ও প্রয়োজনীয় নির্দেশনা লিখুন..."></textarea></div>
      <div class="form-group"><label class="form-label">Class Details / Content (English)</label><textarea class="form-control" name="content_en" rows="3" placeholder="Evening class topic, poem title, and prep instructions..."></textarea></div>
    </div>
    <div class="form-group"><label class="form-label">Google Meet URL (automatically gated after 15th if unpaid)</label><input class="form-control" type="url" name="meet_link" placeholder="https://meet.google.com/..."></div>
    <div class="form-group"><label><input type="checkbox" name="is_highlighted"> Highlight banner</label></div>
    <button type="submit" class="btn btn-gold">📣 <?= $lang === 'en' ? 'Publish Class Notice' : 'নোটিশ ও ক্লাসের বিবরণ প্রকাশ করুন' ?></button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">📋 <?= $lang === 'en' ? 'Published Announcements & Class Notices' : 'প্রকাশিত নোটিশ ও ক্লাসের তালিকা' ?></h3>
  <?php if (empty($announcements)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No announcements published yet.' : 'এখনও কোনো নোটিশ প্রকাশিত হয়নি।' ?></p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead>
          <tr>
            <th><?= $lang === 'en' ? 'Target Audience' : 'কাদের জন্য' ?></th>
            <th><?= $lang === 'en' ? 'Class / Notice Details' : 'ক্লাস ও নোটিশের বিবরণ' ?></th>
            <th><?= $lang === 'en' ? 'Timing & Meet' : 'সময় ও মিট লিংক' ?></th>
            <th><?= $lang === 'en' ? 'Action' : 'অ্যাকশন' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($announcements as $a): ?>
            <?php
              $tLabel = $lang === 'en' ? 'All Students' : 'সকল শিক্ষার্থী';
              $tClass = 'badge-info';
              if ($a['target_type'] === 'batch') {
                $tLabel = 'Batch: ' . ($a['batch_name_en'] ?: ($a['batch_name_bn'] ?: ('#' . $a['target_id'])));
                $tClass = 'badge-warning';
              } elseif ($a['target_type'] === 'personal') {
                $tLabel = $lang === 'en' ? 'All 1-on-1 Students' : 'সকল ১-অন-১ শিক্ষার্থী';
                $tClass = 'badge-success';
              } elseif ($a['target_type'] === 'student') {
                $tLabel = 'Student(s): ' . ($a['target_students_label'] ?: ('#' . $a['target_id']));
                $tClass = 'badge-success';
              } elseif ($a['target_type'] === 'course') {
                $tLabel = 'Course: ' . ($a['course_title_en'] ?: ($a['course_title_bn'] ?: ('#' . $a['target_id'])));
              }
            ?>
            <tr>
              <td><span class="badge <?= $tClass ?>"><?= e($tLabel) ?></span></td>
              <td>
                <strong><?= e(Language::field($a, 'title')) ?></strong>
                <?php if (!empty($a['is_highlighted'])): ?><span class="badge badge-danger" style="margin-left:4px;">PINNED</span><?php endif; ?>
                <div style="font-size:13px; color:var(--ink-muted); margin-top:4px;"><?= nl2br(e(Language::field($a, 'content'))) ?></div>
              </td>
              <td style="font-size:12.5px;" class="font-en">
                <?php if (!empty($a['class_date'])): ?><div>📅 <?= e($a['class_date']) ?></div><?php endif; ?>
                <?php if (!empty($a['class_time'])): ?><div>⏰ <?= e($a['class_time']) ?></div><?php endif; ?>
                <?php if (!empty($a['meet_link'])): ?><a href="<?= e($a['meet_link']) ?>" target="_blank" style="color:var(--gold-deep); font-weight:700;">🎥 Meet Link</a><?php endif; ?>
                <div style="color:var(--ink-muted); margin-top:2px;"><?= e(substr($a['created_at'], 0, 10)) ?></div>
              </td>
              <td>
                <a href="<?= e(base_url('admin/announcements/delete/' . $a['id'])) ?>" onclick="return confirm('Delete this announcement?')" class="btn btn-outline" style="padding:4px 10px; font-size:12px; color:var(--danger);"><?= $lang === 'en' ? 'Delete' : 'মুছুন' ?></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
(function(){
  const typeEl = document.getElementById('ann_target_type');
  const batchWrap = document.getElementById('ann_batch_wrap');
  const batchSel = document.getElementById('ann_batch_select');
  const courseWrap = document.getElementById('ann_course_wrap');
  const courseSel = document.getElementById('ann_course_select');
  const stuWrap = document.getElementById('ann_students_wrap');
  const searchEl = document.getElementById('ann_student_search');

  function syncTargetPicker() {
    const v = typeEl.value;
    batchWrap.style.display = (v === 'batch') ? '' : 'none';
    batchSel.disabled = (v !== 'batch');

    courseWrap.style.display = (v === 'course') ? '' : 'none';
    courseSel.disabled = (v !== 'course');

    stuWrap.style.display = (v === 'student') ? '' : 'none';
  }

  typeEl.addEventListener('change', syncTargetPicker);
  syncTargetPicker();

  if (searchEl) {
    searchEl.addEventListener('input', function() {
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll('.ann-stu-item').forEach(el => {
        el.style.display = (!q || (el.dataset.search || '').includes(q)) ? 'flex' : 'none';
      });
    });
  }
})();
</script>
