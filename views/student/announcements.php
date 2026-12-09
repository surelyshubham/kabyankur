<?php $lang = Language::current(); ?>

<?php if ($feeInfo['meet_allowed']): ?>
  <div class="fee-gate-unlocked">
    <div>
      <strong style="font-size:16px;">🎙️ <?= $lang === 'en' ? "Live Class Google Meet Link" : 'আজকের লাইভ গুগল মিট লিংক' ?></strong>
      <div style="font-size:13.5px; color:var(--ink-muted);">
        <?= $batchMeetLink ? ($lang === 'en' ? 'Your class link is active.' : 'আপনার ব্যাচের গুগল মিট লিংক সক্রিয় রয়েছে।') : ($lang === 'en' ? 'Tutor will drop the Meet link before class.' : 'ক্লাসের আগে শিক্ষিকা মিট লিংক এখানে যুক্ত করবেন।') ?>
      </div>
    </div>
    <?php if ($batchMeetLink): ?>
      <a href="<?= e($batchMeetLink) ?>" target="_blank" class="btn btn-gold">🎥 <?= $lang === 'en' ? 'Join Google Meet →' : 'গুগল মিটে যুক্ত হন →' ?></a>
    <?php endif; ?>
  </div>
  <div style="background:#FFF8E7; border:1px solid #F3D9A4; border-radius:10px; padding:10px 14px; margin:10px 0 18px; font-size:13px;">
    <strong>⚠️ <?= $lang === 'en' ? '10-Minute Join Window:' : '১০ মিনিটের জয়েনিং নিয়ম:' ?></strong>
    <?= $lang === 'en'
      ? 'Please join within 10 minutes of class start time (late entry may be rejected). Keep your camera ON during recitation.'
      : 'ক্লাস শুরু হওয়ার ১০ মিনিটের মধ্যে জয়েন করুন (দেরি হলে ক্লাসে প্রবেশ বাতিল হতে পারে)। আবৃত্তির সময় ক্যামেরা অন রাখুন।' ?>
  </div>
<?php else: ?>
  <div class="fee-gate-locked">
    <h3 style="color:var(--danger); margin-bottom:6px;">🔒 <?= $lang === 'en' ? 'Pay Now to Unlock Class Link' : 'ক্লাস লিংক আনলক করতে ফি পরিশোধ করুন' ?></h3>
    <p style="font-size:14px; margin-bottom:14px;">
      <?= $lang === 'en'
        ? 'Monthly fee is unpaid past the 15th of the month. The Google Meet URL is hidden until dues are cleared. Portal billing, library, and support remain accessible.'
        : 'মাসের ১৫ তারিখ অতিক্রান্ত হওয়ার পরেও মাসিক ফি অপরিশোধিত থাকায় গুগল মিট লিংকটি লুকানো রয়েছে। পেমেন্ট সম্পন্ন করলেই লিংক পুনরায় সক্রিয় হবে।' ?>
    </p>
    <a href="<?= e(base_url('student/fees')) ?>" class="btn btn-danger"><?= $lang === 'en' ? 'Pay Monthly Fee Now →' : 'এখনই মাসিক ফি দিন →' ?></a>
  </div>
<?php endif; ?>

<div class="p-card">
  <h3 style="margin-bottom:16px;"><?= $lang === 'en' ? 'Tutor Announcements & Class Alerts' : 'শিক্ষিকার ঘোষণা ও ক্লাস আপডেট' ?></h3>
  <?php if (empty($announcements)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No announcements yet.' : 'এখনও কোনো ঘোষণা নেই।' ?></p>
  <?php else: ?>
    <?php foreach ($announcements as $a): ?>
      <div style="padding:14px; margin-bottom:12px; border-radius:10px; border:1px solid var(--border); background:<?= $a['is_highlighted'] ? 'var(--warning-bg)' : 'var(--paper)' ?>;">
        <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;">
          <strong><?= e(Language::field($a, 'title')) ?></strong>
          <small style="color:var(--ink-muted);" class="font-en"><?= e(substr($a['created_at'], 0, 10)) ?></small>
        </div>
        <p style="margin-top:6px; font-size:14.5px;"><?= nl2br(e(Language::field($a, 'content'))) ?></p>
        <?php if (!empty($a['meet_link']) && $feeInfo['meet_allowed']): ?>
          <a href="<?= e($a['meet_link']) ?>" target="_blank" class="btn btn-gold" style="margin-top:10px; padding:6px 14px; font-size:13px;">Join Meet →</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
