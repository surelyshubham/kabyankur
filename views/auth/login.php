<?php $lang = Language::current(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(__('login_title')) ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold: #F5A623; --gold-bright: #FFB940; --gold-deep: #D48806; --gold-soft: #FEF6E6;
      --ink: #141517; --ink-muted: #6E7582; --charcoal: #191B1F; --paper: #FBF9F5;
      --surface: #FFFFFF; --border: #E6E0D4; --danger: #C0392B; --danger-bg: #FDF0EE;
      --success: #1F8A4C; --success-bg: #EAF8EF;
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
    .auth-wrap { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 16px; }
    .auth-card {
      width: 100%; max-width: 440px; background: var(--surface);
      border: 1px solid var(--border); border-radius: 22px; padding: 36px 32px;
      box-shadow: 0 24px 54px rgba(20, 21, 23, 0.08);
    }
    .auth-card h1 { font-size: 28px; margin-bottom: 8px; }
    .auth-card p.sub { font-size: 14.5px; color: var(--ink-muted); margin-bottom: 24px; }
    .alert { padding: 12px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 18px; }
    .alert-error { background: var(--danger-bg); color: var(--danger); border-left: 4px solid var(--danger); }
    .alert-success { background: var(--success-bg); color: var(--success); border-left: 4px solid var(--success); }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; }
    .form-control {
      width: 100%; padding: 12px 14px; border-radius: 8px; border: 1.5px solid var(--border);
      background: var(--paper); font-family: inherit; font-size: 15px; outline: none;
    }
    .form-control:focus { border-color: var(--gold-deep); background: #FFF; }
    .btn-gold {
      width: 100%; padding: 13px; border-radius: 8px; border: 1.5px solid var(--gold-deep);
      background: var(--gold); color: var(--ink); font-family: inherit; font-size: 16px;
      font-weight: 700; cursor: pointer; box-shadow: 0 4px 14px rgba(245, 166, 35, 0.35);
    }
    .btn-gold:hover { background: var(--gold-bright); }
    .auth-footer { text-align: center; margin-top: 20px; font-size: 14px; color: var(--ink-muted); }
    .auth-footer a { color: var(--gold-deep); font-weight: 700; text-decoration: none; }
    @media (max-width: 480px) { .auth-card { padding: 26px 20px; border-radius: 16px; } }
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

  <main class="auth-wrap">
    <div class="auth-card">
      <h1><?= e(__('login_title')) ?></h1>
      <p class="sub"><?= e(__('login_subtitle')) ?></p>

      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= e(base_url('login')) ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label" for="email"><?= e(__('email')) ?></label>
          <input class="form-control" type="email" id="email" name="email" required autocomplete="email">
        </div>
        <div class="form-group">
          <label class="form-label" for="password"><?= e(__('password')) ?></label>
          <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn-gold"><?= e(__('submit_login')) ?></button>
      </form>

      <div class="auth-footer">
        <?= e(__('no_account')) ?> <a href="<?= e(base_url('register')) ?>"><?= e(__('enroll_now')) ?> →</a>
      </div>
    </div>
  </main>
</body>
</html>
