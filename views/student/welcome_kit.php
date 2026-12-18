<?php $lang = Language::current(); ?>
<div class="p-card" style="max-width:680px;">
  <h3 style="margin-bottom:10px;">🎁 <?= $lang === 'en' ? 'Complimentary Student Welcome Kit (T-Shirt & Uttoriyo)' : 'বিনামূল্যে স্টুডেন্ট ওয়েলকাম কিট (টি-শার্ট ও উত্তরীয়)' ?></h3>
  <?php if ($kit): ?>
    <p style="margin-bottom:16px;">
      <strong><?= $lang === 'en' ? 'Dispatch Status:' : 'ডেলিভারি অবস্থা:' ?></strong>
      <span class="badge badge-<?= $kit['status'] === 'delivered' ? 'success' : ($kit['status'] === 'dispatched' ? 'info' : 'warning') ?>"><?= strtoupper(e($kit['status'])) ?></span>
      <?php if (!empty($kit['tracking_number']) || !empty($kit['tracking_url'])): ?>
        &nbsp;| <strong>Tracking:</strong> <?= e($kit['courier_name'] ?? '') ?> <?= !empty($kit['tracking_number']) ? '(' . e($kit['tracking_number']) . ')' : '' ?>
        <?php if (!empty($kit['tracking_url'])): ?>
          &nbsp;<a href="<?= e($kit['tracking_url']) ?>" target="_blank" rel="noopener" class="btn btn-gold" style="padding:4px 12px; font-size:12px; text-decoration:none; display:inline-block;">🚚 Track Package ↗</a>
        <?php endif; ?>
      <?php endif; ?>
    </p>
    <form method="POST" action="<?= e(base_url('student/welcome-kit')) ?>">
      <?= csrf_field() ?>
      <div class="p-grid-2">
        <div class="form-group">
          <label class="form-label"><?= e(__('tshirt_size')) ?></label>
          <select class="form-control" name="tshirt_size">
            <?php foreach (['XS','S','M','L','XL','XXL'] as $sz): ?>
              <option value="<?= $sz ?>" <?= $kit['tshirt_size'] === $sz ? 'selected' : '' ?>><?= $sz ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('uttoriyo_size')) ?></label>
          <select class="form-control" name="uttoriyo_size">
            <option value="Standard" <?= $kit['uttoriyo_size'] === 'Standard' ? 'selected' : '' ?>>Standard</option>
            <option value="Junior" <?= $kit['uttoriyo_size'] === 'Junior' ? 'selected' : '' ?>>Junior</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Update Sizes' : 'সাইজ সংরক্ষণ করুন' ?></button>
    </form>
  <?php endif; ?>
</div>
