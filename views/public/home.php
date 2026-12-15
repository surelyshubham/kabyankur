<?php $lang = Language::current(); ?>

<!-- SECTION 1: GLOBAL EDITORIAL HERO + INTERACTIVE CLASS FINDER -->
<section class="hero-section">
  <div class="hero-bg-layer"></div>
  <div class="hero-gradient"></div>

  <div class="container hero-grid">
    <div>
      <div class="trust-pill">
        <span>★ <?= format_num_lang('4.9') ?>/<?= format_num_lang('5') ?></span>
        <span style="opacity: 0.4;">|</span>
        <span><?= $lang === 'en' ? 'Trusted by 500+ Global Students & Parents' : '৫০০+ শিক্ষার্থী ও অভিভাবকদের আস্থার প্রতিষ্ঠান' ?></span>
      </div>

      <h1 class="hero-title">
        <?= $cms['hero_title'] ?? ($lang === 'en' ? 'Master the Art of Voice, <br>Let Every Verse Resonate at <span>Kabyankur</span>' : 'শব্দের বুননে কাব্য, <br>কণ্ঠের সাধে ফুটুক <span>কাব্যাঙ্কুর</span>') ?>
      </h1>

      <p class="hero-lead">
        <?= e($cms['hero_subtitle'] ?? __('tagline')) ?>
      </p>

      <div style="display: flex; gap: 14px; margin-bottom: 36px; flex-wrap: wrap;">
        <a href="#sample-lesson" class="btn btn-gold" style="padding: 13px 26px; font-size: 15.5px;">
          <?= $lang === 'en' ? '▶ Listen to Sample Lesson' : '▶ অডিও পাঠ শুনুন' ?>
        </a>
        <a href="#how-it-works" class="btn btn-outline" style="color: #FFF; border-color: rgba(255,255,255,0.3);">
          <?= $lang === 'en' ? 'How It Works' : 'কীভাবে ক্লাস হয়?' ?>
        </a>
      </div>

      <div class="hero-metrics">
        <div class="metric-block"><strong>15+ Yrs</strong><span><?= $lang === 'en' ? 'Teaching Legacy' : 'প্রশিক্ষণ অভিজ্ঞতা' ?></span></div>
        <div class="metric-block"><strong>2 Exams/Yr</strong><span><?= $lang === 'en' ? 'Verified Certifications' : 'বার্ষিক মূল্যায়ন ও সনদ' ?></span></div>
        <div class="metric-block"><strong>Official Kit</strong><span><?= $lang === 'en' ? 'T-Shirt & Uttoriyo Store' : 'টি-শার্ট ও উত্তরীয় মার্চেন্ডাইজ' ?></span></div>
      </div>
    </div>

    <div class="finder-card">
      <h3 style="font-size: 22px; margin-bottom: 4px;"><?= $lang === 'en' ? 'Find Your Ideal Class Slot' : 'আপনার উপযুক্ত ক্লাস স্লট খুঁজুন' ?></h3>
      <p style="font-size: 13.5px; color: var(--ink-muted); margin-bottom: 18px;"><?= $lang === 'en' ? 'Filter live openings by course & format' : 'মাত্র ১০ সেকেন্ডে পছন্দের ব্যাচ ও সময়সূচি দেখুন' ?></p>
      <form action="<?= e(base_url('slots')) ?>" method="GET">
        <div class="form-group">
          <label class="form-label"><?= e(__('select_course')) ?></label>
          <select class="form-select" name="course">
            <option value="all"><?= $lang === 'en' ? 'All Levels (Kids & Adults)' : 'সকল পর্যায় (শিশু থেকে প্রাপ্তবয়স্ক)' ?></option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= e(Language::field($c, 'title')) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('class_type')) ?></label>
          <select class="form-select" name="type">
            <option value="all"><?= $lang === 'en' ? 'Both Group & 1-on-1' : 'গ্রুপ ব্যাচ ও ১-অন-১ (উভয়ই)' ?></option>
            <option value="group"><?= e(__('group_batch')) ?></option>
            <option value="personal"><?= e(__('personal_1on1')) ?></option>
          </select>
        </div>
        <button type="submit" class="btn btn-gold" style="width: 100%; padding: 14px; font-size: 16px;">
          <?= $lang === 'en' ? 'Search Open Batches →' : 'উন্মুক্ত আসন দেখুন →' ?>
        </button>
      </form>
      <div style="margin-top: 14px; font-size: 12.5px; color: var(--ink-muted); text-align: center;">
        📅 <?= $lang === 'en' ? "Live availability synced with Tutor's Google Calendar" : 'টিউটরের গুগল ক্যালেন্ডারের সাথে সরাসরি সংযুক্ত' ?>
      </div>
    </div>
  </div>
</section>

<!-- GLOBAL CREDIBILITY STRIP -->
<div class="accolade-strip">
  <div class="container accolade-flex">
    <div class="accolade-item"><span>🌍</span><span><?= $lang === 'en' ? 'Students from Kolkata, Dhaka, London & New York' : 'কলকাতা, ঢাকা, লন্ডন ও নিউ ইয়র্ক থেকে শিক্ষার্থীরা যুক্ত' ?></span></div>
    <div class="accolade-item"><span>🎙️</span><span><?= $lang === 'en' ? 'Live Interactive Google Meet Sessions' : 'সরাসরি গুগল মিট ইন্টারঅ্যাক্টিভ ক্লাস' ?></span></div>
    <div class="accolade-item"><span>📜</span><span><?= $lang === 'en' ? 'QR-Verified Digital Certificates' : 'QR কোড ভেরিফায়েড ডিজিটাল সনদ' ?></span></div>
  </div>
</div>

<!-- SECTION 2: AUDIO PREVIEW SHOWCASE -->
<section class="section" id="sample-lesson" style="padding-bottom: 20px;">
  <div class="container">
    <div class="sensory-showcase">
      <div>
        <span class="eyebrow-tag" style="background: rgba(245,166,35,0.2); color: var(--gold-bright);"><?= $lang === 'en' ? 'EXPERIENCE THE PEDAGOGY' : 'অডিও প্রিভিউ' ?></span>
        <h2 style="font-size: 32px; line-height: 1.3; margin-bottom: 14px;">
          <?= $lang === 'en' ? 'Listen to Master Recitation & Diction Clips Before You Enroll' : 'ভর্তি হওয়ার আগেই শুনুন শিক্ষকের পাঠদান ও স্বরক্ষেপণ শৈলী' ?>
        </h2>
        <p style="color: #9CA3AF; font-size: 15.5px; margin-bottom: 20px;">
          <?= $lang === 'en' ? 'Inside the Kabyankur Digital Library, students get curated studio audio tracks, unlisted YouTube breakdowns, and formatted Bengali lyrics.' : 'কাব্যাঙ্কুরের স্টুডেন্ট পোর্টালে শিক্ষার্থীরা প্রতিটি কবিতার জন্য এরকম স্টুডিও-গ্রেড অডিও ও লিরিক্স খাতা পেয়ে থাকেন।' ?>
        </p>
        <span style="font-size: 13px; color: var(--gold-bright);">● <?= $lang === 'en' ? 'Powered by Google Drive Audio & Lyric Reader' : 'গুগল ড্রাইভ স্ট্রিমিং ও লিরিক্স খাতা যুক্ত' ?></span>
      </div>
      <div>
        <audio id="home-sample-audio" preload="none"></audio>
        <?php if (!empty($voiceSamples)): ?>
          <?php foreach ($voiceSamples as $idx => $vs): ?>
            <div class="sample-player-card <?= $idx === 0 ? 'playing' : '' ?>" onclick="playHomeSample(this, '<?= e($vs['audio_url']) ?>')" style="cursor:pointer;">
              <div style="display: flex; align-items: center; gap: 16px;">
                <div class="play-circle">▶</div>
                <div>
                  <strong style="font-size: 17px; display: block;"><?= e(Language::field($vs, 'title')) ?></strong>
                  <span style="font-size: 13px; color: #9CA3AF;"><?= e(Language::field($vs, 'subtitle')) ?></span>
                </div>
              </div>
              <span class="sample-badge font-en" style="font-size: 12px; color: <?= $idx === 0 ? 'var(--gold-bright)' : '#9CA3AF' ?>; font-weight: 700;">LISTEN</span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="sample-player-card playing" onclick="toggleSample(this)">
            <div style="display: flex; align-items: center; gap: 16px;">
              <div class="play-circle">▶</div>
              <div>
                <strong style="font-size: 17px; display: block;"><?= $lang === 'en' ? "Rabindranath Tagore — 'Nirjharer Swapnabhanga'" : "রবীন্দ্রনাথ ঠাকুর — 'নির্ঝরের স্বপ্নভঙ্গ'" ?></strong>
                <span style="font-size: 13px; color: #9CA3AF;"><?= $lang === 'en' ? 'Vocal Modulation & Emotional Crescendo • 03:20' : 'স্বরক্ষেপণ ও আবেগের উত্থান-পতন • ০৩:২০' ?></span>
              </div>
            </div>
            <span style="font-size: 12px; color: var(--gold-bright); font-weight: 700;" class="font-en">PREVIEW</span>
          </div>
          <div class="sample-player-card" onclick="toggleSample(this)">
            <div style="display: flex; align-items: center; gap: 16px;">
              <div class="play-circle">▶</div>
              <div>
                <strong style="font-size: 17px; display: block;"><?= $lang === 'en' ? "Kazi Nazrul Islam — 'Bidrohi' (Excerpt)" : "কাজী নজরুল ইসলাম — 'বিদ্রোহী' (অংশবিশেষ)" ?></strong>
                <span style="font-size: 13px; color: #9CA3AF;"><?= $lang === 'en' ? 'Articulation & Diaphragmatic Control • 02:45' : 'যুক্তাক্ষর উচ্চারণ ও শ্বাস নিয়ন্ত্রণ • ০২:৪৫' ?></span>
              </div>
            </div>
            <span style="font-size: 12px; color: #9CA3AF; font-weight: 700;" class="font-en">LISTEN</span>
          </div>
        <?php endif; ?>
        <script>
        function playHomeSample(card, url) {
          const audio = document.getElementById('home-sample-audio');
          if (!audio || !url) return;
          const isSame = audio.dataset.src === url;
          document.querySelectorAll('.sample-player-card').forEach(c => {
            c.classList.remove('playing');
            const b = c.querySelector('.sample-badge');
            if (b) { b.textContent = 'LISTEN'; b.style.color = '#9CA3AF'; }
          });
          if (isSame && !audio.paused) {
            audio.pause();
            return;
          }
          if (!isSame) { audio.src = url; audio.dataset.src = url; }
          audio.play().catch(() => {});
          card.classList.add('playing');
          const b = card.querySelector('.sample-badge');
          if (b) { b.textContent = 'PLAYING'; b.style.color = 'var(--gold-bright)'; }
        }
        </script>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 3: LIVE COURSES & OPEN SLOTS -->
<section class="section" id="pathways">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'COURSES & LIVE SLOTS' : 'পাঠ্যক্রম ও আসন সংখ্যা' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'Explore Open Group Batches & 1-on-1 Coaching' : 'খোলা ব্যাচ ও ব্যক্তিগত ১-অন-১ প্রোগ্রাম' ?></h2>
      <p class="section-desc"><?= $lang === 'en' ? 'Intimate batch sizes ensure every student receives individualized vocal attention.' : 'প্রতিটি ব্যাচে আসন সংখ্যা সীমিত যাতে শিক্ষিকা প্রতিটি শিক্ষার্থীর উচ্চারণে সমান মনোযোগ দিতে পারেন।' ?></p>
    </div>

    <div class="pathway-tabs">
      <button class="tab-pill active" onclick="filterCourses('all', this)"><?= $lang === 'en' ? 'All Programs' : 'সকল প্রোগ্রাম' ?></button>
      <button class="tab-pill" onclick="filterCourses('group', this)"><?= $lang === 'en' ? 'Group Batches' : 'গ্রুপ ব্যাচ' ?></button>
      <button class="tab-pill" onclick="filterCourses('personal', this)"><?= $lang === 'en' ? '1-on-1 Mentorship' : '১-অন-১ পার্সোনাল' ?></button>
    </div>

    <div class="courses-grid">
      <?php foreach ($slots as $slot): ?>
        <div class="course-card" data-format="<?= e($slot['slot_type']) ?>">
          <div class="course-img-box">
            <img src="<?= e($slot['thumbnail_url'] ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80') ?>" alt="">
            <span class="course-level-tag"><?= e($slot['slot_type'] === 'personal' ? __('personal_1on1') : __('group_batch')) ?></span>
            <span class="seats-tag"><?= format_num_lang(max(0, (int)$slot['remaining_seats'])) ?> <?= $lang === 'en' ? 'Seats Left' : 'টি আসন বাকি' ?></span>
          </div>
          <div class="course-body">
            <div>
              <h3><?= e(Language::field($slot, 'course_title')) ?></h3>
              <div class="course-meta-row">
                <span>📅 <?= e($slot['day_of_week']) ?></span>
                <span>⏰ <?= e(substr($slot['start_time'], 0, 5)) ?></span>
              </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <span style="font-size: 22px; font-weight: 700;" class="font-en">₹<?= format_num_lang((int)$slot['monthly_fee']) ?></span>
                <span style="font-size: 13px; color: var(--ink-muted);">/ <?= $lang === 'en' ? 'month' : 'মাস' ?></span>
              </div>
              <a href="<?= e(base_url('register?course_id=' . (int)$slot['course_id'] . '&type=' . urlencode((string)$slot['slot_type']) . '&batch_id=' . (int)$slot['batch_id'])) ?>" class="btn btn-gold"><?= e(__('enroll_now')) ?></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 28px;">
      <span style="font-size: 15px; color: var(--ink-secondary);"><?= $lang === 'en' ? 'None of the listed timings match your timezone?' : 'তালিকাভুক্ত সময় আপনার সাথে না মিললে?' ?></span>
      <a href="<?= e(base_url('contact')) ?>" style="color: var(--gold-deep); font-weight: 700; margin-left: 8px; text-decoration: underline;">
        <?= $lang === 'en' ? 'Request an Alternate Slot →' : 'বিকল্প সময়ের জন্য অনুরোধ পাঠান →' ?>
      </a>
    </div>
  </div>
</section>

<!-- SECTION 4: 4-STEP STUDENT JOURNEY -->
<section class="section" id="how-it-works" style="background: #FFFFFF; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'THE STUDENT JOURNEY' : 'সহজ ভর্তি প্রক্রিয়া' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'How Kabyankur Works in 4 Simple Steps' : 'মাত্র ৪টি সহজ ধাপে শুরু করুন আপনার আবৃত্তি যাত্রা' ?></h2>
    </div>
    <div class="journey-grid">
      <div class="step-card"><div class="step-num">1</div><h4><?= $lang === 'en' ? 'Select Slot & Profile' : 'স্লট নির্বাচন ও প্রোফাইল' ?></h4><p style="font-size:14px; color:var(--ink-muted); margin-top:8px;"><?= $lang === 'en' ? 'Pick an open batch or 1-on-1 slot. Receive your unique Student ID (REC-2026).' : 'খোলা ব্যাচ বা ১-অন-১ স্লট বেছে নিন। আপনার ইউনিক স্টুডেন্ট আইডি (REC-2026) তৈরি হবে।' ?></p></div>
      <div class="step-card"><div class="step-num">2</div><h4><?= $lang === 'en' ? 'Add Merchandise (Optional)' : 'টি-শার্ট ও উত্তরীয় অর্ডার' ?></h4><p style="font-size:14px; color:var(--ink-muted); margin-top:8px;"><?= $lang === 'en' ? 'Optionally add official T-Shirt (₹380/₹400) & Uttoriyo (₹90) during admission or later via portal.' : 'ভর্তির সময় অথবা পোর্টাল থেকে অফিসিয়াল টি-শার্ট (₹৩৮০/₹৪০০) ও উত্তরীয় (₹৯০) অর্ডার করুন।' ?></p></div>
      <div class="step-card"><div class="step-num">3</div><h4><?= $lang === 'en' ? 'Sync & Join Live' : 'গুগল ক্যালেন্ডার ও ক্লাস' ?></h4><p style="font-size:14px; color:var(--ink-muted); margin-top:8px;"><?= $lang === 'en' ? 'Pay fees before the 15th to keep your Google Meet link active with calendar reminders.' : 'প্রতি মাসের ১৫ তারিখের মধ্যে ফি পরিশোধ করে গুগল মিট লিংক ও ক্যালেন্ডার রিমাইন্ডার পান।' ?></p></div>
      <div class="step-card"><div class="step-num">4</div><h4><?= $lang === 'en' ? 'Exams & Certificate' : 'মূল্যায়ন ও সনদপত্র' ?></h4><p style="font-size:14px; color:var(--ink-muted); margin-top:8px;"><?= $lang === 'en' ? 'Sit for 2 formal exams per year and download print-ready verified PDF certificates.' : 'বছরে ২টি প্রাতিষ্ঠানিক পরীক্ষা (অর্ধবার্ষিক ও বার্ষিক) দিয়ে পান প্রিন্ট-রেডি PDF সনদ।' ?></p></div>
    </div>
  </div>
</section>

<!-- SECTION 5: ECOSYSTEM BENTO GRID -->
<section class="section" id="ecosystem">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'INSIDE THE PORTAL' : 'ডিজিটাল লার্নিং ইকোসিস্টেম' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'More Than Classes: Your Complete Digital Conservatory' : 'কেবল ক্লাস নয়—একটি সম্পূর্ণ আধুনিক আবৃত্তি পোর্টাল' ?></h2>
    </div>
    <div class="bento-grid">
      <div class="bento-card bento-span-7 bento-dark">
        <div>
          <span style="color: var(--gold-bright); font-size: 12px; font-weight: 700;" class="font-en">DIGITAL LIBRARY</span>
          <h3 style="font-size: 25px; margin: 10px 0;"><?= $lang === 'en' ? 'Curated YouTube Lessons, Drive Audio & Formatted Lyrics' : 'ইউটিউব টিউটোরিয়াল, অডিও ও কবিতার লিরিক্স খাতা' ?></h3>
          <p style="color: #9CA3AF; font-size: 15px;"><?= $lang === 'en' ? 'Practice anytime with batch-specific unlisted YouTube video guides, direct Google Drive audio tracks, and crisp Bangla/English poem lyrics.' : 'ক্লাসের পরেও অনুশীলনের জন্য আপনার ব্যাচের নির্ধারিত ভিডিও পাঠ, শিক্ষিকার কণ্ঠে অডিও রেকর্ডিং এবং নির্ভুল বাংলা বানানে লিরিক্স পোর্টালেই সংরক্ষিত থাকে।' ?></p>
        </div>
        <div style="display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap;">
          <span style="background: rgba(255,255,255,0.1); padding: 6px 14px; border-radius: 6px; font-size: 13px;">🎬 YouTube Tutorials</span>
          <span style="background: rgba(255,255,255,0.1); padding: 6px 14px; border-radius: 6px; font-size: 13px;">🎧 Drive Audio Clips</span>
          <span style="background: rgba(255,255,255,0.1); padding: 6px 14px; border-radius: 6px; font-size: 13px;">📖 কবিতার লিরিক্স</span>
        </div>
      </div>
      <div class="bento-card bento-span-5 bento-gold">
        <div>
          <span style="color: var(--gold-deep); font-size: 12px; font-weight: 700;" class="font-en">COMPLIMENTARY GIFT</span>
          <h3 style="font-size: 24px; margin: 10px 0;"><?= $lang === 'en' ? 'Official Student T-Shirt & Ceremonial Uttoriyo' : 'অফিসিয়াল টি-শার্ট ও উত্তরীয় মার্চেন্ডাইজ' ?></h3>
          <p style="color: var(--ink-secondary); font-size: 14.5px;"><?= $lang === 'en' ? 'Order our signature T-Shirt (₹380 Junior/Teen, ₹400 Sesh Saptak) & Uttoriyo (₹90) during admission or from your Student Portal with live delivery tracking.' : 'ভর্তির সময় অথবা স্টুডেন্ট পোর্টাল থেকে অফিসিয়াল টি-শার্ট (₹৩৮০ / ₹৪০০) ও উত্তরীয় (₹৯০) অর্ডার করুন এবং ডেলিভারি ট্র্যাক করুন।' ?></p>
        </div>
        <div style="font-size: 36px; margin-top: 16px;">🎁 👕 🧣</div>
      </div>
      <div class="bento-card bento-span-6">
        <span style="color: var(--gold-deep); font-size: 12px; font-weight: 700;" class="font-en">EXAMS & CERTIFICATES VAULT</span>
        <h3 style="font-size: 22px; margin: 10px 0;"><?= $lang === 'en' ? '2 Formal Biannual Exams & Verified PDF Certificates' : 'বছরে ২টি আনুষ্ঠানিক পরীক্ষা ও ভেরিফায়েড PDF সনদ' ?></h3>
        <p style="color: var(--ink-muted); font-size: 14.5px;"><?= $lang === 'en' ? 'Submit pre-filled exam forms for Half-Yearly & Annual cycles, check marksheets, and download print-ready PDF certificates.' : 'অর্ধবার্ষিক ও বার্ষিক পরীক্ষার ফর্ম পূরণ, নম্বরপত্র এবং বাংলা ও ইংরেজিতে নির্ভুল প্রিন্ট-রেডি সার্টিফিকেট ডাউনলোড করুন।' ?></p>
      </div>
      <div class="bento-card bento-span-6">
        <span style="color: var(--gold-deep); font-size: 12px; font-weight: 700;" class="font-en">SMART BILLING & CALENDAR</span>
        <h3 style="font-size: 22px; margin: 10px 0;"><?= $lang === 'en' ? 'Instant Online Fee Invoices, Holiday List & Smart Class Links' : 'সহজ মাসিক ফি পেমেন্ট, PDF রসিদ ও ছুটির তালিকা' ?></h3>
        <p style="color: var(--ink-muted); font-size: 14.5px;"><?= $lang === 'en' ? 'Pay via UPI/Card or offline entry for instant PDF invoices, check annual Puja/holiday breaks, and keep Meet access unlocked.' : 'UPI, কার্ড বা অফলাইন পেমেন্টের স্বয়ংক্রিয় রসিদ, বার্ষিক ছুটির ক্যালেন্ডার এবং ১৫ তারিখের স্মার্ট ক্লাস অ্যাক্সেস সিস্টেম।' ?></p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 6: PERFORMANCE & STUDIO GALLERY -->
<section class="section" id="gallery" style="background: #FFFFFF; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'PERFORMANCE GALLERY' : 'মঞ্চ ও অনুশীলন গ্যালারি' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'Moments from Stage Recitals & Studio Practice' : 'মঞ্চের আলোয় ও স্টুডিওর সাধে কাব্যাঙ্কুর' ?></h2>
    </div>
    <div class="gallery-masonry">
      <div class="gal-card tall"><img src="https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1000&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">ANNUAL FESTIVAL</span><h4><?= $lang === 'en' ? 'Annual Poetry Gala & Stage Ensemble' : 'বার্ষিক কবিপ্রণাম ও যৌথ আবৃত্তি' ?></h4></div></div>
      <div class="gal-card"><img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=800&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">VOICE STUDIO</span><h4><?= $lang === 'en' ? 'Acoustic Voice Calibration' : 'ভয়েস মডুলেশন অনুশীলন' ?></h4></div></div>
      <div class="gal-card"><img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">1-ON-1 MENTORSHIP</span><h4><?= $lang === 'en' ? 'Personal Diction Coaching' : 'ব্যক্তিগত উচ্চারণ সংশোধন' ?></h4></div></div>
      <div class="gal-card"><img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=800&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">LITERARY ROOTS</span><h4><?= $lang === 'en' ? 'Metre & Literary Analysis' : 'ছন্দ ও কবিতা বিশ্লেষণ' ?></h4></div></div>
      <div class="gal-card"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">GRADUATION</span><h4><?= $lang === 'en' ? 'Verified Exam Convocation' : 'কৃতী শিক্ষার্থীদের সম্মাননা' ?></h4></div></div>
      <div class="gal-card tall"><img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80" alt=""><div class="gal-caption"><span style="font-size:11px;color:var(--gold-bright);font-weight:700;" class="font-en">STAGE POISE</span><h4><?= $lang === 'en' ? 'Live Auditorium Microphone Mastery' : 'মাইক্রোফোন ও মঞ্চ পারফরম্যান্স' ?></h4></div></div>
    </div>
  </div>
</section>

<!-- SECTION 7: INSTRUCTOR PROFILE & PEDAGOGY -->
<section class="section" id="tutor">
  <div class="container">
    <div class="tutor-split-grid">
      <div style="position: relative;">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=80" alt="Tutor" class="tutor-photo-img">
        <div style="position: absolute; bottom: 20px; left: 20px; right: 20px; background: rgba(25,27,31,0.92); backdrop-filter: blur(8px); padding: 16px 20px; border-radius: 12px; color: #FFF; border: 1px solid rgba(245,166,35,0.4);">
          <div style="color: var(--gold-bright); font-size: 12px; font-weight: 700;" class="font-en">FOUNDER & PRINCIPAL MENTOR</div>
          <div style="font-size: 20px;"><?= e($aboutCms['tutor_name'] ?? 'সুস্মিতা রায়চৌধুরী') ?></div>
        </div>
      </div>
      <div>
        <span class="eyebrow-tag"><?= $lang === 'en' ? 'MEET YOUR MENTOR' : 'প্রধান প্রশিক্ষক ও শিক্ষাদর্শন' ?></span>
        <h2 class="section-title" style="text-align: left;">
          <?= $lang === 'en' ? '“True recitation is the harmony of pure diction and heartfelt expression.”' : '“শুদ্ধ উচ্চারণ ও অনুভূতির মেলবন্ধনই প্রকৃত আবৃত্তি”' ?>
        </h2>
        <p style="font-size: 16px; color: var(--ink-secondary); margin-bottom: 24px;">
          <?= e($aboutCms['tutor_bio'] ?? '') ?>
        </p>
        <a href="<?= e(base_url('about')) ?>" class="btn btn-dark"><?= e(__('about')) ?> →</a>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 8: GLOBAL TESTIMONIALS -->
<section class="section" style="background: #FFFFFF; border-top: 1px solid var(--border);">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow-tag"><?= $lang === 'en' ? 'COMMUNITY VOICES' : 'অভিভাবক ও শিক্ষার্থীদের কথা' ?></span>
      <h2 class="section-title"><?= $lang === 'en' ? 'Trusted by Families Across the Globe' : 'দেশ-বিদেশের শিক্ষার্থীদের অভিজ্ঞতা' ?></h2>
    </div>
    <div style="display:flex; justify-content:center; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:24px;">
      <a href="https://share.google/5yJU0sNFP3eoFJnZ4" target="_blank" rel="noopener" class="btn btn-gold" style="display:inline-flex; align-items:center; gap:8px;">
        ⭐ <?= $lang === 'en' ? '5.0★ Rated on Google — View All Google Reviews →' : 'গুগলে ৫.০★ রেটিং — সকল গুগল রিভিউ দেখুন →' ?>
      </a>
      <div style="display:inline-flex; gap:8px;">
        <button type="button" onclick="slideReviews(-1)" class="btn btn-outline" style="padding:8px 14px;" aria-label="Previous Review">←</button>
        <button type="button" onclick="slideReviews(1)" class="btn btn-outline" style="padding:8px 14px;" aria-label="Next Review">→</button>
      </div>
    </div>
    <div id="gmb-review-slider" style="display:flex; gap:20px; overflow-x:auto; scroll-snap-type:x mandatory; scroll-behavior:smooth; padding-bottom:10px; scrollbar-width:none;">
      <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $rev): ?>
          <div class="review-card" style="flex:0 0 min(360px, 86vw); scroll-snap-align:start; display:flex; flex-direction:column; justify-content:space-between;">
            <?php if (!empty($rev['screenshot_url'])): ?>
              <a href="<?= e($rev['screenshot_url']) ?>" target="_blank" style="display:block; margin-bottom:12px;">
                <img src="<?= e($rev['screenshot_url']) ?>" alt="<?= e($rev['reviewer_name'] ?: 'Google Review') ?>" style="width:100%; height:220px; object-fit:contain; background:var(--paper); border-radius:10px; border:1px solid var(--border);">
              </a>
            <?php endif; ?>
            <?php if (!empty($rev['review_text'])): ?>
              <div>
                <div style="color: var(--gold); margin-bottom: 10px;"><?= str_repeat('★', max(1, min(5, (int)$rev['rating']))) ?></div>
                <p style="font-size: 15px; color: var(--ink-secondary); margin-bottom: 16px; line-height:1.7;">“<?= e($rev['review_text']) ?>”</p>
              </div>
            <?php elseif (!empty($rev['screenshot_url'])): ?>
              <div style="color: var(--gold); margin-bottom: 6px;"><?= str_repeat('★', max(1, min(5, (int)$rev['rating']))) ?></div>
            <?php endif; ?>
            <div>
              <strong style="display:block; font-size:14.5px;"><?= e($rev['reviewer_name'] ?: 'Google Review') ?></strong>
              <span style="font-size:12.5px; color:var(--ink-muted);"><?= e($rev['reviewer_role'] ?: 'Verified Google Review') ?> · <?= e($rev['source'] ?? 'Google Maps') ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="review-card" style="flex:0 0 min(360px, 86vw); scroll-snap-align:start;">
          <div style="color: var(--gold); margin-bottom: 10px;">★★★★★</div>
          <p style="font-size: 15px; color: var(--ink-secondary); margin-bottom: 20px;">
            <?= $lang === 'en'
              ? '“Rated 5.0★ on Google Maps for dedicated personalized guidance, pure Bengali diction, and supportive learning for every age group.”'
              : '“শুদ্ধ বাংলা উচ্চারণ, যত্নশীল ব্যক্তিগত নির্দেশনা ও প্রতিটি বয়সের শিক্ষার্থীদের জন্য গুগল ম্যাপে ৫.০★ রেটিংপ্রাপ্ত প্রতিষ্ঠান।”' ?>
          </p>
          <div>
            <strong style="display:block; font-size:14.5px;">Kabyankur Google Business Profile</strong>
            <a href="https://share.google/5yJU0sNFP3eoFJnZ4" target="_blank" rel="noopener" style="font-size:12.5px; color:var(--gold-deep); text-decoration:none;">Verified Google Listing →</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <script>
    function slideReviews(dir) {
      const el = document.getElementById('gmb-review-slider');
      if (el) el.scrollBy({ left: dir * 380, behavior: 'smooth' });
    }
    </script>
  </div>
</section>
