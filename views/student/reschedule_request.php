<?php $lang = Language::current(); ?>
<div class="p-grid-2">
  <div class="p-card">
    <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Submit Absence / Reschedule Request (1-on-1)' : '১-অন-১ অনুপস্থিতি বা স্লট পরিবর্তন আবেদন' ?></h3>
    <?php if ($student['class_type'] !== 'personal'): ?>
      <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'Group Batch timings remain fixed. Reschedule requests are available for Personal 1-on-1 classes.' : 'গ্রুপ ব্যাচের সময় অপরিবর্তিত থাকে। স্লট পরিবর্তনের আবেদন কেবল ১-অন-১ পার্সোনাল ক্লাসের জন্য প্রযোজ্য।' ?></p>
    <?php elseif (empty($sessions)): ?>
      <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No upcoming sessions available to reschedule.' : 'পরিবর্তনের জন্য কোনো আসন্ন সেশন নেই।' ?></p>
    <?php else: ?>
      <form method="POST" action="<?= e(base_url('student/reschedule')) ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Select Upcoming Session' : 'আসন্ন ক্লাস নির্বাচন করুন' ?></label>
          <select class="form-control" name="session_id" required>
            <?php foreach ($sessions as $s): ?>
              <option value="<?= (int)$s['id'] ?>"><?= e($s['session_date']) ?> (<?= e(substr($s['start_time'], 0, 5)) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Request Type' : 'আবেদনের ধরন' ?></label>
          <select class="form-control" name="request_type">
            <option value="reschedule"><?= $lang === 'en' ? 'Reschedule to Alternate Slot' : 'বিকল্প সময়ে ক্লাস রিশিডিউল' ?></option>
            <option value="absence"><?= $lang === 'en' ? 'Report Absence' : 'অনুপস্থিতি জানানো' ?></option>
          </select>
        </div>
        <div class="p-grid-2">
          <div class="form-group"><label class="form-label">Preferred Date</label><input class="form-control" type="date" name="requested_date"></div>
          <div class="form-group"><label class="form-label">Preferred Time</label><input class="form-control" type="time" name="requested_time"></div>
        </div>
        <div class="form-group"><label class="form-label">Reason *</label><textarea class="form-control" name="reason" rows="2" required></textarea></div>
        <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Submit Request' : 'আবেদন পাঠান' ?></button>
      </form>
    <?php endif; ?>
  </div>

  <div class="p-card">
    <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'My Past Requests' : 'পূর্ববর্তী আবেদনসমূহ' ?></h3>
    <?php foreach ($requests as $r): ?>
      <div style="padding:10px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
        <div>
          <strong><?= e($r['session_date']) ?></strong> (<?= e($r['request_type']) ?>)
          <div style="font-size:12.5px; color:var(--ink-muted);"><?= e($r['reason']) ?></div>
        </div>
        <span class="badge badge-<?= $r['status'] === 'approved' ? 'success' : ($r['status'] === 'rejected' ? 'danger' : 'warning') ?>"><?= e($r['status']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
