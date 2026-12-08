<div class="p-card">
  <h3 style="margin-bottom:14px;">Support & Pre-Enrollment Inquiry Inbox</h3>
  <?php foreach ($tickets as $t): ?>
    <div style="border:1px solid var(--border); border-radius:10px; padding:16px; margin-bottom:14px; background:var(--paper);">
      <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
        <strong><?= e($t['subject']) ?> <small>(<?= e($t['category']) ?>)</small></strong>
        <span class="badge badge-<?= $t['status']==='resolved'?'success':($t['status']==='in_progress'?'info':'warning') ?>"><?= strtoupper(e($t['status'])) ?></span>
      </div>
      <p style="font-size:13px; color:var(--ink-muted); margin-bottom:6px;">
        From: <?= e($t['student_code'] ? ($t['student_code'] . ' — ' . $t['name_bn']) : ($t['visitor_name'] . ' (' . $t['visitor_email'] . ', ' . $t['visitor_phone'] . ')')) ?>
      </p>
      <p style="margin-bottom:12px;"><?= nl2br(e($t['message'])) ?></p>
      <form method="POST" action="<?= e(base_url('admin/support/reply')) ?>" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <?= csrf_field() ?>
        <input type="hidden" name="ticket_id" value="<?= (int)$t['id'] ?>">
        <select name="status" class="form-control" style="width:130px; padding:6px;">
          <option value="open" <?= $t['status']==='open'?'selected':'' ?>>Open</option>
          <option value="in_progress" <?= $t['status']==='in_progress'?'selected':'' ?>>In Progress</option>
          <option value="resolved" <?= $t['status']==='resolved'?'selected':'' ?>>Resolved</option>
        </select>
        <input type="text" name="admin_reply" value="<?= e($t['admin_reply']) ?>" placeholder="Write reply to email..." class="form-control" style="flex:1; min-width:200px; padding:6px;">
        <button type="submit" class="btn btn-gold" style="padding:6px 14px;">Send Reply</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
