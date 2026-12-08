<?php $lang = Language::current(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(__('register_title')) ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold: #F5A623; --gold-bright: #FFB940; --gold-deep: #D48806; --gold-soft: #FEF6E6;
      --ink: #141517; --ink-muted: #6E7582; --charcoal: #191B1F; --paper: #FBF9F5;
      --surface: #FFFFFF; --border: #E6E0D4; --danger: #C0392B; --danger-bg: #FDF0EE;
      --font-bn: 'Tiro Bangla', Georgia, serif;
      --font-en: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: var(--paper); color: var(--ink);
      font-family: <?= $lang === 'en' ? 'var(--font-en)' : 'var(--font-bn)' ?>;
      min-height: 100vh; display: flex; flex-direction: column;
    }
    .auth-topbar {
      background: var(--charcoal); color: #FFF; padding: 12px 24px;
      display: flex; justify-content: space-between; align-items: center;
      border-bottom: 2px solid var(--gold);
    }
    .auth-topbar a { color: #FFF; text-decoration: none; display: flex; align-items: center; gap: 10px; font-weight: 700; }
    .auth-topbar img { height: 38px; }
    .lang-switch { display: inline-flex; gap: 6px; font-family: var(--font-en); font-size: 12.5px; }
    .lang-switch a { padding: 4px 12px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.25); }
    .lang-switch a.active { background: var(--gold); color: var(--ink); border-color: var(--gold); }
    .reg-wrap { flex: 1; padding: 36px 16px; display: flex; justify-content: center; }
    .reg-card {
      width: 100%; max-width: 780px; background: var(--surface);
      border: 1px solid var(--border); border-radius: 22px; padding: 36px 32px;
      box-shadow: 0 24px 54px rgba(20, 21, 23, 0.08);
    }
    .reg-card h1 { font-size: 28px; margin-bottom: 6px; }
    .reg-card p.sub { font-size: 14.5px; color: var(--ink-muted); margin-bottom: 24px; }
    .alert-error { background: var(--danger-bg); color: var(--danger); border-left: 4px solid var(--danger); padding: 12px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; }
    .form-control {
      width: 100%; padding: 11px 13px; border-radius: 8px; border: 1.5px solid var(--border);
      background: var(--paper); font-family: inherit; font-size: 14.5px; outline: none;
    }
    .form-control:focus { border-color: var(--gold-deep); background: #FFF; }
    .kit-box {
      background: var(--gold-soft); border: 1px dashed var(--gold-deep); border-radius: 12px;
      padding: 18px; margin: 16px 0 22px;
    }
    .btn-gold {
      width: 100%; padding: 14px; border-radius: 8px; border: 1.5px solid var(--gold-deep);
      background: var(--gold); color: var(--ink); font-family: inherit; font-size: 16px;
      font-weight: 700; cursor: pointer; box-shadow: 0 4px 14px rgba(245, 166, 35, 0.35);
    }
    .btn-gold:hover { background: var(--gold-bright); }
    .auth-footer { text-align: center; margin-top: 20px; font-size: 14px; color: var(--ink-muted); }
    .auth-footer a { color: var(--gold-deep); font-weight: 700; text-decoration: none; }
    @media (max-width: 680px) {
      .grid-2 { grid-template-columns: 1fr; gap: 0; }
      .reg-card { padding: 24px 18px; border-radius: 16px; }
    }
  </style>
</head>
<body>
  <div class="auth-topbar">
    <a href="<?= e(base_url()) ?>">
      <img src="<?= e(base_url('public/images/logo.png')) ?>" alt="Kabyankur">
      <span><?= e(__('app_name')) ?></span>
    </a>
    <div class="lang-switch">
      <a href="<?= e(base_url('lang/bn')) ?>" class="<?= $lang === 'bn' ? 'active' : '' ?>">বাংলা</a>
      <a href="<?= e(base_url('lang/en')) ?>" class="<?= $lang === 'en' ? 'active' : '' ?>">English</a>
    </div>
  </div>

  <main class="reg-wrap">
    <div class="reg-card">
      <h1><?= e(__('register_title')) ?></h1>
      <p class="sub"><?= e(__('register_subtitle')) ?></p>

      <?php if ($flash && $flash['type'] === 'error'): ?>
        <div class="alert-error"><?= e($flash['message']) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= e(base_url('register')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('full_name_bn')) ?> *</label>
            <input class="form-control" type="text" name="name_bn" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('full_name_en')) ?> *</label>
            <input class="form-control" type="text" name="name_en" required>
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('email')) ?> *</label>
            <input class="form-control" type="email" name="email" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('password')) ?> *</label>
            <input class="form-control" type="password" name="password" minlength="6" required>
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('guardian_name')) ?> *</label>
            <input class="form-control" type="text" name="guardian_name" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('dob')) ?></label>
            <input class="form-control" type="date" name="dob">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('whatsapp')) ?> *</label>
            <input class="form-control" type="tel" name="phone_whatsapp" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('photo')) ?></label>
            <input class="form-control" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('hometown_city')) ?></label>
            <input class="form-control" type="text" name="hometown_city">
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('hometown_district')) ?></label>
            <input class="form-control" type="text" name="hometown_district">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('hometown_state')) ?></label>
            <input class="form-control" type="text" name="hometown_state">
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('hometown_country')) ?></label>
            <input class="form-control" type="text" name="hometown_country" value="India">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label"><?= e(__('address')) ?></label>
          <textarea class="form-control" name="address" rows="2"></textarea>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label"><?= e(__('select_course')) ?> *</label>
            <select class="form-control" name="course_id" required>
              <?php foreach ($courses as $c): ?>
                <option value="<?= (int)$c['id'] ?>">
                  <?= e(Language::field($c, 'title')) ?> (₹<?= format_num_lang((int)$c['monthly_fee']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('class_type')) ?></label>
            <select class="form-control" name="class_type">
              <option value="group"><?= e(__('group_batch')) ?></option>
              <option value="personal"><?= e(__('personal_1on1')) ?></option>
            </select>
          </div>
        </div>

        <div class="kit-box">
          <div class="grid-2">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label"><?= e(__('tshirt_size')) ?></label>
              <select class="form-control" name="tshirt_size">
                <option value="S">S</option>
                <option value="M" selected>M</option>
                <option value="L">L</option>
                <option value="XL">XL</option>
                <option value="XXL">XXL</option>
              </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label"><?= e(__('uttoriyo_size')) ?></label>
              <select class="form-control" name="uttoriyo_size">
                <option value="Standard">Standard</option>
                <option value="Junior">Junior</option>
              </select>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-gold"><?= e(__('submit_register')) ?></button>
      </form>

      <div class="auth-footer">
        <?= e(__('have_account')) ?> <a href="<?= e(base_url('login')) ?>"><?= e(__('student_login')) ?> →</a>
      </div>
    </div>
  </main>
</body>
</html>
