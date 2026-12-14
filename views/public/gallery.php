<?php $lang = Language::current(); ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'Moments & Performances' : 'অনুষ্ঠানের মুহূর্তসমূহ' ?></span>
      <h1 class="section-title"><?= $lang === 'en' ? 'Kabyankur Event Gallery' : 'কাব্যাঙ্কুর অনুষ্ঠান গ্যালারি' ?></h1>
      <p class="section-desc">
        <?= $lang === 'en' ? 'Browse event-wise photos from our recitals, annual programs, and workshops.' : 'আমাদের আবৃত্তি সন্ধ্যা, বার্ষিক অনুষ্ঠান ও কর্মশালার অনুষ্ঠানভিত্তিক ছবির সংগ্রহ।' ?>
      </p>
    </div>

    <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap; margin-bottom:32px;">
      <a href="<?= e(base_url('gallery')) ?>" class="btn <?= empty($selectedEventId) ? 'btn-gold' : 'btn-outline' ?>" style="padding:7px 16px; font-size:13.5px;">
        <?= $lang === 'en' ? 'All Events' : 'সকল অনুষ্ঠান' ?>
      </a>
      <?php foreach ($eventAlbums as $ev): ?>
        <a href="<?= e(base_url('gallery?event=' . (int)$ev['id'])) ?>" class="btn <?= (int)$selectedEventId === (int)$ev['id'] ? 'btn-gold' : 'btn-outline' ?>" style="padding:7px 16px; font-size:13.5px;">
          <?= e(Language::field($ev, 'title')) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($photos)): ?>
      <div style="text-align:center; padding:48px 20px; background:var(--surface); border:1px solid var(--border); border-radius:16px; color:var(--ink-muted);">
        <?= $lang === 'en' ? 'No gallery photos uploaded yet. Check back soon!' : 'এখনও কোনো গ্যালারি ছবি যুক্ত করা হয়নি।' ?>
      </div>
    <?php else: ?>
      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:20px;">
        <?php foreach ($photos as $ph): ?>
          <div style="background:var(--surface); border:1px solid var(--border); border-radius:14px; overflow:hidden; box-shadow:0 8px 20px rgba(20,21,23,0.04);">
            <a href="<?= e($ph['image_url']) ?>" target="_blank" style="display:block;">
              <img src="<?= e($ph['image_url']) ?>" alt="<?= e(Language::field($ph, 'title')) ?>" style="width:100%; height:220px; object-fit:cover; display:block;">
            </a>
            <div style="padding:14px;">
              <?php if (!empty($ph['event_title_bn']) || !empty($ph['event_title_en'])): ?>
                <a href="<?= e(base_url('events/' . $ph['event_slug'])) ?>" style="font-size:12px; color:var(--gold-deep); font-weight:700; text-decoration:none; display:block; margin-bottom:4px;">
                  🎉 <?= e(Language::field($ph, 'event_title')) ?>
                </a>
              <?php endif; ?>
              <?php $cap = Language::field($ph, 'title'); if ($cap): ?>
                <div style="font-size:14.5px; font-weight:600; color:var(--ink);"><?= e($cap) ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
