<?php $lang = Language::current(); ?>
<div class="p-grid-2">
  <div class="p-card">
    <h3 style="margin-bottom:14px;">Auto-Generate School Certificate</h3>
    <form method="POST" action="<?= e(base_url('admin/certificates/auto')) ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Student</label>
        <select class="form-control" name="student_id" required>
          <?php foreach ($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['student_id']) ?> — <?= e($s['name_bn']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" value="আবৃত্তি কোর্স সমাপনী সনদ" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en" value="Certificate of Completion"></div>
      <button type="submit" class="btn btn-gold">Generate Certificate</button>
    </form>
  </div>

  <div class="p-card">
    <h3 style="margin-bottom:14px;">Manual Upload (External Cultural Board PDF/Image)</h3>
    <form method="POST" action="<?= e(base_url('admin/certificates/upload')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Student</label>
        <select class="form-control" name="student_id" required>
          <?php foreach ($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['student_id']) ?> — <?= e($s['name_bn']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Title *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">File (PDF/JPG/PNG, Max 5MB) *</label><input class="form-control" type="file" name="cert_file" accept=".pdf,image/jpeg,image/png" required></div>
      <button type="submit" class="btn btn-outline">Upload Certificate</button>
    </form>
  </div>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Issued Certificates</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Cert No</th><th>Student</th><th>Title</th><th>Type</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($certificates as $c): ?>
          <tr>
            <td class="font-en"><strong><?= e($c['certificate_no']) ?></strong></td>
            <td><?= e($c['student_code']) ?> — <?= e($c['name_bn']) ?></td>
            <td><?= e($c['title_bn']) ?></td>
            <td><span class="badge badge-info"><?= e($c['cert_type']) ?></span></td>
            <td><a href="<?= e(base_url('certificates/download/' . $c['certificate_no'])) ?>" target="_blank" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
