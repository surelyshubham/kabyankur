<?php $lang = Language::current(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin Panel') ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('css/portal.css')) ?>">
</head>
<body class="<?= $lang === 'en' ? 'lang-en' : '' ?>">

  <aside class="portal-sidebar" id="portal-sidebar">
    <a href="<?= e(base_url('admin/dashboard')) ?>" class="sidebar-brand">
      <img src="<?= e(base_url('images/logo.png')) ?>" alt="Kabyankur">
      <strong><?= $lang === 'en' ? 'Tutor Admin' : 'টিউটর অ্যাডমিন' ?></strong>
    </a>
    <nav class="sidebar-nav">
      <a href="<?= e(base_url('admin/dashboard')) ?>" class="sidebar-link">📊 <?= $lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড' ?></a>
      <a href="<?= e(base_url('admin/students')) ?>" class="sidebar-link">👥 <?= $lang === 'en' ? 'Students' : 'শিক্ষার্থী তালিকা' ?></a>
      <a href="<?= e(base_url('admin/batches')) ?>" class="sidebar-link">📅 <?= $lang === 'en' ? 'Batches & Calendar' : 'ব্যাচ ও ক্যালেন্ডার' ?></a>
      <a href="<?= e(base_url('admin/schedule')) ?>" class="sidebar-link">🔄 <?= $lang === 'en' ? 'Reschedules & Offs' : 'রিশিডিউল ও ছুটি' ?></a>
      <a href="<?= e(base_url('admin/announcements')) ?>" class="sidebar-link">📢 <?= $lang === 'en' ? 'Announcements & Meet' : 'নোটিশ ও মিট লিংক' ?></a>
      <a href="<?= e(base_url('admin/library')) ?>" class="sidebar-link">📚 <?= $lang === 'en' ? 'Digital Library' : 'ডিজিটাল লাইব্রেরি' ?></a>
      <a href="<?= e(base_url('admin/tongue-twisters')) ?>" class="sidebar-link">🗣️ <?= $lang === 'en' ? 'Tongue Twisters' : 'টাং টুইস্টার' ?></a>
      <a href="<?= e(base_url('admin/fees')) ?>" class="sidebar-link">💳 <?= $lang === 'en' ? 'Fee Tracker' : 'ফি ও রসিদ' ?></a>
      <a href="<?= e(base_url('admin/exams')) ?>" class="sidebar-link">📝 <?= $lang === 'en' ? 'Exams & Results' : 'পরীক্ষা ও ফলাফল' ?></a>
      <a href="<?= e(base_url('admin/events')) ?>" class="sidebar-link">🎉 <?= $lang === 'en' ? 'Events' : 'অনুষ্ঠানসমূহ' ?></a>
      <a href="<?= e(base_url('admin/gallery')) ?>" class="sidebar-link">🖼️ <?= $lang === 'en' ? 'Gallery' : 'গ্যালারি' ?></a>
      <a href="<?= e(base_url('admin/certificates')) ?>" class="sidebar-link">🏆 <?= $lang === 'en' ? 'Certificates' : 'সার্টিফিকেট' ?></a>
      <a href="<?= e(base_url('admin/merchandise')) ?>" class="sidebar-link">🛍️ <?= $lang === 'en' ? 'Merchandise' : 'মার্চেন্ডাইজ' ?></a>
      <a href="<?= e(base_url('admin/support')) ?>" class="sidebar-link">💬 <?= $lang === 'en' ? 'Support Inbox' : 'সাপোর্ট ইনবক্স' ?></a>
      <a href="<?= e(base_url('admin/cms')) ?>" class="sidebar-link">✏️ <?= $lang === 'en' ? 'Website CMS' : 'ওয়েবসাইট CMS' ?></a>
      <a href="<?= e(base_url('admin/settings')) ?>" class="sidebar-link">⚙️ <?= $lang === 'en' ? 'Settings' : 'সেটিংস' ?></a>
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
