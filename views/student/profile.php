<?php $lang = Language::current(); ?>
<div class="p-card" style="max-width:760px;">
  <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px; flex-wrap:wrap;">
    <?php if (!empty($student['photo_url'])): ?>
      <img src="<?= e(base_url($student['photo_url'])) ?>" alt="Photo" style="width:72px; height:72px; border-radius:50%; object-fit:cover; border:2px solid var(--gold);">
    <?php endif; ?>
    <div>
      <h2><?= e(Language::field($student, 'name')) ?></h2>
      <span class="badge badge-info font-en"><?= e($student['student_id']) ?></span>
    </div>
  </div>

  <form method="POST" action="<?= e(base_url('student/profile')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label"><?= e(__('whatsapp')) ?></label>
        <input class="form-control" type="tel" name="phone_whatsapp" value="<?= e($student['phone_whatsapp']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('hometown_city')) ?></label>
        <input class="form-control" type="text" name="hometown_city" value="<?= e($student['hometown_city']) ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label"><?= e(__('address')) ?></label>
      <textarea class="form-control" name="address" rows="2"><?= e($student['address']) ?></textarea>
    </div>

    <div style="background:var(--paper); border:1px solid var(--border); padding:16px; border-radius:10px; margin:18px 0;">
      <strong style="display:block; margin-bottom:6px;">🔒 <?= $lang === 'en' ? 'Certificate-Critical Fields (Requires Tutor Approval)' : 'সার্টিফিকেটের জন্য সংরক্ষিত তথ্য (অ্যাডমিন অনুমোদন সাপেক্ষ)' ?></strong>
      <p style="font-size:13px; color:var(--ink-muted); margin-bottom:12px;"><?= $lang === 'en' ? 'Leave blank unless requesting a legal name or guardian correction.' : 'পরিবর্তন প্রয়োজন না হলে খালি রাখুন।' ?></p>
      <div class="p-grid-3">
        <div class="form-group"><label class="form-label">Name (Bangla)</label><input class="form-control" type="text" name="req_name_bn" placeholder="<?= e($student['name_bn']) ?>"></div>
        <div class="form-group"><label class="form-label">Name (English)</label><input class="form-control" type="text" name="req_name_en" placeholder="<?= e($student['name_en']) ?>"></div>
        <div class="form-group"><label class="form-label">Guardian Name</label><input class="form-control" type="text" name="req_guardian_name" placeholder="<?= e($student['guardian_name_en']) ?>"></div>
      </div>
    </div>

    <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Save Changes' : 'তথ্য সংরক্ষণ করুন' ?></button>
  </form>
</div>
