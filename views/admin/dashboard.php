<?php $lang = Language::current(); ?>
<div class="p-grid-3" style="margin-bottom:20px;">
  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Active vs Inactive Students' : 'সক্রিয় ও নিষ্ক্রিয় শিক্ষার্থী' ?></small>
    <h2 style="margin-top:6px;">
      <span style="color:var(--success);"><?= format_num_lang($activeStudentsCount) ?></span>
      <span style="font-size:15px; color:var(--ink-muted);"> / <?= format_num_lang($inactiveStudentsCount) ?> <?= $lang === 'en' ? 'Inactive' : 'নিষ্ক্রিয়' ?></span>
    </h2>
    <a href="<?= e(base_url('admin/students')) ?>" style="font-size:13px; color:var(--gold-deep);"><?= $lang === 'en' ? 'Open Student Directory →' : 'শিক্ষার্থী তালিকা দেখুন →' ?></a>
  </div>
  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Collections & Unpaid' : 'আদায় ও বকেয়া' ?></small>
    <h2 style="margin-top:6px; color:var(--success);">₹<?= format_num_lang($paidThisMonth) ?></h2>
    <div style="font-size:13px; color:var(--danger); font-weight:700;">
      <?= format_num_lang($unpaidCount) ?> <?= $lang === 'en' ? 'Unpaid Students This Month' : 'জন শিক্ষার্থীর ফি বকেয়া' ?>
    </div>
  </div>
  <div class="p-card">
    <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Pending Actions' : 'অপেক্ষমান কাজ' ?></small>
    <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
      <a href="<?= e(base_url('admin/schedule')) ?>" class="badge badge-warning" style="text-decoration:none;"><?= $pendingReqs ?> Reschedule Reqs</a>
      <a href="<?= e(base_url('admin/support')) ?>" class="badge badge-danger" style="text-decoration:none;"><?= $openTickets ?> Open Tickets</a>
    </div>
  </div>
</div>

<!-- Upcoming Birthdays & Today's Classes -->
<div class="p-grid-2">
  <div class="p-card">
    <h3 style="margin-bottom:12px;">🎂 <?= $lang === 'en' ? 'Upcoming Student Birthdays (Next 7 Days)' : 'আসন্ন জন্মদিন (আগামী ৭ দিন)' ?></h3>
    <?php if (empty($upcomingBirthdays)): ?>
      <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No student birthdays in the next 7 days.' : 'আগামী ৭ দিনে কোনো শিক্ষার্থীর জন্মদিন নেই।' ?></p>
    <?php else: ?>
      <?php foreach ($upcomingBirthdays as $b): ?>
        <div style="padding:10px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; gap:8px;">
          <div>
            <strong><?= e(Language::field($b, 'name')) ?></strong>
            <small class="font-en" style="color:var(--ink-muted);">(<?= e($b['student_id']) ?>)</small>
            <div style="font-size:12.5px; color:var(--ink-muted);">📅 <?= e($b['bday_date']) ?> • 📱 <?= e($b['phone_whatsapp']) ?></div>
          </div>
          <?php if ($b['days_until_bday'] === 0): ?>
            <span class="badge badge-success">🎉 Today!</span>
          <?php elseif ($b['days_until_bday'] === 1): ?>
            <span class="badge badge-warning">24h (Tomorrow)</span>
          <?php elseif ($b['days_until_bday'] === 2): ?>
            <span class="badge badge-info">48h (In 2 Days)</span>
          <?php else: ?>
            <span class="badge badge-info">In <?= (int)$b['days_until_bday'] ?> days</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="p-card">
    <h3 style="margin-bottom:12px;">📅 <?= $lang === 'en' ? "Today's Scheduled Classes" : 'আজকের নির্ধারিত ক্লাস' ?> (<?= date('Y-m-d') ?>)</h3>
    <?php if (empty($todayClasses)): ?>
      <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No classes scheduled for today.' : 'আজ কোনো ক্লাস নির্ধারিত নেই।' ?></p>
    <?php else: ?>
      <?php foreach ($todayClasses as $tc): ?>
        <div style="padding:10px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between;">
          <strong><?= e($tc['name_bn'] ?? 'Session') ?></strong>
          <span class="font-en"><?= e(substr($tc['start_time'],0,5)) ?> - <?= e(substr($tc['end_time'],0,5)) ?></span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Live Student Status Overview (Active / Inactive / Unpaid) -->
<div class="p-card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
    <h3>👥 <?= $lang === 'en' ? 'Student Status Overview' : 'শিক্ষার্থীদের বর্তমান অবস্থা' ?></h3>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button class="btn btn-gold stu-tab-btn" onclick="showStuTab('unpaid', this)"><?= $lang === 'en' ? 'Unpaid' : 'বকেয়া' ?> (<?= count($unpaidList) ?>)</button>
      <button class="btn btn-outline stu-tab-btn" onclick="showStuTab('active', this)"><?= $lang === 'en' ? 'Active' : 'সক্রিয়' ?> (<?= count($activeList) ?>)</button>
      <button class="btn btn-outline stu-tab-btn" onclick="showStuTab('inactive', this)"><?= $lang === 'en' ? 'Inactive' : 'নিষ্ক্রিয়' ?> (<?= count($inactiveList) ?>)</button>
    </div>
  </div>

  <!-- Unpaid Tab -->
  <div id="tab-unpaid" class="stu-tab-panel">
    <?php if (empty($unpaidList)): ?>
      <p style="color:var(--success); font-size:14px;">✓ <?= $lang === 'en' ? 'All active students have paid for this month!' : 'সকল সক্রিয় শিক্ষার্থীর চলতি মাসের ফি পরিশোধিত!' ?></p>
    <?php else: ?>
      <div class="table-wrap"><table class="p-table">
        <thead><tr><th>ID</th><th>Name</th><th>Batch</th><th>Fee</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($unpaidList as $s): ?>
            <tr>
              <td class="font-en"><strong><?= e($s['student_id']) ?></strong></td>
              <td><?= e(Language::field($s, 'name')) ?></td>
              <td><?= e($s['batch_name_bn'] ?: 'Unassigned') ?></td>
              <td><span class="badge badge-danger">₹<?= format_num_lang((int)$s['monthly_fee']) ?> <?= e($s['fee_status'] ?? 'unpaid') ?></span></td>
              <td><a href="<?= e(base_url('admin/fees')) ?>" class="btn btn-gold" style="padding:4px 10px; font-size:12px;">Collect / Mark Paid</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>

  <!-- Active Tab -->
  <div id="tab-active" class="stu-tab-panel" style="display:none;">
    <?php if (empty($activeList)): ?>
      <p style="color:var(--ink-muted); font-size:14px;">No active students yet.</p>
    <?php else: ?>
      <div class="table-wrap"><table class="p-table">
        <thead><tr><th>ID</th><th>Name</th><th>Batch</th><th>Fee Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($activeList as $s): ?>
            <tr>
              <td class="font-en"><strong><?= e($s['student_id']) ?></strong></td>
              <td><?= e(Language::field($s, 'name')) ?></td>
              <td><?= e($s['batch_name_bn'] ?: 'Unassigned') ?></td>
              <td><span class="badge badge-<?= ($s['fee_status'] ?? '') === 'paid' ? 'success' : 'warning' ?>"><?= e($s['fee_status'] ?? 'unpaid') ?></span></td>
              <td><a href="<?= e(base_url('admin/students/toggle/' . $s['id'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">Deactivate</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>

  <!-- Inactive Tab -->
  <div id="tab-inactive" class="stu-tab-panel" style="display:none;">
    <?php if (empty($inactiveList)): ?>
      <p style="color:var(--ink-muted); font-size:14px;">No inactive students.</p>
    <?php else: ?>
      <div class="table-wrap"><table class="p-table">
        <thead><tr><th>ID</th><th>Name</th><th>WhatsApp</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($inactiveList as $s): ?>
            <tr>
              <td class="font-en"><strong><?= e($s['student_id']) ?></strong></td>
              <td><?= e(Language::field($s, 'name')) ?></td>
              <td class="font-en"><?= e($s['phone_whatsapp']) ?></td>
              <td><a href="<?= e(base_url('admin/students/toggle/' . $s['id'])) ?>" class="btn btn-success" style="padding:4px 10px; font-size:12px;">Activate</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>

<script>
function showStuTab(name, btn) {
  document.querySelectorAll('.stu-tab-panel').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.stu-tab-btn').forEach(b => { b.className = 'btn btn-outline stu-tab-btn'; });
  document.getElementById('tab-' + name).style.display = 'block';
  btn.className = 'btn btn-gold stu-tab-btn';
}
</script>
