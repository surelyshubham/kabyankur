<?php $lang = Language::current(); ?>
<div class="p-grid-2">
  <div class="p-card">
    <h3 style="margin-bottom:14px;">Create Biannual Exam Cycle</h3>
    <form method="POST" action="<?= e(base_url('admin/exams/create')) ?>">
      <?= csrf_field() ?>
      <div class="p-grid-2">
        <div class="form-group"><label class="form-label">Academic Year</label><input class="form-control" type="number" name="academic_year" value="<?= date('Y') ?>" required></div>
        <div class="form-group">
          <label class="form-label">Exam Cycle</label>
          <select class="form-control" name="exam_cycle">
            <option value="term_1">Term 1 (Half-Yearly)</option>
            <option value="term_2">Term 2 (Annual)</option>
          </select>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en"></div>
      <div class="p-grid-3">
        <div class="form-group"><label class="form-label">Start Date</label><input class="form-control" type="date" name="start_date" required></div>
        <div class="form-group"><label class="form-label">End Date</label><input class="form-control" type="date" name="end_date" required></div>
        <div class="form-group"><label class="form-label">Reg Deadline</label><input class="form-control" type="date" name="registration_deadline" required></div>
      </div>
      <div class="form-group"><label class="form-label">Exam Fee (₹)</label><input class="form-control" type="number" name="exam_fee" value="300"></div>
      <button type="submit" class="btn btn-gold">+ Create Exam</button>
    </form>
  </div>

  <div class="p-card">
    <h3 style="margin-bottom:14px;">Enter & Publish Exam Results</h3>
    <form method="POST" action="<?= e(base_url('admin/exams/result')) ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Exam</label>
        <select class="form-control" name="exam_id" required>
          <?php foreach ($exams as $ex): ?><option value="<?= (int)$ex['id'] ?>"><?= e(Language::field($ex, 'title')) ?> (<?= e($ex['academic_year']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Student</label>
        <select class="form-control" name="student_id" required>
          <?php foreach ($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['student_id']) ?> — <?= e($s['name_bn']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="p-grid-3">
        <div class="form-group"><label class="form-label">Marks</label><input class="form-control" type="number" step="0.5" name="marks_obtained" required></div>
        <div class="form-group"><label class="form-label">Grade</label><input class="form-control" type="text" name="grade" value="A+" required></div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-control" name="pass_status"><option value="distinction">Distinction</option><option value="pass">Pass</option><option value="fail">Fail</option></select>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Remarks (Bangla)</label><input class="form-control" type="text" name="remarks_bn"></div>
      <div class="form-group"><label><input type="checkbox" name="is_published" checked> Publish immediately</label> &nbsp; <label><input type="checkbox" name="auto_certificate" checked> Auto-generate certificate</label></div>
      <button type="submit" class="btn btn-gold">Save Result</button>
    </form>
  </div>
</div>
