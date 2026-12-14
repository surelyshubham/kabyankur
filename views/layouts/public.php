<?php $lang = Language::current(); $whatsappNum = $whatsapp ?? '+91 98765 43210'; ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? __('app_name')) ?> | <?= e(__('app_name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('css/style.css')) ?>">
</head>
<body class="<?= $lang === 'en' ? 'lang-en' : '' ?>">

  <div class="utility-bar">
    <div class="container utility-inner">
      <div class="utility-left">
        <span class="utility-badge">GLOBAL ONLINE ACADEMY</span>
        <span><?= $lang === 'en' ? 'Live Bengali Recitation Classes Across India, Bangladesh & Global Diaspora' : 'ভারত, বাংলাদেশ ও প্রবাসী বাঙালি শিক্ষার্থীদের জন্য লাইভ আবৃত্তি শিক্ষা' ?></span>
      </div>
      <div class="utility-right">
        <span>📞 WhatsApp: <strong><?= e($whatsappNum) ?></strong></span>
        <div class="lang-pill-switch">
          <a href="<?= e(base_url('lang/bn')) ?>" class="<?= $lang === 'bn' ? 'active' : '' ?>">বাংলা</a>
          <a href="<?= e(base_url('lang/en')) ?>" class="<?= $lang === 'en' ? 'active' : '' ?>">English</a>
        </div>
      </div>
    </div>
  </div>

  <header class="navbar">
    <div class="container nav-wrap">
      <a href="<?= e(base_url()) ?>" class="logo-box">
        <img src="<?= e(base_url('images/logo.png')) ?>" alt="Kabyankur Logo">
      </a>

      <ul class="nav-links">
        <li><a href="<?= e(base_url()) ?>"><?= e(__('home')) ?></a></li>
        <li><a href="<?= e(base_url('about')) ?>"><?= e(__('about')) ?></a></li>
        <li><a href="<?= e(base_url('courses')) ?>"><?= e(__('courses')) ?></a></li>
        <li><a href="<?= e(base_url('slots')) ?>"><?= e(__('open_slots')) ?></a></li>
        <li><a href="<?= e(base_url('events')) ?>"><?= $lang === 'en' ? 'Events' : 'অনুষ্ঠান' ?></a></li>
        <li><a href="<?= e(base_url('gallery')) ?>"><?= $lang === 'en' ? 'Gallery' : 'গ্যালারি' ?></a></li>
        <li><a href="<?= e(base_url('contact')) ?>"><?= e(__('contact')) ?></a></li>
      </ul>

      <div class="nav-cta-group">
        <a href="<?= e(base_url('login')) ?>" class="btn btn-outline"><?= e(__('student_login')) ?></a>
        <a href="<?= e(base_url('register')) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
      </div>

      <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Toggle Menu" id="mobile-menu-toggle">☰</button>
    </div>
  </header>

  <nav class="mobile-drawer" id="mobile-drawer">
    <ul>
      <li><a href="<?= e(base_url()) ?>" onclick="closeMobileMenu()"><?= e(__('home')) ?></a></li>
      <li><a href="<?= e(base_url('about')) ?>" onclick="closeMobileMenu()"><?= e(__('about')) ?></a></li>
      <li><a href="<?= e(base_url('courses')) ?>" onclick="closeMobileMenu()"><?= e(__('courses')) ?></a></li>
      <li><a href="<?= e(base_url('slots')) ?>" onclick="closeMobileMenu()"><?= e(__('open_slots')) ?></a></li>
      <li><a href="<?= e(base_url('events')) ?>" onclick="closeMobileMenu()"><?= $lang === 'en' ? 'Events' : 'অনুষ্ঠান' ?></a></li>
      <li><a href="<?= e(base_url('gallery')) ?>" onclick="closeMobileMenu()"><?= $lang === 'en' ? 'Gallery' : 'গ্যালারি' ?></a></li>
      <li><a href="<?= e(base_url('contact')) ?>" onclick="closeMobileMenu()"><?= e(__('contact')) ?></a></li>
    </ul>
    <div class="mobile-drawer-actions">
      <a href="<?= e(base_url('login')) ?>" class="btn btn-outline"><?= e(__('student_login')) ?></a>
      <a href="<?= e(base_url('register')) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
    </div>
  </nav>

  <?= $content ?>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <img src="<?= e(base_url('images/logo.png')) ?>" alt="Kabyankur" style="height: 44px; margin-bottom: 16px;">
          <p style="line-height: 1.7; margin-bottom: 16px;">
            <?= $lang === 'en' ? 'A global online academy dedicated to classical Bengali recitation, pure phonetics, and vocal arts.' : 'ক্লাসিক্যাল বাংলা আবৃত্তি, শুদ্ধ উচ্চারণ এবং বাচনিক শিল্পচর্চার আন্তর্জাতিক অনলাইন বিদ্যাপীঠ।' ?>
          </p>
          <p style="color: #FFF;">📞 WhatsApp: <?= e($whatsappNum) ?><br>✉️ Email: info@kabyankur.com</p>
        </div>
        <div>
          <h4><?= $lang === 'en' ? 'Academy' : 'একাডেমি' ?></h4>
          <ul>
            <li><a href="<?= e(base_url('about')) ?>"><?= e(__('about')) ?></a></li>
            <li><a href="<?= e(base_url('courses')) ?>"><?= e(__('courses')) ?></a></li>
            <li><a href="<?= e(base_url('slots')) ?>"><?= e(__('open_slots')) ?></a></li>
          </ul>
        </div>
        <div>
          <h4><?= $lang === 'en' ? 'Student Portal' : 'স্টুডেন্ট পোর্টাল' ?></h4>
          <ul>
            <li><a href="<?= e(base_url('login')) ?>"><?= e(__('student_login')) ?></a></li>
            <li><a href="<?= e(base_url('register')) ?>"><?= e(__('enroll_now')) ?></a></li>
          </ul>
        </div>
        <div>
          <h4><?= $lang === 'en' ? 'Support Desk' : 'সহায়তা ডেস্ক' ?></h4>
          <p style="margin-bottom: 12px;"><?= $lang === 'en' ? 'Need a custom timing or have admission questions?' : 'পছন্দের ক্লাস সময় খুঁজে পাচ্ছেন না বা ভর্তির বিষয়ে প্রশ্ন আছে?' ?></p>
          <a href="<?= e(base_url('contact')) ?>" class="btn btn-gold" style="padding: 8px 16px; font-size: 13px;"><?= e(__('contact')) ?></a>
        </div>
      </div>
      <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>© <?= format_num_lang(date('Y')) ?> <strong>Kabyankur Recitation Academy</strong> (Legal Business Name)</div>
        <div style="display: flex; gap: 16px; flex-wrap: wrap; font-size: 13px;">
          <a href="<?= e(base_url('privacy-policy')) ?>" style="color: rgba(255,255,255,0.75); text-decoration: none;"><?= $lang === 'en' ? 'Privacy Policy' : 'গোপনীয়তা নীতি' ?></a>
          <a href="<?= e(base_url('terms-and-conditions')) ?>" style="color: rgba(255,255,255,0.75); text-decoration: none;"><?= $lang === 'en' ? 'Terms & Conditions' : 'শর্তাবলী' ?></a>
          <a href="<?= e(base_url('refund-policy')) ?>" style="color: rgba(255,255,255,0.75); text-decoration: none;"><?= $lang === 'en' ? 'Refund Policy' : 'রিফান্ড নীতি' ?></a>
          <a href="<?= e(base_url('shipping-policy')) ?>" style="color: rgba(255,255,255,0.75); text-decoration: none;"><?= $lang === 'en' ? 'Shipping Policy' : 'ডেলিভারি নীতি' ?></a>
        </div>
      </div>
    </div>
  </footer>

  <script src="<?= e(base_url('js/app.js')) ?>"></script>
</body>
</html>
