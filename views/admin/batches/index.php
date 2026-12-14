<?php $lang = Language::current(); ?>
<div class="p-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
  <div>
    <h3><?= $lang === 'en' ? 'Google Calendar Integration' : 'গুগল ক্যালেন্ডার সংযোগ' ?></h3>
    <p style="font-size:13.5px; color:var(--ink-muted);">
      <?= $googleConnected
        ? ($lang === 'en' ? 'Connected: Batches & reschedules sync automatically to your Google Calendar.' : 'সংযুক্ত: ব্যাচ ও রিশিডিউল স্বয়ংক্রিয়ভাবে গুগল ক্যালেন্ডারে সিঙ্ক হবে।')
        : ($lang === 'en' ? 'Not connected yet. Link your Google Account to prevent double-booking.' : 'এখনও সংযুক্ত নয়। ডাবল-বুকিং এড়াতে আপনার গুগল অ্যাকাউন্ট যুক্ত করুন।') ?>
    </p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="<?= e(base_url('admin/google/connect')) ?>" class="btn btn-outline">
      <?= $googleConnected ? '🔄 Reconnect Google' : '🔗 Connect Google Calendar' ?>
    </a>
    <a href="<?= e(base_url('admin/batches/create')) ?>" class="btn btn-gold">+ <?= $lang === 'en' ? 'Create Batch / Slot' : 'নতুন ব্যাচ তৈরি' ?></a>
  </div>
</div>

<div class="p-card">
  <h3 style="margin-bottom:10px;">⚙️ <?= $lang === 'en' ? 'Personal 1-on-1 Duration & Re-Registration Settings' : 'পার্সোনাল ক্লাস সময়সীমা ও পুনঃনিবন্ধন সেটিংস' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/batches/settings')) ?>" style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end;">
    <?= csrf_field() ?>
    <div>
      <label class="form-label" style="display:block; font-size:13px; margin-bottom:4px;"><?= $lang === 'en' ? 'Personal Class Duration (Minutes)' : 'পার্সোনাল ক্লাস সময়কাল (মিনিট)' ?></label>
      <input type="number" name="personal_slot_duration_minutes" value="<?= e($personalDuration ?? '30') ?>" min="15" max="120" class="form-control" style="width:150px;">
    </div>
    <div>
      <label class="form-label" style="display:block; font-size:13px; margin-bottom:4px;"><?= $lang === 'en' ? 'Standard Registration Fee (₹)' : 'রেজিস্ট্রেশন ফি (₹)' ?></label>
      <input type="number" name="registration_fee" value="<?= e($registrationFee ?? '500') ?>" min="0" step="10" class="form-control" style="width:150px;">
    </div>
    <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Save Settings' : 'সেটিংস সেভ করুন' ?></button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Active Batches' : 'চলমান ব্যাচসমূহ' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead>
        <tr>
          <th><?= $lang === 'en' ? 'Batch Name' : 'ব্যাচের নাম' ?></th>
          <th><?= $lang === 'en' ? 'Course' : 'কোর্স' ?></th>
          <th><?= $lang === 'en' ? 'Type' : 'ধরন' ?></th>
          <th><?= $lang === 'en' ? 'Schedule' : 'সময়সূচি' ?></th>
          <th><?= $lang === 'en' ? 'Enrolled' : 'শিক্ষার্থী' ?></th>
          <th><?= $lang === 'en' ? 'Action' : 'পদক্ষেপ' ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($batches as $b): ?>
          <tr>
            <td><strong><a href="<?= e(base_url('admin/batches/' . $b['id'])) ?>" style="color:var(--ink); text-decoration:none; border-bottom:1px dashed var(--gold-deep);"><?= e(Language::field($b, 'name')) ?></a></strong></td>
            <td><?= e(Language::field($b, 'course_title')) ?></td>
            <td><span class="badge badge-info"><?= e($b['batch_type']) ?></span></td>
            <td><?= e($b['day_of_week']) ?> (<?= e(substr($b['start_time'], 0, 5)) ?>)</td>
            <td><?= format_num_lang((int)$b['enrolled_count']) ?> / <?= format_num_lang((int)$b['max_students']) ?></td>
            <td><a href="<?= e(base_url('admin/batches/' . $b['id'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;"><?= $lang === 'en' ? 'View Roster & Attendance →' : 'শিক্ষার্থী ও উপস্থিতি →' ?></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (!empty($unassigned)): ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Assign Unassigned Students to Batches' : 'ব্যাচবিহীন শিক্ষার্থীদের ব্যাচে যুক্ত করুন' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>ID</th><th><?= $lang === 'en' ? 'Student' : 'শিক্ষার্থী' ?></th><th><?= $lang === 'en' ? 'Assign Batch' : 'ব্যাচ নির্বাচন' ?></th></tr></thead>
      <tbody>
        <?php foreach ($unassigned as $stu): ?>
          <tr>
            <td class="font-en"><strong><?= e($stu['student_id']) ?></strong></td>
            <td><?= e(Language::field($stu, 'name')) ?> (<?= e($stu['class_type']) ?>)</td>
            <td>
              <form method="POST" action="<?= e(base_url('admin/batches/assign')) ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
                <?= csrf_field() ?>
                <input type="hidden" name="student_id" value="<?= (int)$stu['id'] ?>">
                <select name="batch_id" class="form-control" style="max-width:220px;">
                  <?php foreach ($batches as $b): ?>
                    <option value="<?= (int)$b['id'] ?>"><?= e(Language::field($b, 'name')) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Assign' : 'যুক্ত করুন' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
