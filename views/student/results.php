<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Published Exam Results' : 'প্রকাশিত পরীক্ষার ফলাফল' ?></h3>
  <?php if (empty($results)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No results published yet.' : 'এখনও কোনো ফলাফল প্রকাশিত হয়নি।' ?></p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead><tr><th>Exam</th><th>Marks</th><th>Grade</th><th>Status</th><th>Tutor Remarks</th></tr></thead>
        <tbody>
          <?php foreach ($results as $r): ?>
            <tr>
              <td><strong><?= e(Language::field($r, 'exam_title')) ?></strong> (<?= e($r['academic_year']) ?>)</td>
              <td><?= format_num_lang($r['marks_obtained']) ?> / <?= format_num_lang($r['max_marks']) ?></td>
              <td><strong><?= e($r['grade']) ?></strong></td>
              <td><span class="badge badge-<?= $r['pass_status'] === 'fail' ? 'danger' : 'success' ?>"><?= strtoupper(e($r['pass_status'])) ?></span></td>
              <td><?= e(Language::field($r, 'remarks')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
