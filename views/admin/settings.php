<?php $lang = Language::current(); ?>
<div class="p-card" style="max-width:900px;">
  <h2 style="margin-bottom:6px;">⚙️ <?= $lang === 'en' ? 'Academy System Settings' : 'অ্যাকাডেমি সিস্টেম সেটিংস' ?></h2>
  <p style="color:var(--ink-muted); font-size:13.5px; margin-bottom:20px;">
    <?= $lang === 'en'
      ? 'Configure contact details, class duration, fee rules, Cashfree payment keys, Google Calendar OAuth, and SMTP settings.'
      : 'যোগাযোগের তথ্য, ক্লাসের সময়সীমা, ফি নিয়মাবলী, Cashfree পেমেন্ট কী, গুগল ক্যালেন্ডার ও SMTP সেটিংস এখান থেকে পরিবর্তন করুন।' ?>
  </p>

  <form method="POST" action="<?= e(base_url('admin/settings')) ?>">
    <?= csrf_field() ?>

    <h3 style="margin:14px 0 10px; font-size:16px;">🏫 <?= $lang === 'en' ? 'School & Contact Info' : 'স্কুল ও যোগাযোগের তথ্য' ?></h3>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Contact / Admin Alert Email' : 'যোগাযোগ / অ্যাডমিন ইমেইল' ?></label>
        <input type="email" name="contact_email" class="form-control" value="<?= e($s['contact_email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Official WhatsApp Number' : 'অফিসিয়াল হোয়াটসঅ্যাপ নম্বর' ?></label>
        <input type="text" name="whatsapp_number" class="form-control" value="<?= e($s['whatsapp_number'] ?? '') ?>">
      </div>
    </div>

    <h3 style="margin:18px 0 10px; font-size:16px;">⏱️ <?= $lang === 'en' ? 'Schedule & Fee Policy' : 'সময়সূচি ও ফি নীতিমালা' ?></h3>
    <div class="p-grid-3">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Personal Slot Duration (Min)' : 'পার্সোনাল ক্লাস সময়কাল (মিনিট)' ?></label>
        <input type="number" name="personal_slot_duration_minutes" min="15" max="120" class="form-control" value="<?= e($s['personal_slot_duration_minutes'] ?? '30') ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Registration Fee (₹)' : 'রেজিস্ট্রেশন ফি (₹)' ?></label>
        <input type="number" name="registration_fee" min="0" step="10" class="form-control" value="<?= e($s['registration_fee'] ?? '500') ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Monthly Fee Gate Day' : 'মাসিক ফি গেট তারিখ' ?></label>
        <input type="number" name="fee_gate_day" min="1" max="28" class="form-control" value="<?= e($s['fee_gate_day'] ?? '15') ?>">
      </div>
    </div>

    <h3 style="margin:18px 0 10px; font-size:16px;">💳 <?= $lang === 'en' ? 'Cashfree Payment Gateway' : 'Cashfree পেমেন্ট গেটওয়ে' ?></h3>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label">Environment</label>
        <select name="cashfree_env" class="form-control">
          <option value="sandbox" <?= ($s['cashfree_env'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' ?>>Sandbox (Testing)</option>
          <option value="production" <?= ($s['cashfree_env'] ?? '') === 'production' ? 'selected' : '' ?>>Production (Live)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Cashfree App ID</label>
        <input type="text" name="cashfree_app_id" class="form-control font-en" value="<?= e($s['cashfree_app_id'] ?? '') ?>" placeholder="TEST... or live App ID">
      </div>
      <div class="form-group">
        <label class="form-label">Cashfree Secret Key</label>
        <input type="password" name="cashfree_secret_key" class="form-control font-en" value="<?= e($s['cashfree_secret_key'] ?? '') ?>" placeholder="Leave blank or paste key">
      </div>
      <div class="form-group">
        <label class="form-label">Cashfree Webhook Secret</label>
        <input type="password" name="cashfree_webhook_secret" class="form-control font-en" value="<?= e($s['cashfree_webhook_secret'] ?? '') ?>">
      </div>
    </div>

    <h3 style="margin:18px 0 10px; font-size:16px;">📅 <?= $lang === 'en' ? 'Google Calendar OAuth2' : 'গুগল ক্যালেন্ডার OAuth2' ?></h3>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label">Google Client ID</label>
        <input type="text" name="google_client_id" class="form-control font-en" value="<?= e($s['google_client_id'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Google Client Secret</label>
        <input type="password" name="google_client_secret" class="form-control font-en" value="<?= e($s['google_client_secret'] ?? '') ?>">
      </div>
    </div>

    <h3 style="margin:18px 0 10px; font-size:16px;">📧 <?= $lang === 'en' ? 'SMTP Email Settings' : 'SMTP ইমেইল সেটিংস' ?></h3>
    <div class="p-grid-2">
      <div class="form-group">
        <label class="form-label">SMTP Host</label>
        <input type="text" name="smtp_host" class="form-control font-en" value="<?= e($s['smtp_host'] ?? '') ?>" placeholder="mail.kabyankur.in">
      </div>
      <div class="form-group">
        <label class="form-label">SMTP Port</label>
        <input type="number" name="smtp_port" class="form-control font-en" value="<?= e($s['smtp_port'] ?? '587') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">SMTP Username</label>
        <input type="text" name="smtp_user" class="form-control font-en" value="<?= e($s['smtp_user'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">SMTP Password</label>
        <input type="password" name="smtp_pass" class="form-control font-en" value="<?= e($s['smtp_pass'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">From Email</label>
        <input type="email" name="smtp_from_email" class="form-control font-en" value="<?= e($s['smtp_from_email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">From Name</label>
        <input type="text" name="smtp_from_name" class="form-control" value="<?= e($s['smtp_from_name'] ?? 'Kabyankur Recitation Academy') ?>">
      </div>
    </div>

    <button type="submit" class="btn btn-gold" style="margin-top:10px;">💾 <?= $lang === 'en' ? 'Save All Settings' : 'সকল সেটিংস সংরক্ষণ করুন' ?></button>
  </form>
</div>
