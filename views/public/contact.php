<?php $lang = Language::current(); $flash = get_flash(); ?>
<section class="section">
  <div class="container" style="max-width: 760px;">
    <div class="section-head">
      <span class="eyebrow-tag"><?= e(__('contact')) ?></span>
      <h1 class="section-title"><?= $lang === 'en' ? 'Pre-Enrollment Inquiry & Alternate Slot Request' : 'ভর্তি সংক্রান্ত জিজ্ঞাসা ও বিকল্প স্লট আবেদন' ?></h1>
      <p class="section-desc">
        <strong>Legal Business Name:</strong> Kabyankur Recitation Academy<br>
        📞 WhatsApp: <strong><?= e($whatsapp) ?></strong> &nbsp;|&nbsp; ✉️ <?= e($contactEmail) ?>
      </p>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="surface-card">
      <form method="POST" action="<?= e(base_url('contact')) ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Your Name *' : 'আপনার নাম *' ?></label>
          <input class="form-control" type="text" name="name" required>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('email')) ?> *</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('whatsapp')) ?> *</label>
          <input class="form-control" type="tel" name="phone" required>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Inquiry Type' : 'বিষয়বস্তু' ?></label>
          <select class="form-select" name="category">
            <option value="inquiry"><?= $lang === 'en' ? 'General Admission Inquiry' : 'সাধারণ ভর্তি সংক্রান্ত প্রশ্ন' ?></option>
            <option value="slot_request"><?= $lang === 'en' ? 'Request Alternate Class Timing' : 'বিকল্প ক্লাস সময়ের আবেদন' ?></option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Subject *' : 'বিষয় *' ?></label>
          <input class="form-control" type="text" name="subject" required>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Message / Preferred Timings *' : 'বিস্তারিত বার্তা / পছন্দের সময় *' ?></label>
          <textarea class="form-control" name="message" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-gold" style="width: 100%; padding: 14px;">
          <?= $lang === 'en' ? 'Send Inquiry →' : 'বার্তা পাঠান →' ?>
        </button>
      </form>
    </div>
  </div>
</section>
