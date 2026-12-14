<?php $lang = Language::current(); ?>

<div class="p-card">
  <h2 style="margin-bottom:14px;">🖼️ <?= $lang === 'en' ? 'Upload Event-Wise Gallery Photos' : 'অনুষ্ঠানভিত্তিক গ্যালারি ছবি আপলোড' ?></h2>
  <form method="POST" action="<?= e(base_url('admin/gallery/create')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="p-grid-3">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Link to Event (Optional)' : 'অনুষ্ঠান নির্বাচন করুন (ঐচ্ছিক)' ?></label>
        <select name="event_id" class="form-control">
          <option value="">— <?= $lang === 'en' ? 'General Academy Gallery' : 'সাধারণ একাডেমি গ্যালারি' ?> —</option>
          <?php foreach ($events as $ev): ?>
            <option value="<?= (int)$ev['id'] ?>"><?= e(Language::field($ev, 'title')) ?> (<?= e(substr($ev['start_datetime'], 0, 10)) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Caption (Bangla)' : 'ক্যাপশন (বাংলা)' ?></label>
        <input type="text" name="title_bn" class="form-control" placeholder="যেমন: মঞ্চে আবৃত্তি পরিবেশনা">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Caption (English)' : 'ক্যাপশন (ইংরেজি)' ?></label>
        <input type="text" name="title_en" class="form-control" placeholder="e.g. Stage Recital Performance">
      </div>
    </div>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Upload Photos (Multiple JPG/PNG/WebP allowed)' : 'ছবি আপলোড করুন (একাধিক JPG/PNG/WebP)' ?></label>
        <input type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Or External Image URL' : 'অথবা ছবির লিংক দিন' ?></label>
        <input type="url" name="image_url" class="form-control" placeholder="https://...">
      </div>
    </div>
    <button type="submit" class="btn btn-gold">📤 <?= $lang === 'en' ? 'Add to Gallery' : 'গ্যালারিতে যুক্ত করুন' ?></button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Uploaded Gallery Photos' : 'আপলোড করা গ্যালারি ছবি' ?> (<?= count($photos) ?>)</h3>
  <?php if (empty($photos)): ?>
    <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No gallery photos yet.' : 'এখনো কোনো ছবি নেই।' ?></p>
  <?php else: ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:16px;">
      <?php foreach ($photos as $ph): ?>
        <div style="border:1px solid var(--border); border-radius:12px; overflow:hidden; background:var(--paper);">
          <img src="<?= e($ph['image_url']) ?>" alt="" style="width:100%; height:160px; object-fit:cover;">
          <div style="padding:12px;">
            <div style="font-size:12px; color:var(--gold-deep); font-weight:700; margin-bottom:4px;">
              <?= !empty($ph['event_title_bn']) ? e(Language::field($ph, 'event_title')) : ($lang === 'en' ? 'General Gallery' : 'সাধারণ গ্যালারি') ?>
            </div>
            <div style="font-size:13.5px; font-weight:600; margin-bottom:10px;"><?= e(Language::field($ph, 'title') ?: '—') ?></div>
            <a href="<?= e(base_url('admin/gallery/delete/' . $ph['id'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px; color:var(--danger); border-color:var(--danger);">
              <?= $lang === 'en' ? 'Delete' : 'মুছুন' ?>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
