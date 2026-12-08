<?php $lang = Language::current(); ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= e(__('courses')) ?></span>
      <h1 class="section-title"><?= $lang === 'en' ? 'Structured Courses, Biannual Exams & Welcome Kit' : 'পাঠ্যক্রম, বার্ষিক পরীক্ষা ও ওয়েলকাম কিট' ?></h1>
      <p class="section-desc"><?= $lang === 'en' ? '2 formal exams per academic year (Half-Yearly & Annual) plus complimentary T-Shirt & Uttoriyo upon joining.' : 'প্রতি শিক্ষাবর্ষে ২টি আনুষ্ঠানিক পরীক্ষা (অর্ধবার্ষিক ও বার্ষিক) এবং ভর্তিতেই ফ্রি টি-শার্ট ও উত্তরীয়।' ?></p>
    </div>

    <div class="courses-grid">
      <?php foreach ($courses as $c): ?>
        <div class="course-card">
          <div class="course-img-box">
            <img src="<?= e($c['thumbnail_url'] ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80') ?>" alt="">
            <span class="course-level-tag"><?= e(ucfirst($c['level_code'])) ?></span>
          </div>
          <div class="course-body">
            <div>
              <h3><?= e(Language::field($c, 'title')) ?></h3>
              <p style="font-size: 14px; color: var(--ink-muted); margin-bottom: 12px;"><?= e(Language::field($c, 'description')) ?></p>
              <p style="font-size: 13px; color: var(--ink-secondary);"><strong><?= $lang === 'en' ? 'Syllabus:' : 'সিলেবাস:' ?></strong> <?= e(Language::field($c, 'syllabus')) ?></p>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border);">
              <div><strong>₹<?= format_num_lang((int)$c['monthly_fee']) ?></strong> / <?= $lang === 'en' ? 'mo' : 'মাস' ?></div>
              <a href="<?= e(base_url('register')) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
