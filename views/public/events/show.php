<?php
$lang = Language::current();
$flash = get_flash();
$now = date('Y-m-d H:i:s');
$isPast = $now > $event['end_datetime'];
$isDeadlinePassed = $now > $event['registration_deadline'];
$isFull = !empty($event['max_seats']) && (int)$event['registered_count'] >= (int)$event['max_seats'];
?>
<section class="section">
  <div class="container">
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="hero-grid" style="align-items:start;">
      <!-- Left: Event Details -->
      <div>
        <img src="<?= e($event['banner_url'] ?: 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80') ?>" alt="" style="width:100%; max-height:360px; object-fit:cover; border-radius:var(--radius-lg); margin-bottom:24px; border:1px solid var(--border);">

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
          <span class="eyebrow-tag"><?= strtoupper(e($event['event_mode'])) ?></span>
          <span class="eyebrow-tag" style="background:<?= $event['is_paid'] ? 'var(--gold-soft)' : 'var(--success-bg)' ?>; color:<?= $event['is_paid'] ? 'var(--gold-deep)' : 'var(--success)' ?>;">
            <?php if ($event['is_paid']): ?>
              Guest: ₹<?= format_num_lang((int)$event['guest_fee']) ?> | Student: <?= (float)$event['student_fee'] > 0 ? ('₹' . format_num_lang((int)$event['student_fee'])) : 'FREE' ?>
            <?php else: ?>
              FREE EVENT
            <?php endif; ?>
          </span>
        </div>

        <h1 class="section-title" style="text-align:left;"><?= e(Language::field($event, 'title')) ?></h1>

        <div style="background:#FFF; border:1px solid var(--border); border-radius:var(--radius-md); padding:18px; margin:18px 0;">
          <p><strong>📅 <?= $lang === 'en' ? 'Starts:' : 'শুরু:' ?></strong> <span class="font-en"><?= e($event['start_datetime']) ?></span></p>
          <p><strong>🏁 <?= $lang === 'en' ? 'Ends:' : 'শেষ:' ?></strong> <span class="font-en"><?= e($event['end_datetime']) ?></span></p>
          <p><strong>⏳ <?= $lang === 'en' ? 'Registration Deadline:' : 'নিবন্ধনের শেষ সময়:' ?></strong> <span class="font-en"><?= e($event['registration_deadline']) ?></span></p>
          <?php if ($event['event_mode'] === 'offline'): ?>
            <p style="margin-top:8px;"><strong>📍 <?= $lang === 'en' ? 'Venue:' : 'স্থান:' ?></strong> <?= e($event['venue_address']) ?></p>
            <?php if (!empty($event['google_maps_url'])): ?>
              <a href="<?= e($event['google_maps_url']) ?>" target="_blank" class="btn btn-outline" style="margin-top:10px; padding:6px 14px; font-size:13px;">🗺️ Open in Google Maps →</a>
            <?php endif; ?>
          <?php else: ?>
            <p style="margin-top:8px;"><strong>🎥 <?= $lang === 'en' ? 'Online Access:' : 'অনলাইন লিংক:' ?></strong>
              <?= $confirmedReg ? '<span style="color:var(--success);">Unlocked below</span>' : ($lang === 'en' ? 'Link will be revealed & emailed after registration.' : 'নিবন্ধন সম্পন্ন হলে মিট লিংক প্রদর্শিত ও ইমেল করা হবে।') ?>
            </p>
          <?php endif; ?>
        </div>

        <div style="font-size:16px; line-height:1.8; color:var(--ink-secondary); white-space:pre-line; margin-bottom:28px;">
          <?= e(Language::field($event, 'description')) ?>
        </div>

        <?php if (!empty($event['partners'])): ?>
          <div style="background:#FFF; border:1px solid var(--border); border-radius:var(--radius-md); padding:20px;">
            <h3 style="margin-bottom:12px;">🤝 <?= $lang === 'en' ? 'Event Partners' : 'সহযোগী অংশীদারবৃন্দ' ?></h3>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <?php foreach ($event['partners'] as $p): ?>
                <div style="border:1px solid var(--border); border-radius:8px; padding:10px 14px; background:var(--paper);">
                  <strong><?= e($p['partner_name']) ?></strong>
                  <?php if (!empty($p['partner_role'])): ?><div style="font-size:12px; color:var(--ink-muted);"><?= e($p['partner_role']) ?></div><?php endif; ?>
                  <?php if (!empty($p['partner_url'])): ?><a href="<?= e($p['partner_url']) ?>" target="_blank" style="font-size:12px; color:var(--gold-deep);">Visit →</a><?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($gallery)): ?>
          <div style="background:#FFF; border:1px solid var(--border); border-radius:var(--radius-md); padding:20px; margin-top:20px;">
            <h3 style="margin-bottom:12px;">🖼️ <?= $lang === 'en' ? 'Event Photo Gallery' : 'অনুষ্ঠানের ছবির গ্যালারি' ?></h3>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(170px, 1fr)); gap:12px;">
              <?php foreach ($gallery as $g): ?>
                <a href="<?= e($g['image_url']) ?>" target="_blank" style="display:block; border-radius:8px; overflow:hidden; border:1px solid var(--border);">
                  <img src="<?= e($g['image_url']) ?>" alt="<?= e(Language::field($g, 'title')) ?>" style="width:100%; height:130px; object-fit:cover; display:block;">
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Right: Registration / Ticket Card -->
      <div class="finder-card">
        <?php if ($confirmedReg): ?>
          <div style="background:var(--success-bg); border-left:4px solid var(--success); padding:16px; border-radius:8px; margin-bottom:14px;">
            <h3 style="color:var(--success);">✓ <?= $lang === 'en' ? 'You are Registered!' : 'আপনার নিবন্ধন নিশ্চিত!' ?></h3>
            <p style="font-size:14px; margin-top:6px;">Code: <strong class="font-en"><?= e($confirmedReg['registration_code']) ?></strong></p>
          </div>
          <?php if ($event['event_mode'] === 'online' && !empty($event['meet_link'])): ?>
            <a href="<?= e($event['meet_link']) ?>" target="_blank" class="btn btn-gold" style="width:100%;">🎥 <?= $lang === 'en' ? 'Join Online Event →' : 'অনলাইন অনুষ্ঠানে যুক্ত হন →' ?></a>
          <?php endif; ?>
        <?php elseif ($isPast): ?>
          <h3><?= $lang === 'en' ? 'Event Completed' : 'অনুষ্ঠানটি সমাপ্ত হয়েছে' ?></h3>
          <p style="color:var(--ink-muted); font-size:14px; margin-top:8px;"><?= $lang === 'en' ? 'Registration for this past event is closed.' : 'এই অনুষ্ঠানের নিবন্ধন বন্ধ হয়ে গেছে।' ?></p>
        <?php elseif ($isDeadlinePassed || $isFull): ?>
          <h3><?= $isFull ? ($lang === 'en' ? 'Seats Full' : 'আসন পূর্ণ') : ($lang === 'en' ? 'Registration Closed' : 'নিবন্ধন বন্ধ') ?></h3>
          <p style="color:var(--ink-muted); font-size:14px; margin-top:8px;"><?= $lang === 'en' ? 'Registration is no longer open for this event.' : 'এই অনুষ্ঠানের নিবন্ধন সময়সীমা শেষ বা আসন পূর্ণ হয়েছে।' ?></p>
        <?php else: ?>
          <h3 style="margin-bottom:6px;"><?= $lang === 'en' ? 'Register for This Event' : 'অনুষ্ঠানে নিবন্ধন করুন' ?></h3>
          <p style="font-size:13.5px; color:var(--ink-muted); margin-bottom:16px;">
            <?php if ($student): ?>
              <?= $lang === 'en' ? 'Logged in as Student' : 'শিক্ষার্থী হিসেবে লগইন' ?> (<strong class="font-en"><?= e($student['student_id']) ?></strong>) —
              Fee: <strong><?= (float)$event['student_fee'] > 0 && $event['is_paid'] ? ('₹' . format_num_lang((int)$event['student_fee'])) : 'FREE' ?></strong>
            <?php else: ?>
              <?= $lang === 'en' ? 'Single-event guest pass (or log in for student discount)' : 'গেস্ট পাস নিবন্ধন (শিক্ষার্থী ডিসকাউন্টের জন্য লগইন করুন)' ?>
            <?php endif; ?>
          </p>

          <form method="POST" action="<?= e(base_url('events/' . $event['slug'] . '/register')) ?>">
            <?= csrf_field() ?>
            <?php if (!$student): ?>
              <div class="form-group"><label class="form-label">Full Name *</label><input class="form-control" type="text" name="name" required></div>
              <div class="form-group"><label class="form-label">Email *</label><input class="form-control" type="email" name="email" required></div>
              <div class="form-group"><label class="form-label">WhatsApp / Phone *</label><input class="form-control" type="tel" name="phone" required></div>
              <div class="form-group"><label class="form-label">City</label><input class="form-control" type="text" name="city"></div>
            <?php endif; ?>

            <button type="submit" class="btn btn-gold" style="width:100%; padding:13px;">
              <?php
                $fee = $student ? (float)$event['student_fee'] : (float)$event['guest_fee'];
                echo ($event['is_paid'] && $fee > 0)
                  ? (($lang === 'en' ? 'Proceed to Pay ₹' : 'পেমেন্ট করুন ₹') . format_num_lang((int)$fee) . ' →')
                  : ($lang === 'en' ? 'Confirm Free Registration →' : 'বিনামূল্যে নিবন্ধন করুন →');
              ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
