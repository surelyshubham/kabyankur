<div class="p-card">
  <form method="GET" action="<?= e(base_url('admin/students')) ?>" style="display:flex; gap:10px; flex-wrap:wrap;">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by ID (REC-2026), Name, or Hometown..." class="form-control" style="max-width:360px;">
    <button type="submit" class="btn btn-gold">Search</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Student Master Directory</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>ID</th><th>Name</th><th>Hometown</th><th>Batch / Type</th><th>WhatsApp</th><th>Pending Edit</th></tr></thead>
      <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td class="font-en"><strong><?= e($s['student_id']) ?></strong></td>
            <td><?= e($s['name_bn']) ?><br><small><?= e($s['name_en']) ?></small></td>
            <td><?= e($s['hometown_city']) ?>, <?= e($s['hometown_state']) ?></td>
            <td><?= e($s['batch_name_bn'] ?: 'Unassigned') ?> (<?= e($s['class_type']) ?>)</td>
            <td class="font-en"><?= e($s['phone_whatsapp']) ?></td>
            <td>
              <?php if (!empty($s['pending_profile_json'])): ?>
                <a href="<?= e(base_url('admin/students/approve/' . $s['id'])) ?>" class="btn btn-success" style="padding:4px 10px; font-size:12px;">Approve Name Change</a>
              <?php else: ?>
                <span style="color:var(--ink-muted); font-size:12px;">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
