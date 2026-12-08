<section class="section">
  <div class="container" style="max-width:680px;">
    <div class="surface-card" style="text-align:center;">
      <span class="eyebrow-tag">Certificate Verification</span>
      <?php if ($cert): ?>
        <h1 style="color:var(--success); margin:12px 0;">✓ Verified Authentic Certificate</h1>
        <p style="margin-bottom:16px;">Certificate ID: <strong class="font-en"><?= e($cert['certificate_no']) ?></strong></p>
        <div style="text-align:left; background:var(--paper); padding:18px; border-radius:12px; border:1px solid var(--border);">
          <p><strong>Student:</strong> <?= e($cert['name_bn']) ?> (<?= e($cert['name_en']) ?>)</p>
          <p><strong>Student ID:</strong> <?= e($cert['student_code']) ?></p>
          <p><strong>Certificate Title:</strong> <?= e($cert['title_bn']) ?></p>
          <p><strong>Issue Date:</strong> <?= e($cert['issue_date']) ?></p>
        </div>
      <?php else: ?>
        <h1 style="color:var(--danger); margin:12px 0;">✗ Certificate Not Found</h1>
        <p>No valid record found for ID <strong><?= e($certNo) ?></strong>.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
