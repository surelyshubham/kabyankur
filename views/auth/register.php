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

        <div class="form-group">
          <label class="form-label"><?= e(__('full_name_en')) ?> *</label>
          <input class="form-control" type="text" name="name_en" required placeholder="<?= $lang === 'en' ? 'Enter student full name' : 'শিক্ষার্থীর সম্পূর্ণ নাম লিখুন' ?>">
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
            <select class="form-control" name="course_id" id="reg_course_id" required>
              <?php foreach ($courses as $c): ?>
                <option value="<?= (int)$c['id'] ?>" data-slug="<?= e($c['slug'] ?? '') ?>" <?= (!empty($preCourseId) && (int)$preCourseId === (int)$c['id']) ? 'selected' : '' ?>>
                  <?= e(Language::field($c, 'title')) ?> (₹<?= format_num_lang((int)$c['monthly_fee']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('class_type')) ?></label>
            <select class="form-control" name="class_type" id="reg_class_type">
              <option value="group" <?= (($preType ?? '') === 'group') ? 'selected' : '' ?>><?= e(__('group_batch')) ?></option>
              <option value="personal" <?= (($preType ?? '') === 'personal') ? 'selected' : '' ?>><?= e(__('personal_1on1')) ?></option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">
            ⏰ <?= $lang === 'en' ? 'Select Available Teacher Batch / Timing Slot' : 'শিক্ষিকার উপলব্ধ ব্যাচ / ক্লাস সময় বেছে নিন' ?>
          </label>
          <select class="form-control" name="batch_id" id="reg_batch_id">
            <option value=""><?= $lang === 'en' ? '— Let Tutor Assign / Custom Timing Later —' : '— শিক্ষিকা পরে সময় নির্ধারণ করবেন —' ?></option>
            <?php foreach ($batches ?? [] as $b): ?>
              <?php
                $rem = max(0, (int)$b['max_students'] - (int)$b['enrolled_count']);
                $timeStr = substr((string)$b['start_time'], 0, 5) . ' – ' . substr((string)$b['end_time'], 0, 5);
                $label = Language::field($b, 'name') . ' · ' . $b['day_of_week'] . ' (' . $timeStr . ') — ' . ($rem > 0 ? ($rem . ' seats left') : 'FULL');
              ?>
              <option value="<?= (int)$b['id'] ?>"
                      data-course="<?= (int)$b['course_id'] ?>"
                      data-type="<?= e($b['batch_type']) ?>"
                      data-day="<?= e($b['day_of_week']) ?>"
                      data-time="<?= e($timeStr) ?>"
                      data-rem="<?= $rem ?>"
                      <?= $rem <= 0 ? 'disabled' : '' ?>
                      <?= (!empty($preBatchId) && (int)$preBatchId === (int)$b['id'] && $rem > 0) ? 'selected' : '' ?>>
                <?= e($label) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div id="slot-timing-prompt" style="margin-top:8px; padding:10px 12px; border-radius:8px; background:var(--gold-soft); border:1px solid #F3D9A4; font-size:13.5px; color:var(--ink);"></div>
        </div>

        <script>
        (function(){
          const courseEl = document.getElementById('reg_course_id');
          const typeEl = document.getElementById('reg_class_type');
          const batchEl = document.getElementById('reg_batch_id');
          const promptEl = document.getElementById('slot-timing-prompt');
          if (!courseEl || !typeEl || !batchEl || !promptEl) return;

          const isEn = <?= $lang === 'en' ? 'true' : 'false' ?>;
          const allOpts = Array.from(batchEl.options).filter(opt => opt.value !== '');

          function filterBatches(keepCurrent) {
            const cid = parseInt(courseEl.value || '0', 10);
            const cSlug = courseEl.options[courseEl.selectedIndex]?.dataset?.slug || '';
            const ctype = typeEl.value;
            if (cSlug === 'personal-mentorship' && ctype !== 'personal') {
              typeEl.value = 'personal';
            }
            const activeType = typeEl.value;
            let firstVisible = null;

            allOpts.forEach(opt => {
              const oc = parseInt(opt.dataset.course || '0', 10);
              const ot = opt.dataset.type || 'group';
              let match = false;
              if (activeType === 'personal') {
                match = (ot === 'personal');
              } else {
                // Match selected department; Kisholoy (2) & Sobujer Obhijaan (3) share combined group batches
                match = (ot === 'group') && (oc === cid || ((cid === 2 || cid === 3) && (oc === 2 || oc === 3)));
              }
              opt.hidden = !match;
              opt.style.display = match ? '' : 'none';
              if (match && !opt.disabled && !firstVisible) firstVisible = opt;
            });

            const curOpt = batchEl.options[batchEl.selectedIndex];
            if (!keepCurrent || !curOpt || !curOpt.value || curOpt.hidden || curOpt.disabled) {
              batchEl.value = firstVisible ? firstVisible.value : '';
            }
            updatePrompt();
          }

          function updatePrompt() {
            const sel = batchEl.options[batchEl.selectedIndex];
            if (!sel || !sel.value) {
              promptEl.innerHTML = isEn
                ? 'ℹ️ <strong>No specific slot selected:</strong> Tutor will contact you after approval to finalize a mutually convenient timing.'
                : 'ℹ️ <strong>নির্দিষ্ট স্লট বেছে নেওয়া হয়নি:</strong> অনুমোদনের পর শিক্ষিকা আপনার সুবিধামতো ক্লাসের সময় নির্ধারণ করবেন।';
              return;
            }
            const day = sel.dataset.day || '';
            const tm = sel.dataset.time || '';
            const rem = sel.dataset.rem || '0';
            promptEl.innerHTML = isEn
              ? `✅ <strong>Confirmed Class Timing:</strong> 📅 ${day} &nbsp;|&nbsp; ⏰ ${tm} IST &nbsp;|&nbsp; 💺 ${rem} seat(s) available`
              : `✅ <strong>নির্বাচিত ক্লাসের সময়:</strong> 📅 ${day} &nbsp;|&nbsp; ⏰ ${tm} IST &nbsp;|&nbsp; 💺 ${rem}টি আসন খালি আছে`;
          }

          courseEl.addEventListener('change', () => filterBatches(false));
          typeEl.addEventListener('change', () => filterBatches(false));
          batchEl.addEventListener('change', updatePrompt);
          filterBatches(true);
        })();
        </script>

        <div class="kit-box">
          <strong style="display:block; font-size:15px; margin-bottom:6px;">
            🛍️ <?= $lang === 'en' ? 'Optional Academy Merchandise (Add to Admission)' : 'ঐচ্ছিক অ্যাকাডেমি মার্চেন্ডাইজ (ভর্তির সাথে যোগ করুন)' ?>
          </strong>
          <p style="font-size:13px; color:var(--ink-muted); margin-bottom:12px;">
            <?= $lang === 'en'
              ? 'Select if you want to order the official T-Shirt or Uttoriyo now (you can also order later from your Student Portal).'
              : 'আপনি চাইলে ভর্তির সময় থেকেই অফিসিয়াল টি-শার্ট বা উত্তরীয় অর্ডার করতে পারেন (পরে স্টুডেন্ট পোর্টাল থেকেও কেনা যাবে)।' ?>
          </p>
          <?php if (!empty($merchProducts)): ?>
            <div style="display:grid; gap:10px;">
              <?php foreach ($merchProducts as $mp): ?>
                <?php
                  $varPrices = Merchandise::getVariationPrices($mp);
                  $firstPrice = !empty($varPrices) ? (float)reset($varPrices) : (float)$mp['price'];
                ?>
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; background:#FFF; border:1px solid var(--border); border-radius:8px; padding:10px 12px; flex-wrap:wrap;">
                  <label style="display:flex; align-items:center; gap:8px; cursor:pointer; flex:1; min-width:200px;">
                    <input type="checkbox" name="merch_product_ids[]" value="<?= (int)$mp['id'] ?>" class="reg-merch-check"
                           data-price="<?= $firstPrice ?>"
                           style="width:17px; height:17px; accent-color:var(--gold-deep);">
                    <span style="font-size:13.5px; font-weight:600;">
                      <?= e(Language::field($mp, 'name')) ?> — <strong class="font-en"><?= e(Merchandise::formatPriceDisplay($mp)) ?></strong>
                    </span>
                  </label>
                  <select name="merch_sizes[<?= (int)$mp['id'] ?>]" class="form-control reg-merch-size" data-id="<?= (int)$mp['id'] ?>" style="width:auto; padding:5px 10px; font-size:12.5px;">
                    <?php foreach ($varPrices as $ms => $msPrice): ?>
                      <option value="<?= e($ms) ?>" data-price="<?= (float)$msPrice ?>"><?= e($ms) ?> — ₹<?= format_num_lang((int)$msPrice) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              <?php endforeach; ?>
            </div>
            <div id="reg-merch-total" style="margin-top:10px; font-size:13.5px; font-weight:700; color:var(--gold-deep);"></div>
          <?php endif; ?>
        </div>

        <div style="background:#FFF8E7; border:1px solid #F3D9A4; border-radius:10px; padding:12px 14px; margin-bottom:18px; font-size:13px; line-height:1.6;">
          <strong>📜 <?= $lang === 'en' ? 'Academy Class Guidelines:' : 'অ্যাকাডেমি ক্লাস নির্দেশিকা:' ?></strong>
          <?= $lang === 'en'
            ? 'Join within 10 minutes of class start (late joiners may be marked absent). Keep camera ON during recitation and maintain an indexed poetry notebook. Over 2 months of continuous absence cancels registration.'
            : 'ক্লাস শুরু হওয়ার ১০ মিনিটের মধ্যে জয়েন করতে হবে। আবৃত্তির সময় ক্যামেরা অন রাখা ও সূচিপত্র সহ কবিতার খাতা রাখা বাধ্যতামূলক। টানা ২ মাসের বেশি অনুপস্থিত থাকলে রেজিস্ট্রেশন বাতিল বলে গণ্য হবে।' ?>
        </div>

        <script>
        (function(){
          const checks = document.querySelectorAll('.reg-merch-check');
          const sizeSels = document.querySelectorAll('.reg-merch-size');
          const out = document.getElementById('reg-merch-total');
          if (!out) return;
          const isEn = <?= $lang === 'en' ? 'true' : 'false' ?>;
          function calc(){
            let sub = 0;
            checks.forEach(c => {
              const sel = document.querySelector('.reg-merch-size[data-id="' + c.value + '"]');
              if (sel) {
                const opt = sel.options[sel.selectedIndex];
                if (opt?.dataset?.price !== undefined) {
                  c.dataset.price = opt.dataset.price;
                }
              }
              if (c.checked) {
                sub += parseFloat(c.dataset.price || '0');
              }
            });
            out.textContent = sub > 0
              ? (isEn ? `Selected Merchandise Total: ₹${sub.toFixed(0)}` : `নির্বাচিত মার্চেন্ডাইজ মোট: ₹${sub.toFixed(0)}`)
              : '';
          }
          checks.forEach(c => c.addEventListener('change', calc));
          sizeSels.forEach(s => s.addEventListener('change', calc));
        })();
        </script>

        <button type="submit" class="btn-gold"><?= e(__('submit_register')) ?></button>
      </form>

      <div class="auth-footer">
        <?= e(__('have_account')) ?> <a href="<?= e(base_url('login')) ?>"><?= e(__('student_login')) ?> →</a>
      </div>
    </div>
  </main>
</body>
</html>
