<?php $lang = Language::current(); ?>
<section class="section">
  <div class="container">
    <div class="tutor-split-grid">
      <div>
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=80" alt="Tutor" class="tutor-photo-img">
      </div>
      <div>
        <span class="eyebrow-tag"><?= e(__('about')) ?></span>
        <h1 class="section-title" style="text-align: left;"><?= e($cms['tutor_name'] ?? ($lang === 'en' ? 'Susmita Roychowdhury' : 'সুস্মিতা রায়চৌধুরী')) ?></h1>
        <p style="font-size: 16.5px; color: var(--ink-secondary); margin-bottom: 16px;">
          <?= e($cms['tutor_bio'] ?? '') ?>
        </p>
        <p style="font-size: 14px; color: var(--ink-muted); margin-bottom: 24px;">
          <strong>Business Legal Name:</strong> Kabyankur Recitation Academy &nbsp;|&nbsp; <strong>Website:</strong> https://kabyankur.in
        </p>
        <a href="<?= e(base_url('slots')) ?>" class="btn btn-gold"><?= e(__('open_slots')) ?> →</a>
      </div>
    </div>
  </div>
</section>
