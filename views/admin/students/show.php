<?php $lang = Language::current(); ?>

<div class="p-card">
  <a href="<?= e(base_url('admin/students')) ?>" style="font-size:13px; color:var(--gold-deep); text-decoration:none; font-weight:700;">← <?= $lang === 'en' ? 'Back to Student Directory' : 'শিক্ষার্থী তালিকায় ফিরুন' ?></a>
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-top:12px;">
    <div style="display:flex; align-items:center; gap:16px;">
      <?php if (!empty($student['photo_url'])): ?>
        <img src="<?= e(base_url($student['photo_url'])) ?>" alt="Photo" style="width:72px; height:72px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">
      <?php endif; ?>
      <div>
        <h2><?= e($student['name_bn']) ?> <small style="color:var(--ink-muted); font-weight:500;">(<?= e($student['name_en']) ?>)</small></h2>
        <div style="margin-top:4px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
          <span class="badge badge-info font-en"><?= e($student['student_id']) ?></span>
          <span class="badge badge-<?= $student['user_status'] === 'active' ? 'success' : 'danger' ?>"><?= strtoupper(e($student['user_status'])) ?></span>
          <span style="font-size:13px; color:var(--ink-muted);"><?= e(Language::field($student, 'batch_name') ?: 'Unassigned') ?></span>
        </div>
      </div>
    </div>
    <div style="font-size:13.5px; color:var(--ink-secondary); line-height:1.7;">
      <div><strong>WhatsApp:</strong> <span class="font-en"><?= e($student['phone_whatsapp']) ?></span></div>
      <div><strong>Email:</strong> <span class="font-en"><?= e($student['email']) ?></span></div>
      <div><strong>Guardian:</strong> <?= e($student['guardian_name_en'] ?: $student['guardian_name_bn'] ?: '—') ?> | <strong>DOB:</strong> <span class="font-en"><?= e($student['dob'] ?: '—') ?></span></div>
    </div>
  </div>
</div>

<div class="p-grid-2">
  <!-- Live Attendance inside Student Profile -->
  <div class="p-card">
    <h3 style="margin-bottom:10px;">📋 <?= $lang === 'en' ? 'Live Class Attendance' : 'লাইভ ক্লাস উপস্থিতি' ?></h3>
    <p style="font-size:13px; color:var(--ink-muted); margin-bottom:14px;">
      <?= $lang === 'en' ? 'Mark attendance during a live class or view recent attendance.' : 'ক্লাস চলাকালীন শিক্ষার্থীর উপস্থিতি এখানে চিহ্নিত করুন।' ?>
      <br>
      <strong class="font-en">Present: <?= (int)($attSummary['present_count'] ?? 0) ?> / <?= (int)($attSummary['total'] ?? 0) ?></strong>
      (Late: <?= (int)($attSummary['late_count'] ?? 0) ?>, Absent: <?= (int)($attSummary['absent_count'] ?? 0) ?>)
    </p>
    <form method="POST" action="<?= e(base_url('admin/students/' . $student['id'] . '/attendance')) ?>">
      <?= csrf_field() ?>
      <div class="p-grid-2">
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Date' : 'তারিখ' ?></label>
          <input type="date" name="attendance_date" value="<?= date('Y-m-d') ?>" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Status' : 'অবস্থা' ?></label>
          <select name="status" class="form-control">
            <option value="present">✓ Present</option>
            <option value="late">⏰ Late</option>
            <option value="absent">✕ Absent</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Remarks (Optional)' : 'মন্তব্য (ঐচ্ছিক)' ?></label>
        <input type="text" name="remarks" class="form-control" placeholder="e.g. Recited well / Joined late">
      </div>
      <button type="submit" class="btn btn-gold">✓ <?= $lang === 'en' ? 'Mark Attendance' : 'উপস্থিতি সেভ করুন' ?></button>
    </form>

    <?php if (!empty($attRecords)): ?>
      <div class="table-wrap" style="margin-top:16px;">
        <table class="p-table">
          <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
          <tbody>
            <?php foreach (array_slice($attRecords, 0, 10) as $ar): ?>
              <tr>
                <td class="font-en"><?= e($ar['attendance_date']) ?></td>
                <td><span class="badge badge-<?= $ar['status'] === 'present' ? 'success' : ($ar['status'] === 'late' ? 'warning' : 'danger') ?>"><?= strtoupper(e($ar['status'])) ?></span></td>
                <td><?= e($ar['remarks'] ?? '—') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Board / Manual Certificate Upload inside Student Profile -->
  <div class="p-card">
    <h3 style="margin-bottom:10px;">🏆 <?= $lang === 'en' ? 'Upload Board / Manual Certificate' : 'বোর্ড পরীক্ষা / ম্যানুয়াল সার্টিফিকেট আপলোড' ?></h3>
    <p style="font-size:13px; color:var(--ink-muted); margin-bottom:14px;">
      <?= $lang === 'en'
        ? 'Upload scanned board exam certificates (PDF, JPG, PNG) directly to this student’s Certificates Vault.'
        : 'বোর্ড পরীক্ষার সার্টিফিকেট (PDF, JPG, PNG) সরাসরি এই শিক্ষার্থীর প্রোফাইলে আপলোড করুন।' ?>
    </p>
    <form method="POST" action="<?= e(base_url('admin/students/' . $student['id'] . '/certificate')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Board / Certificate Title (Bangla) *' : 'বোর্ড / সার্টিফিকেট শিরোনাম (বাংলা) *' ?></label>
        <input type="text" name="title_bn" class="form-control" placeholder="যেমন: বঙ্গীয় সঙ্গীত পরিষদ — প্রথম বর্ষ" required>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Board / Certificate Title (English)' : 'বোর্ড / সার্টিফিকেট শিরোনাম (ইংরেজি)' ?></label>
        <input type="text" name="title_en" class="form-control" placeholder="e.g. Bangiya Sangeet Parishad - Year 1">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Certificate File (PDF / JPG / PNG) *' : 'সার্টিফিকেট ফাইল (PDF / JPG / PNG) *' ?></label>
        <input type="file" name="certificate_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
      </div>
      <button type="submit" class="btn btn-gold">📤 <?= $lang === 'en' ? 'Upload Board Certificate' : 'সার্টিফিকেট আপলোড করুন' ?></button>
    </form>

    <?php if (!empty($certificates)): ?>
      <div class="table-wrap" style="margin-top:16px;">
        <table class="p-table">
          <thead><tr><th>Cert No</th><th>Title</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($certificates as $c): ?>
              <tr>
                <td class="font-en"><strong><?= e($c['certificate_no']) ?></strong><br><small><?= e($c['issue_date']) ?></small></td>
                <td><?= e(Language::field($c, 'title')) ?></td>
                <td><a href="<?= e(base_url('certificates/download/' . $c['certificate_no'])) ?>" target="_blank" class="btn btn-outline" style="padding:4px 8px; font-size:12px;">View</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
