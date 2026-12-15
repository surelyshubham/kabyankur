<?php $lang = Language::current(); ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= e(__('open_slots')) ?></span>
      <h1 class="section-title"><?= $lang === 'en' ? 'Live Teaching Slots & Seat Availability' : 'লাইভ ক্লাস স্লট ও খালি আসনের তালিকা' ?></h1>
    </div>

    <div class="courses-grid">
      <?php foreach ($slots as $slot): ?>
        <div class="course-card">
          <div class="course-body">
            <div>
              <span class="eyebrow-tag" style="margin-bottom: 10px;"><?= e($slot['slot_type'] === 'personal' ? __('personal_1on1') : __('group_batch')) ?></span>
              <h3><?= e(Language::field($slot, 'course_title')) ?></h3>
              <div class="course-meta-row">
                <span>📅 <?= e($slot['day_of_week']) ?></span>
                <span>⏰ <?= e(substr($slot['start_time'], 0, 5)) ?> - <?= e(substr($slot['end_time'], 0, 5)) ?></span>
              </div>
              <p style="font-size: 14px; color: var(--success); font-weight: 700;">
                <?= format_num_lang(max(0, (int)$slot['remaining_seats'])) ?> / <?= format_num_lang((int)$slot['total_seats']) ?> <?= $lang === 'en' ? 'Seats Remaining' : 'টি আসন খালি' ?>
              </p>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px;">
              <strong>₹<?= format_num_lang((int)$slot['monthly_fee']) ?> / <?= $lang === 'en' ? 'mo' : 'মাস' ?></strong>
              <a href="<?= e(base_url('register?course_id=' . (int)$slot['course_id'] . '&type=' . urlencode((string)$slot['slot_type']) . '&batch_id=' . (int)$slot['batch_id'])) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 36px;">
      <a href="<?= e(base_url('contact')) ?>" class="btn btn-outline">
        <?= $lang === 'en' ? 'Preferred slot full? Request an alternate time →' : 'পছন্দের সময় খালি নেই? বিকল্প সময়ের আবেদন করুন →' ?>
      </a>
    </div>
  </div>
</section>
