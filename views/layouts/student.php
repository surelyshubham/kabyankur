<?php $lang = Language::current(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Student Portal') ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('css/portal.css')) ?>">
</head>
<body class="<?= $lang === 'en' ? 'lang-en' : '' ?>">

  <aside class="portal-sidebar" id="portal-sidebar">
    <a href="<?= e(base_url('student/dashboard')) ?>" class="sidebar-brand">
      <img src="<?= e(base_url('images/logo.png')) ?>" alt="Kabyankur">
      <div>
        <strong style="display:block; font-size:15px;"><?= $lang === 'en' ? 'Student Portal' : 'স্টুডেন্ট পোর্টাল' ?></strong>
        <?php if (!empty($student['student_id'])): ?>
          <small style="color:var(--gold);" class="font-en"><?= e($student['student_id']) ?></small>
        <?php endif; ?>
      </div>
    </a>
    <nav class="sidebar-nav">
      <a href="<?= e(base_url('student/dashboard')) ?>" class="sidebar-link">🏠 <?= $lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড' ?></a>
      <a href="<?= e(base_url('student/announcements')) ?>" class="sidebar-link">📢 <?= $lang === 'en' ? 'Announcements & Meet' : 'নোটিশ ও ক্লাস লিংক' ?></a>
      <a href="<?= e(base_url('student/reschedule')) ?>" class="sidebar-link">🔄 <?= $lang === 'en' ? '1-on-1 Reschedule' : 'রিশিডিউল আবেদন' ?></a>
      <a href="<?= e(base_url('student/library')) ?>" class="sidebar-link">📚 <?= $lang === 'en' ? 'Digital Library' : 'ডিজিটাল লাইব্রেরি' ?></a>
      <a href="<?= e(base_url('student/tongue-twisters')) ?>" class="sidebar-link">🗣️ <?= $lang === 'en' ? 'Tongue Twisters' : 'জিভের ব্যায়াম' ?></a>
      <a href="<?= e(base_url('student/vacations')) ?>" class="sidebar-link">🌴 <?= $lang === 'en' ? 'Holiday Calendar' : 'ছুটির তালিকা' ?></a>
      <a href="<?= e(base_url('student/fees')) ?>" class="sidebar-link">💳 <?= $lang === 'en' ? 'Fees & Invoices' : 'ফি ও রসিদ' ?></a>
      <a href="<?= e(base_url('student/exams')) ?>" class="sidebar-link">📝 <?= $lang === 'en' ? 'Exam Forms' : 'পরীক্ষার ফর্ম' ?></a>
      <a href="<?= e(base_url('student/results')) ?>" class="sidebar-link">📊 <?= $lang === 'en' ? 'Results' : 'পরীক্ষার ফলাফল' ?></a>
      <a href="<?= e(base_url('student/certificates')) ?>" class="sidebar-link">🏆 <?= $lang === 'en' ? 'Certificates Vault' : 'সার্টিফিকেট' ?></a>
      <a href="<?= e(base_url('student/merchandise')) ?>" class="sidebar-link">🛍️ <?= $lang === 'en' ? 'Merchandise' : 'মার্চেন্ডাইজ' ?></a>
      <a href="<?= e(base_url('student/profile')) ?>" class="sidebar-link">👤 <?= $lang === 'en' ? 'Profile & Support' : 'প্রোফাইল ও সহায়তা' ?></a>
      <a href="<?= e(base_url('logout')) ?>" class="sidebar-link" style="margin-top:auto; color:#FCA5A5;">🚪 <?= e(__('logout')) ?></a>
    </nav>
  </aside>

  <div class="portal-main">
    <header class="portal-topbar">
      <div style="display:flex; align-items:center; gap:12px;">
        <button class="mobile-sidebar-btn" onclick="togglePortalSidebar()">☰</button>
        <strong><?= e($pageTitle ?? '') ?></strong>
      </div>
      <div style="display:flex; align-items:center; gap:10px;" class="font-en">
        <a href="<?= e(base_url('lang/bn')) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">বাংলা</a>
        <a href="<?= e(base_url('lang/en')) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">EN</a>
      </div>
    </header>

    <main class="portal-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <?= $content ?>
    </main>
  </div>

  <script src="<?= e(base_url('js/portal.js')) ?>"></script>
</body>
</html>
