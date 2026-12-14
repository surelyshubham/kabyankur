<?php $lang = Language::current(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <style>
    :root { --gold: #F5A623; --gold-deep: #D48806; --ink: #141517; --ink-muted: #6E7582; --charcoal: #191B1F; --paper: #FBF9F5; --surface: #FFFFFF; --border: #E6E0D4; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--paper); color: var(--ink); font-family: <?= $lang === 'en' ? "'Plus Jakarta Sans', sans-serif" : "'Tiro Bangla', Georgia, serif" ?>; min-height: 100vh; display: flex; flex-direction: column; }
    .topbar { background: var(--charcoal); color: #FFF; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--gold); }
    .topbar a { color: #FFF; text-decoration: none; display: flex; align-items: center; gap: 10px; font-weight: 700; }
    .topbar img { height: 38px; }
    .wrap { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 16px; }
    .card { width: 100%; max-width: 520px; background: var(--surface); border: 1px solid var(--border); border-radius: 20px; padding: 34px 28px; box-shadow: 0 20px 44px rgba(20,21,23,0.08); }
    .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; background: #EAF7EE; color: #1E7E34; border-left: 4px solid #1E7E34; }
    .alert-error { background: #FDF0EE; color: #C0392B; border-left-color: #C0392B; }
    .form-control { width: 100%; padding: 11px 13px; border-radius: 8px; border: 1.5px solid var(--border); background: var(--paper); margin: 8px 0 14px; font-family: inherit; }
    .btn-gold { width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid var(--gold-deep); background: var(--gold); color: var(--ink); font-weight: 700; cursor: pointer; font-family: inherit; }
  </style>
</head>
<body>
  <div class="topbar">
    <a href="<?= e(base_url()) ?>"><img src="<?= e(base_url('images/logo.png')) ?>" alt="Kabyankur"><span><?= e(__('app_name')) ?></span></a>
  </div>
  <main class="wrap">
    <div class="card">
      <h1 style="font-size:24px; margin-bottom:8px;">📧 <?= $lang === 'en' ? 'Verify Your Email & Await Approval' : 'ইমেইল যাচাই ও অ্যাডমিন অনুমোদন' ?></h1>
      <p style="color:var(--ink-muted); font-size:14.5px; line-height:1.7; margin-bottom:18px;">
        <?= $lang === 'en'
          ? 'We sent a verification link to your email address. You can log in once you verify your email AND our Tutor Admin approves your account.'
          : 'আপনার ইমেইলে একটি ভেরিফিকেশন লিংক পাঠানো হয়েছে। ইমেইল যাচাই এবং অ্যাডমিন অনুমোদন—উভয়টি সম্পন্ন হলেই আপনি লগইন করতে পারবেন।' ?>
      </p>
      <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'error' ? 'alert-error' : '' ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <form method="POST" action="<?= e(base_url('verify-resend')) ?>">
        <?= csrf_field() ?>
        <label style="font-size:13px; font-weight:600;"><?= $lang === 'en' ? 'Resend Verification Email' : 'পুনরায় ভেরিফিকেশন ইমেইল পাঠান' ?></label>
        <input type="email" name="email" class="form-control" value="<?= e($pendingEmail ?? '') ?>" placeholder="you@example.com" required>
        <button type="submit" class="btn-gold"><?= $lang === 'en' ? 'Resend Verification Link' : 'ভেরিফিকেশন লিংক পাঠান' ?></button>
      </form>
      <div style="text-align:center; margin-top:16px; font-size:14px;">
        <a href="<?= e(base_url('login')) ?>" style="color:var(--gold-deep); font-weight:700; text-decoration:none;"><?= e(__('student_login')) ?> →</a>
      </div>
    </div>
  </main>
</body>
</html>
