<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'My Certificates Vault' : 'আমার সার্টিফিকেট ভল্ট' ?></h3>
  <?php if (empty($certificates)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No certificates issued yet.' : 'এখনও কোনো সার্টিফিকেট ইস্যু করা হয়নি।' ?></p>
  <?php else: ?>
    <div class="p-grid-2">
      <?php foreach ($certificates as $c): ?>
        <div style="border:1.5px solid var(--gold); border-radius:12px; padding:18px; background:var(--gold-soft);">
          <span class="badge badge-info font-en"><?= e($c['certificate_no']) ?></span>
          <h4 style="margin:8px 0;"><?= e(Language::field($c, 'title')) ?></h4>
          <p style="font-size:13px; color:var(--ink-muted); margin-bottom:12px;">Issued: <?= e($c['issue_date']) ?> (<?= e($c['cert_type']) ?>)</p>
          <a href="<?= e(base_url('certificates/download/' . $c['certificate_no'])) ?>" target="_blank" class="btn btn-gold">🏆 <?= $lang === 'en' ? 'View / Download PDF' : 'ডাউনলোড করুন' ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
