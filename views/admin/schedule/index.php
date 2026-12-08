<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Schedule a Class Session' : 'নতুন ক্লাস সেশন যুক্ত করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/schedule/create')) ?>" class="p-grid-3">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label"><?= $lang === 'en' ? 'Batch' : 'ব্যাচ' ?></label>
      <select class="form-control" name="batch_id" required>
        <?php foreach ($batches as $b): ?>
          <option value="<?= (int)$b['id'] ?>"><?= e(Language::field($b, 'name')) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label class="form-label">Date *</label><input class="form-control" type="date" name="session_date" value="<?= date('Y-m-d') ?>" required></div>
    <div class="form-group"><label class="form-label">Start Time *</label><input class="form-control" type="time" name="start_time" value="18:00" required></div>
    <div class="form-group"><label class="form-label">End Time *</label><input class="form-control" type="time" name="end_time" value="19:00" required></div>
    <div class="form-group"><label class="form-label">Calendar Title</label><input class="form-control" type="text" name="summary" value="Kabyankur Recitation Class"></div>
    <div class="form-group" style="display:flex; align-items:flex-end;">
      <button type="submit" class="btn btn-gold" style="width:100%;">+ <?= $lang === 'en' ? 'Add & Sync' : 'যুক্ত ও সিঙ্ক করুন' ?></button>
    </div>
  </form>
</div>

<?php if (!empty($requests)): ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Pending 1-on-1 Absence / Reschedule Requests' : 'অপেক্ষমান ১-অন-১ রিশিডিউল আবেদন' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Student</th><th>Current Slot</th><th>Requested</th><th>Reason</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td><strong><?= e($r['student_code']) ?></strong> — <?= e(Language::field($r, 'name')) ?></td>
            <td><?= e($r['session_date']) ?> (<?= e(substr($r['start_time'], 0, 5)) ?>)</td>
            <td><?= e($r['request_type']) ?>: <?= e($r['requested_date'] ?? '-') ?> <?= e($r['requested_time'] ?? '') ?></td>
            <td><?= e($r['reason']) ?></td>
            <td>
              <form method="POST" action="<?= e(base_url('admin/schedule/decide')) ?>" style="display:flex; gap:6px;">
                <?= csrf_field() ?>
                <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                <button type="submit" name="decision" value="approved" class="btn btn-success" style="padding:5px 10px; font-size:12px;">Approve</button>
                <button type="submit" name="decision" value="rejected" class="btn btn-danger" style="padding:5px 10px; font-size:12px;">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Upcoming Sessions (1-Click Off / Reschedule)' : 'আসন্ন ক্লাসসমূহ (১-ক্লিক বাতিল / রিশিডিউল)' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Date & Time</th><th>Batch / Student</th><th>Status</th><th>Controls</th></tr></thead>
      <tbody>
        <?php foreach ($sessions as $s): ?>
          <tr>
            <td><strong><?= e($s['session_date']) ?></strong> (<?= e(substr($s['start_time'], 0, 5)) ?>)</td>
            <td><?= e($s['batch_name_bn'] ?: ($s['student_name_bn'] ?? 'Session')) ?></td>
            <td><span class="badge badge-<?= $s['status'] === 'cancelled' ? 'danger' : ($s['status'] === 'rescheduled' ? 'warning' : 'success') ?>"><?= e($s['status']) ?></span></td>
            <td>
              <form method="POST" action="<?= e(base_url('admin/schedule/cancel')) ?>" style="display:inline-flex; gap:4px; margin-bottom:4px;">
                <?= csrf_field() ?>
                <input type="hidden" name="session_id" value="<?= (int)$s['id'] ?>">
                <input type="text" name="reason" placeholder="Off reason" class="form-control" style="padding:4px 8px; width:130px; font-size:12px;">
                <button type="submit" class="btn btn-danger" style="padding:4px 10px; font-size:12px;">Mark Off</button>
              </form>
              <form method="POST" action="<?= e(base_url('admin/schedule/reschedule')) ?>" style="display:inline-flex; gap:4px;">
                <?= csrf_field() ?>
                <input type="hidden" name="session_id" value="<?= (int)$s['id'] ?>">
                <input type="date" name="new_date" class="form-control" style="padding:4px; width:125px; font-size:12px;" required>
                <input type="time" name="new_time" class="form-control" style="padding:4px; width:95px; font-size:12px;" required>
                <button type="submit" class="btn btn-gold" style="padding:4px 10px; font-size:12px;">Reschedule</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
