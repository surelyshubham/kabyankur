<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Announced Exams (2 Cycles per Academic Year)' : 'ঘোষিত পরীক্ষাসমূহ (বছরে ২টি পরীক্ষা)' ?></h3>
  <?php if (empty($exams)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No active exams announced right now.' : 'বর্তমানে কোনো সক্রিয় পরীক্ষা ঘোষিত নেই।' ?></p>
  <?php else: ?>
    <?php foreach ($exams as $ex): ?>
      <?php $reg = $registrations[(int)$ex['id']] ?? null; ?>
      <div style="border:1px solid var(--border); border-radius:12px; padding:18px; margin-bottom:16px; background:var(--paper);">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
          <h4>📝 <?= e(Language::field($ex, 'title')) ?> (<?= e($ex['academic_year']) ?>)</h4>
          <span class="badge badge-info font-en">Deadline: <?= e($ex['registration_deadline']) ?></span>
        </div>
        <?php if ($reg): ?>
          <span class="badge badge-success">✓ Submitted (<?= e($reg['status']) ?>)</span>
          <p style="font-size:13.5px; margin-top:6px;">Pieces: <?= e($reg['pieces_to_recite']) ?></p>
        <?php else: ?>
          <form method="POST" action="<?= e(base_url('student/exams/register')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="exam_id" value="<?= (int)$ex['id'] ?>">
            <input type="hidden" name="exam_fee" value="<?= e($ex['exam_fee']) ?>">
            <p style="font-size:13px; color:var(--ink-muted); margin-bottom:10px;">
              Pre-filled Profile: <strong><?= e($student['student_id']) ?></strong> | <?= e($student['name_bn']) ?> | Guardian: <?= e($student['guardian_name_bn']) ?>
            </p>
            <div class="p-grid-2">
              <div class="form-group"><label class="form-label">Level *</label><input class="form-control" type="text" name="level_name" value="<?= e($student['course_title_en'] ?? 'Foundation') ?>" required></div>
              <div class="form-group"><label class="form-label">Recitation Pieces (কবিতার নাম) *</label><input class="form-control" type="text" name="pieces_to_recite" required></div>
            </div>
            <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Submit Exam Form' : 'পরীক্ষার ফর্ম জমা দিন' ?></button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
