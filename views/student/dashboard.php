<?php $lang = Language::current(); ?>
<div class="p-grid-3" style="margin-bottom:20px;">
  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Current Month Fee' : 'চলতি মাসের ফি' ?></small>
    <div style="margin-top:8px;">
      <?php if ($feeInfo['status'] === 'paid'): ?>
        <span class="badge badge-success"><?= $lang === 'en' ? 'Paid' : 'পরিশোধিত' ?></span>
      <?php elseif ($feeInfo['status'] === 'overdue'): ?>
        <span class="badge badge-danger"><?= $lang === 'en' ? 'Overdue (Past 15th)' : 'বকেয়া (১৫ তারিখ অতিক্রান্ত)' ?></span>
      <?php else: ?>
        <span class="badge badge-warning"><?= $lang === 'en' ? 'Due (Before 15th)' : 'বকেয়া (১৫ তারিখের মধ্যে)' ?></span>
      <?php endif; ?>
    </div>
  </div>

  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Enrolled Batch' : 'নির্ধারিত ব্যাচ' ?></small>
    <div style="margin-top:8px; font-weight:700;">
      <?= e(!empty($student['batch_name_bn']) ? Language::field($student, 'batch_name') : ($lang === 'en' ? 'Pending Tutor Assignment' : 'ব্যাচ নির্ধারণ অপেক্ষমান')) ?>
    </div>
  </div>

  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Google Calendar Sync' : 'গুগল ক্যালেন্ডার সিঙ্ক' ?></small>
    <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
      <?php if (!empty($student['google_refresh_token'])): ?>
        <span class="badge badge-success">✓ Synced</span>
      <?php else: ?>
        <a href="<?= e(base_url('student/google/connect')) ?>" class="btn btn-outline" style="padding:5px 10px; font-size:12px;">🔗 Connect Google</a>
      <?php endif; ?>
      <a href="<?= e(base_url('calendar/feed/' . $student['ics_feed_token'] . '.ics')) ?>" class="btn btn-outline" style="padding:5px 10px; font-size:12px;">📅 .ics Feed</a>
    </div>
  </div>
</div>

<div class="p-grid-2" style="margin-bottom:20px;">
  <div class="p-card" style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
    <div>
      <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Tongue Twister Points (This Month)' : 'জিভের ব্যায়াম পয়েন্ট (এই মাস)' ?></small>
      <div style="font-size:24px; font-weight:800; color:var(--gold-deep); margin-top:4px;" class="font-en">
        <?= number_format((float)($ttPoints['monthly_points'] ?? 0), 1) ?> pts
        <small style="font-size:12.5px; color:var(--ink-muted); font-weight:500;">(Total: <?= number_format((float)($ttPoints['total_points'] ?? 0), 1) ?>)</small>
      </div>
      <div style="font-size:12.5px; color:var(--ink-muted); margin-top:4px;" class="font-en">
        <?= $lang === 'en' ? 'Attendance:' : 'উপস্থিতি:' ?> <strong><?= (int)($attSummary['present_count'] ?? 0) ?> / <?= (int)($attSummary['total'] ?? 0) ?></strong>
      </div>
    </div>
    <a href="<?= e(base_url('student/tongue-twisters')) ?>" class="btn btn-gold" style="padding:7px 12px; font-size:12.5px;">🗣️ <?= $lang === 'en' ? 'Practice' : 'অনুশীলন' ?></a>
  </div>

  <div class="p-card" style="background:#FFF8E7; border-color:#F3D9A4;">
    <strong style="font-size:14px; display:block; margin-bottom:4px;">⚠️ <?= $lang === 'en' ? 'Class Rules Reminder' : 'ক্লাসের নিয়মাবলী সতর্কতা' ?></strong>
    <p style="font-size:13px; color:var(--ink-secondary); line-height:1.5;">
      <?= $lang === 'en'
        ? 'Join within 10 minutes of class start (late entries may be rejected). Keep camera ON and maintain an indexed poetry notebook.'
        : 'ক্লাস শুরু হওয়ার ১০ মিনিটের মধ্যে মিট লিংকে জয়েন করুন (দেরি হলে ক্লাস বাতিল হতে পারে)। ক্যামেরা অন রাখুন ও সূচিপত্র সহ কবিতার খাতা ব্যবহার করুন।' ?>
    </p>
  </div>
</div>

<?php if (!$feeInfo['meet_allowed']): ?>
<div class="fee-gate-locked">
  <h3 style="color:var(--danger); margin-bottom:6px;">🔒 <?= $lang === 'en' ? 'Monthly Fee Overdue — Class Link Locked' : 'মাসিক ফি বকেয়া — ক্লাস লিংক লক করা হয়েছে' ?></h3>
  <p style="font-size:14px; margin-bottom:12px;"><?= $lang === 'en' ? 'Your monthly fee remains unpaid after the 15th of the month. Complete payment to unlock your Google Meet link immediately.' : '১৫ তারিখের পরেও চলতি মাসের ফি বকেয়া থাকায় গুগল মিট লিংক সাময়িকভাবে বন্ধ আছে। লিংক আনলক করতে এখনই ফি পরিশোধ করুন।' ?></p>
  <a href="<?= e(base_url('student/fees')) ?>" class="btn btn-danger"><?= $lang === 'en' ? 'Pay Now to Unlock Class Link →' : 'এখনই ফি পরিশোধ করুন →' ?></a>
</div>
<?php endif; ?>

<div class="p-grid-2">
  <div class="p-card">
    <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Upcoming Classes' : 'আসন্ন ক্লাসসমূহ' ?></h3>
    <?php if (empty($sessions)): ?>
      <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No upcoming sessions scheduled yet.' : 'এখনও কোনো আসন্ন ক্লাস নির্ধারিত হয়নি।' ?></p>
    <?php else: ?>
      <?php foreach ($sessions as $s): ?>
        <div style="padding:10px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
          <div>
            <strong><?= e($s['session_date']) ?></strong> (<?= e(substr($s['start_time'], 0, 5)) ?>)
          </div>
          <span class="badge badge-<?= $s['status'] === 'cancelled' ? 'danger' : ($s['status'] === 'rescheduled' ? 'warning' : 'success') ?>"><?= e($s['status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="p-card">
    <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Latest Announcements & Open Exams' : 'সাম্প্রতিক নোটিশ ও পরীক্ষা' ?></h3>
    <?php foreach ($announcements as $a): ?>
      <div style="padding:10px 0; border-bottom:1px solid var(--border);">
        <strong><?= e(Language::field($a, 'title')) ?></strong>
        <?php if (!empty($a['class_date']) || !empty($a['class_time'])): ?>
          <div style="font-size:12px; color:var(--gold-deep); font-weight:600; margin-top:2px;" class="font-en">
            <?= !empty($a['class_date']) ? '📅 ' . e($a['class_date']) : '' ?>
            <?= !empty($a['class_time']) ? ' · ⏰ ' . e($a['class_time']) : '' ?>
          </div>
        <?php endif; ?>
        <p style="font-size:13.5px; color:var(--ink-muted);"><?= e(Language::field($a, 'content')) ?></p>
      </div>
    <?php endforeach; ?>
    <?php foreach ($openExams as $ex): ?>
      <div style="margin-top:10px; padding:10px; background:var(--gold-soft); border-radius:8px;">
        <strong>📝 <?= e(Language::field($ex, 'title')) ?></strong>
        <div style="font-size:12.5px; color:var(--ink-muted);">Deadline: <?= e($ex['registration_deadline']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
