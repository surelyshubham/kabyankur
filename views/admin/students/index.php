<div class="p-card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <form method="GET" action="<?= e(base_url('admin/students')) ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
      <input type="hidden" name="filter" value="<?= e($filter) ?>">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search ID, Name, Hometown..." class="form-control" style="max-width:280px;">
      <button type="submit" class="btn btn-gold">Search</button>
    </form>
    <div style="display:flex; gap:6px; flex-wrap:wrap;">
      <a href="<?= e(base_url('admin/students?filter=all')) ?>" class="btn <?= $filter==='all'?'btn-gold':'btn-outline' ?>">All</a>
      <a href="<?= e(base_url('admin/students?filter=pending')) ?>" class="btn <?= $filter==='pending'?'btn-gold':'btn-outline' ?>">Pending Approval</a>
      <a href="<?= e(base_url('admin/students?filter=active')) ?>" class="btn <?= $filter==='active'?'btn-gold':'btn-outline' ?>">Active</a>
      <a href="<?= e(base_url('admin/students?filter=inactive')) ?>" class="btn <?= $filter==='inactive'?'btn-gold':'btn-outline' ?>">Inactive</a>
      <a href="<?= e(base_url('admin/students?filter=unpaid')) ?>" class="btn <?= $filter==='unpaid'?'btn-gold':'btn-outline' ?>">Unpaid</a>
    </div>
  </div>
</div>

<div class="p-card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <h3 style="margin-bottom:4px;">📥 Bulk Import Existing Students (Excel / CSV)</h3>
      <p style="font-size:13px; color:var(--ink-muted);">Imported students are automatically marked Email-Verified &amp; Admin-Approved so they can log in right away.</p>
    </div>
    <a href="<?= e(base_url('admin/students/csv-template')) ?>" class="btn btn-outline" style="padding:7px 14px; font-size:13px;">⬇ Download Sample CSV</a>
  </div>
  <form method="POST" action="<?= e(base_url('admin/students/import-csv')) ?>" enctype="multipart/form-data" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-top:12px;">
    <?= csrf_field() ?>
    <input type="file" name="csv_file" accept=".csv" class="form-control" style="max-width:300px;" required>
    <label style="font-size:13px; display:flex; align-items:center; gap:6px;"><input type="checkbox" name="send_welcome_email" value="1"> Email login details to imported students</label>
    <button type="submit" class="btn btn-gold" style="padding:8px 16px;">Import CSV</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Student Master Directory</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>ID</th><th>Name</th><th>Status</th><th>Fee (This Month)</th><th>DOB</th><th>Batch</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($students)): ?>
          <tr><td colspan="7" style="text-align:center; color:var(--ink-muted);">No students found matching this filter.</td></tr>
        <?php endif; ?>
        <?php foreach ($students as $s): ?>
          <tr>
            <td class="font-en"><strong><a href="<?= e(base_url('admin/students/' . $s['id'])) ?>" style="color:var(--gold-deep); text-decoration:none;"><?= e($s['student_id']) ?></a></strong></td>
            <td><a href="<?= e(base_url('admin/students/' . $s['id'])) ?>" style="color:var(--ink); text-decoration:none;"><strong><?= e($s['name_bn']) ?></strong></a><br><small><?= e($s['name_en']) ?></small></td>
            <td>
              <span class="badge badge-<?= $s['user_status']==='active'?'success':'danger' ?>"><?= strtoupper(e($s['user_status'])) ?></span><br>
              <small style="font-size:11px; color:var(--ink-muted);">
                Email: <?= !empty($s['email_verified_at']) ? '✓' : '⏳' ?> | Admin: <?= !empty($s['admin_approved_at']) ? '✓' : '⏳' ?>
              </small>
            </td>
            <td><span class="badge badge-<?= ($s['fee_status']??'')==='paid'?'success':'warning' ?>"><?= strtoupper(e($s['fee_status'] ?? 'unpaid')) ?></span></td>
            <td class="font-en"><?= e($s['dob'] ?: '—') ?></td>
            <td><?= e($s['batch_name_bn'] ?: 'Unassigned') ?></td>
            <td style="display:flex; gap:6px; flex-wrap:wrap;">
              <?php if (empty($s['admin_approved_at'])): ?>
                <a href="<?= e(base_url('admin/students/approve-account/' . $s['id'])) ?>" class="btn btn-gold" style="padding:4px 8px; font-size:12px;">✓ Approve Account</a>
              <?php endif; ?>
              <a href="<?= e(base_url('admin/students/' . $s['id'])) ?>" class="btn btn-outline" style="padding:4px 8px; font-size:12px;">Profile</a>
              <a href="<?= e(base_url('admin/students/toggle/' . $s['id'])) ?>" class="btn btn-outline" style="padding:4px 8px; font-size:12px;">
                <?= $s['user_status']==='active' ? 'Deactivate' : 'Activate' ?>
              </a>
              <?php if ($s['user_status'] === 'cancelled' || !empty($s['re_registration_required'])): ?>
                <form method="POST" action="<?= e(base_url('admin/students/reregister')) ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="student_id" value="<?= (int)$s['id'] ?>">
                  <button type="submit" class="btn btn-gold" style="padding:4px 8px; font-size:12px;">Re-Register (50% + Fee)</button>
                </form>
              <?php endif; ?>
              <?php if (!empty($s['pending_profile_json'])): ?>
                <a href="<?= e(base_url('admin/students/approve/' . $s['id'])) ?>" class="btn btn-success" style="padding:4px 8px; font-size:12px;">Approve Name</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
