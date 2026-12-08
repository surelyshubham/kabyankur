<?php $lang = Language::current(); ?>
<div class="p-grid-3" style="margin-bottom:20px;">
  <div class="p-card">
    <small style="color:var(--ink-muted);">Active Students</small>
    <h2 style="margin-top:6px;"><?= format_num_lang($totalStudents) ?></h2>
    <a href="<?= e(base_url('admin/students')) ?>" style="font-size:13px; color:var(--gold-deep);">View Directory →</a>
  </div>
  <div class="p-card">
    <small style="color:var(--ink-muted);">Collections This Month</small>
    <h2 style="margin-top:6px; color:var(--success);">₹<?= format_num_lang($paidThisMonth) ?></h2>
    <a href="<?= e(base_url('admin/fees')) ?>" style="font-size:13px; color:var(--gold-deep);">Open Fee Tracker →</a>
  </div>
  <div class="p-card">
    <small style="color:var(--ink-muted);">Pending Actions</small>
    <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
      <span class="badge badge-warning"><?= $pendingReqs ?> Reschedule Reqs</span>
      <span class="badge badge-danger"><?= $openTickets ?> Open Tickets</span>
    </div>
  </div>
</div>

<div class="p-card">
  <h3 style="margin-bottom:12px;">Today's Scheduled Classes (<?= date('Y-m-d') ?>)</h3>
  <?php if (empty($todayClasses)): ?>
    <p style="color:var(--ink-muted);">No classes scheduled for today.</p>
  <?php else: ?>
    <?php foreach ($todayClasses as $tc): ?>
      <div style="padding:10px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between;">
        <strong><?= e($tc['name_bn'] ?? 'Session') ?></strong>
        <span class="font-en"><?= e(substr($tc['start_time'],0,5)) ?> - <?= e(substr($tc['end_time'],0,5)) ?></span>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
