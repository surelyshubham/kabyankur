<?php $lang = Language::current(); ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'EVENTS & WORKSHOPS' : 'অনুষ্ঠান ও কর্মশালা' ?></span>
      <h1 class="section-title"><?= $lang === 'en' ? 'Current, Upcoming & Past Events' : 'চলমান, আসন্ন ও পূর্ববর্তী অনুষ্ঠানসমূহ' ?></h1>
      <p class="section-desc"><?= $lang === 'en' ? 'Open to both Kabyankur students and external recitation enthusiasts.' : 'কাব্যাঙ্কুরের শিক্ষার্থী এবং বাইরের আবৃত্তিপ্রেমী—সবার জন্য উন্মুক্ত অনুষ্ঠান ও কর্মশালা।' ?></p>
    </div>

    <?php
    $sections = [
      'current' => ['bn' => '🔴 চলমান অনুষ্ঠান (Current)', 'en' => '🔴 Current / Live Events'],
      'upcoming' => ['bn' => '📅 আসন্ন অনুষ্ঠান (Upcoming)', 'en' => '📅 Upcoming Events'],
      'past' => ['bn' => '🕰️ পূর্ববর্তী অনুষ্ঠান (Past)', 'en' => '🕰️ Past Events'],
    ];
    foreach ($sections as $key => $labels):
      if (empty($grouped[$key])) continue;
    ?>
      <h2 style="font-size:26px; margin:32px 0 18px;"><?= e($labels[$lang]) ?></h2>
      <div class="courses-grid" style="margin-bottom:28px;">
        <?php foreach ($grouped[$key] as $ev): ?>
          <div class="course-card">
            <div class="course-img-box">
              <img src="<?= e($ev['banner_url'] ?: 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=80') ?>" alt="">
              <span class="course-level-tag"><?= strtoupper(e($ev['event_mode'])) ?></span>
              <span class="seats-tag" style="background:<?= $ev['is_paid'] ? 'var(--gold)' : 'var(--success)' ?>; color:<?= $ev['is_paid'] ? 'var(--ink)' : '#FFF' ?>;">
                <?= $ev['is_paid'] ? ('₹' . format_num_lang((int)$ev['guest_fee'])) : ($lang === 'en' ? 'FREE' : 'বিনামূল্যে') ?>
              </span>
            </div>
            <div class="course-body">
              <div>
                <h3><?= e(Language::field($ev, 'title')) ?></h3>
                <div class="course-meta-row">
                  <span>📅 <?= e(substr($ev['start_datetime'], 0, 16)) ?></span>
                  <?php if (!empty($ev['max_seats'])): ?>
                    <span>👥 <?= format_num_lang((int)$ev['registered_count']) ?>/<?= format_num_lang((int)$ev['max_seats']) ?></span>
                  <?php endif; ?>
                </div>
              </div>
              <a href="<?= e(base_url('events/' . $ev['slug'])) ?>" class="btn btn-gold" style="width:100%;">
                <?= $key === 'past' ? ($lang === 'en' ? 'View Details →' : 'বিস্তারিত দেখুন →') : ($lang === 'en' ? 'View & Register →' : 'বিস্তারিত ও নিবন্ধন →') ?>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <?php if (empty($grouped['current']) && empty($grouped['upcoming']) && empty($grouped['past'])): ?>
      <div class="surface-card" style="text-align:center;">
        <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No events published yet. Check back soon!' : 'এখনও কোনো অনুষ্ঠান প্রকাশিত হয়নি। শীঘ্রই আসছে!' ?></p>
      </div>
    <?php endif; ?>
  </div>
</section>
