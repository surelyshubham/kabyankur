<?php $lang = Language::current(); ?>

<div class="p-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
  <div>
    <a href="<?= e(base_url('admin/batches')) ?>" style="font-size:13px; color:var(--gold-deep); text-decoration:none; font-weight:700;">← <?= $lang === 'en' ? 'Back to All Batches' : 'সকল ব্যাচে ফিরুন' ?></a>
    <h2 style="margin-top:4px;"><?= e(Language::field($batch, 'name')) ?></h2>
    <p style="font-size:13.5px; color:var(--ink-muted);">
      <?= e(Language::field($batch, 'course_title')) ?> · <?= e($batch['day_of_week']) ?> (<?= e(substr($batch['start_time'], 0, 5)) ?>–<?= e(substr($batch['end_time'], 0, 5)) ?>) · <?= count($roster) ?> / <?= (int)$batch['max_students'] ?> <?= $lang === 'en' ? 'Students' : 'জন শিক্ষার্থী' ?>
    </p>
  </div>
  <form method="GET" action="<?= e(base_url('admin/batches/' . $batch['id'])) ?>" style="display:flex; gap:8px; align-items:center;">
    <label style="font-size:13px; font-weight:600;"><?= $lang === 'en' ? 'Class Date:' : 'ক্লাসের তারিখ:' ?></label>
    <input type="date" name="date" value="<?= e($attDate) ?>" class="form-control" style="width:auto; padding:6px 10px;">
    <button type="submit" class="btn btn-outline" style="padding:7px 12px; font-size:13px;"><?= $lang === 'en' ? 'Load' : 'দেখুন' ?></button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">📋 <?= $lang === 'en' ? 'Batch Roster & Live Class Attendance' : 'ব্যাচের শিক্ষার্থী তালিকা ও লাইভ উপস্থিতি' ?> (<?= e($attDate) ?>)</h3>
  <?php if (empty($roster)): ?>
    <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No students assigned to this batch yet.' : 'এই ব্যাচে এখনো কোনো শিক্ষার্থী যুক্ত হয়নি।' ?></p>
  <?php else: ?>
    <form method="POST" action="<?= e(base_url('admin/batches/' . $batch['id'] . '/attendance')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="attendance_date" value="<?= e($attDate) ?>">
      <div class="table-wrap">
        <table class="p-table">
          <thead>
            <tr>
              <th><?= $lang === 'en' ? 'Student ID' : 'আইডি' ?></th>
              <th><?= $lang === 'en' ? 'Student Name' : 'শিক্ষার্থীর নাম' ?></th>
              <th><?= $lang === 'en' ? 'Fee / Status' : 'ফি / অবস্থা' ?></th>
              <th><?= $lang === 'en' ? 'Live Attendance' : 'উপস্থিতি' ?></th>
              <th><?= $lang === 'en' ? 'Remarks' : 'মন্তব্য' ?></th>
              <th><?= $lang === 'en' ? 'Profile' : 'প্রোফাইল' ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($roster as $stu): ?>
              <?php $cur = $stu['attendance_status'] ?? 'present'; ?>
              <tr>
                <td class="font-en"><strong><a href="<?= e(base_url('admin/students/' . $stu['student_pk'])) ?>" style="color:var(--gold-deep); text-decoration:none;"><?= e($stu['student_id']) ?></a></strong></td>
                <td>
                  <strong><?= e(Language::field($stu, 'name')) ?></strong><br>
                  <small class="font-en" style="color:var(--ink-muted);"><?= e($stu['phone_whatsapp']) ?></small>
                </td>
                <td>
                  <span class="badge badge-<?= ($stu['fee_status'] ?? '') === 'paid' ? 'success' : 'warning' ?>"><?= strtoupper(e($stu['fee_status'] ?? 'unpaid')) ?></span>
                </td>
                <td>
                  <select name="status[<?= (int)$stu['student_pk'] ?>]" class="form-control" style="width:auto; padding:5px 10px; font-size:13px;">
                    <option value="present" <?= $cur === 'present' ? 'selected' : '' ?>>✓ Present</option>
                    <option value="late" <?= $cur === 'late' ? 'selected' : '' ?>>⏰ Late</option>
                    <option value="absent" <?= $cur === 'absent' ? 'selected' : '' ?>>✕ Absent</option>
                  </select>
                </td>
                <td>
                  <input type="text" name="remarks[<?= (int)$stu['student_pk'] ?>]" value="<?= e($stu['attendance_remarks'] ?? '') ?>" placeholder="Optional note" class="form-control" style="padding:5px 8px; font-size:12.5px;">
                </td>
                <td>
                  <a href="<?= e(base_url('admin/students/' . $stu['student_pk'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">
                    <?= $lang === 'en' ? 'Open Profile →' : 'প্রোফাইল →' ?>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div style="margin-top:16px;">
        <button type="submit" class="btn btn-gold">💾 <?= $lang === 'en' ? 'Save Live Attendance' : 'লাইভ উপস্থিতি সংরক্ষণ করুন' ?></button>
      </div>
    </form>
  <?php endif; ?>
</div>
