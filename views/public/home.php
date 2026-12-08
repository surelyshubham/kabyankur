<?php $lang = Language::current(); ?>
<section class="hero-section">
  <div class="hero-bg-layer"></div>
  <div class="hero-gradient"></div>

  <div class="container hero-grid">
    <div>
      <div class="trust-pill">
        <span>★ <?= format_num_lang('4.9') ?>/<?= format_num_lang('5') ?></span>
        <span style="opacity: 0.4;">|</span>
        <span><?= $lang === 'en' ? 'Trusted by 500+ Global Students & Parents' : '৫০০+ শিক্ষার্থী ও অভিভাবকদের আস্থার প্রতিষ্ঠান' ?></span>
      </div>

      <h1 class="hero-title">
        <?= $cms['hero_title'] ?? ($lang === 'en' ? 'Master the Art of Voice, <br>Let Every Verse Resonate at <span>Kabyankur</span>' : 'শব্দের বুননে কাব্য, <br>কণ্ঠের সাধে ফুটুক <span>কাব্যাঙ্কুর</span>') ?>
      </h1>

      <p class="hero-lead">
        <?= e($cms['hero_subtitle'] ?? __('tagline')) ?>
      </p>

      <div style="display: flex; gap: 14px; margin-bottom: 36px; flex-wrap: wrap;">
        <a href="<?= e(base_url('slots')) ?>" class="btn btn-gold" style="padding: 13px 26px; font-size: 15.5px;">
          <?= $lang === 'en' ? 'Explore Open Slots →' : 'উন্মুক্ত ব্যাচ ও স্লট দেখুন →' ?>
        </a>
        <a href="<?= e(base_url('courses')) ?>" class="btn btn-outline" style="color: #FFF; border-color: rgba(255,255,255,0.3);">
          <?= e(__('courses')) ?>
        </a>
      </div>

      <div class="hero-metrics">
        <div class="metric-block"><strong>15+ Yrs</strong><span><?= $lang === 'en' ? 'Teaching Legacy' : 'প্রশিক্ষণ অভিজ্ঞতা' ?></span></div>
        <div class="metric-block"><strong>2 Exams/Yr</strong><span><?= $lang === 'en' ? 'Verified Certifications' : 'বার্ষিক মূল্যায়ন ও সনদ' ?></span></div>
        <div class="metric-block"><strong>Free Kit</strong><span><?= $lang === 'en' ? 'T-Shirt & Uttoriyo' : 'টি-শার্ট ও উত্তরীয় উপহার' ?></span></div>
      </div>
    </div>

    <div class="finder-card">
      <h3 style="font-size: 22px; margin-bottom: 4px;"><?= $lang === 'en' ? 'Find Your Ideal Class Slot' : 'আপনার উপযুক্ত ক্লাস স্লট খুঁজুন' ?></h3>
      <p style="font-size: 13.5px; color: var(--ink-muted); margin-bottom: 18px;"><?= $lang === 'en' ? 'Browse live openings synced with our tutor schedule' : 'টিউটরের লাইভ ক্যালেন্ডার অনুযায়ী খোলা আসন দেখুন' ?></p>
      <form action="<?= e(base_url('slots')) ?>" method="GET">
        <div class="form-group">
          <label class="form-label"><?= e(__('select_course')) ?></label>
          <select class="form-select" name="course">
            <option value="all"><?= $lang === 'en' ? 'All Courses' : 'সকল কোর্স' ?></option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= e(Language::field($c, 'title')) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('class_type')) ?></label>
          <select class="form-select" name="type">
            <option value="all"><?= $lang === 'en' ? 'Both Group & 1-on-1' : 'গ্রুপ ব্যাচ ও ১-অন-১' ?></option>
            <option value="group"><?= e(__('group_batch')) ?></option>
            <option value="personal"><?= e(__('personal_1on1')) ?></option>
          </select>
        </div>
        <button type="submit" class="btn btn-gold" style="width: 100%; padding: 14px; font-size: 16px;">
          <?= $lang === 'en' ? 'Search Open Batches →' : 'উন্মুক্ত আসন দেখুন →' ?>
        </button>
      </form>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'COURSES & LIVE SLOTS' : 'পাঠ্যক্রম ও আসন সংখ্যা' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'Explore Open Group Batches & 1-on-1 Coaching' : 'খোলা ব্যাচ ও ব্যক্তিগত ১-অন-১ প্রোগ্রাম' ?></h2>
    </div>

    <div class="courses-grid">
      <?php foreach ($slots as $slot): ?>
        <div class="course-card">
          <div class="course-img-box">
            <img src="<?= e($slot['thumbnail_url'] ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80') ?>" alt="">
            <span class="course-level-tag"><?= e($slot['slot_type'] === 'personal' ? __('personal_1on1') : __('group_batch')) ?></span>
            <span class="seats-tag"><?= format_num_lang(max(0, (int)$slot['remaining_seats'])) ?> <?= $lang === 'en' ? 'Seats Left' : 'টি আসন বাকি' ?></span>
          </div>
          <div class="course-body">
            <div>
              <h3><?= e(Language::field($slot, 'course_title')) ?></h3>
              <div class="course-meta-row">
                <span>📅 <?= e($slot['day_of_week']) ?></span>
                <span>⏰ <?= e(substr($slot['start_time'], 0, 5)) ?></span>
              </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <span style="font-size: 22px; font-weight: 700;" class="font-en">₹<?= format_num_lang((int)$slot['monthly_fee']) ?></span>
                <span style="font-size: 13px; color: var(--ink-muted);">/ <?= $lang === 'en' ? 'month' : 'মাস' ?></span>
              </div>
              <a href="<?= e(base_url('register')) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
