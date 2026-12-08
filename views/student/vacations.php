<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:16px;"><?= $lang === 'en' ? 'Annual School Holidays & Vacations' : 'বার্ষিক ছুটির ক্যালেন্ডার' ?></h3>
  <?php if (empty($vacations)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No holidays listed.' : 'কোনো ছুটি তালিকাভুক্ত নেই।' ?></p>
  <?php else: ?>
    <?php foreach ($vacations as $v): ?>
      <div style="padding:14px; border:1px solid var(--border); border-radius:10px; margin-bottom:12px; background:var(--paper);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
          <strong>🌴 <?= e(Language::field($v, 'title')) ?></strong>
          <span class="badge badge-warning font-en"><?= e($v['start_date']) ?> → <?= e($v['end_date']) ?></span>
        </div>
        <p style="margin-top:6px; font-size:14px; color:var(--ink-secondary);"><?= e(Language::field($v, 'description')) ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
