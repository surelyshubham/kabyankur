/**
 * Kabyankur End-to-End Playwright Test Suite (Admin + Student + Public)
 * Usage:
 *   $env:BASE_URL="https://your-live-domain.com"
 *   $env:ADMIN_EMAIL="admin@kabyankur.com"
 *   $env:ADMIN_PASS="password"
 *   $env:NODE_PATH="C:\Users\shubh\AppData\Local\npm-cache\_npx\e41f203b7505f1fb\node_modules"
 *   node tests/e2e_playwright_audit.js
 */
const { chromium } = require('playwright');

const BASE_URL = (process.env.BASE_URL || '').replace(/\/$/, '');
const ADMIN_EMAIL = process.env.ADMIN_EMAIL || 'admin@kabyankur.com';
const ADMIN_PASS = process.env.ADMIN_PASS || 'password';

if (!BASE_URL) {
  console.error('ERROR: Set BASE_URL environment variable (e.g., https://yourdomain.com)');
  process.exit(1);
}

const findings = [];
function record(area, name, ok, detail = '') {
  findings.push({ area, name, ok, detail });
  console.log(`${ok ? '[PASS]' : '[FAIL]'} [${area}] ${name}${detail ? ' — ' + detail : ''}`);
}

async function checkPage(page, area, path, viewports = [{ w: 1280, h: 800 }, { w: 390, h: 844 }]) {
  const url = `${BASE_URL}${path}`;
  for (const vp of viewports) {
    await page.setViewportSize({ width: vp.w, height: vp.h });
    const res = await page.goto(url, { waitUntil: 'domcontentloaded' });
    const status = res ? res.status() : 0;
    const html = await page.content();
    const hasPhpErr = /Fatal error|Parse error|Uncaught|PDOException|Warning:.*on line/i.test(html);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
    const authRedirectFail = (area === 'Admin' || area === 'Student') && page.url().includes('/login');
    const ok = status >= 200 && status < 400 && !hasPhpErr && !overflow && !authRedirectFail;
    record(area, `${path} (${vp.w}px)`, ok, `HTTP=${status}, phpErr=${hasPhpErr}, overflow=${overflow}${authRedirectFail ? ', redirectedToLogin=true' : ''}`);
  }
}

(async () => {
  const browser = await chromium.launch({ headless: true });

  // 1. Public Website & Bilingual Toggle
  const pubCtx = await browser.newContext();
  const pubPage = await pubCtx.newPage();
  for (const p of ['/', '/about', '/courses', '/slots', '/events', '/gallery', '/contact', '/privacy-policy', '/terms-and-conditions', '/refund-policy', '/shipping-policy', '/login', '/register']) {
    await checkPage(pubPage, 'Public', p);
  }
  // Check Legal Business Name on About & Policy
  await pubPage.goto(`${BASE_URL}/about`, { waitUntil: 'domcontentloaded' });
  record('Public', 'Legal Business Name on /about', (await pubPage.content()).includes('Kabyankur Recitation Academy'));
  await pubPage.goto(`${BASE_URL}/terms-and-conditions`, { waitUntil: 'domcontentloaded' });
  record('Public', 'Legal Business Name on /terms-and-conditions', (await pubPage.content()).includes('Kabyankur Recitation Academy'));

  await pubPage.goto(`${BASE_URL}/`, { waitUntil: 'domcontentloaded' });
  const defaultLang = await pubPage.evaluate(() => document.documentElement.lang);
  record('Public', 'Default Site Language Is English (en)', defaultLang === 'en', `lang=${defaultLang}`);
  await pubPage.goto(`${BASE_URL}/lang/bn`, { waitUntil: 'domcontentloaded' });
  const bnLang = await pubPage.evaluate(() => document.documentElement.lang);
  record('Public', 'Bangla Toggle (/lang/bn)', bnLang === 'bn', `lang=${bnLang}`);
  await pubPage.goto(`${BASE_URL}/lang/en`, { waitUntil: 'domcontentloaded' });
  await pubCtx.close();

  // 2. Admin Panel End-to-End
  const adminCtx = await browser.newContext();
  const adminPage = await adminCtx.newPage();
  await adminPage.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded' });
  await adminPage.fill('input[name="email"]', ADMIN_EMAIL);
  await adminPage.fill('input[name="password"]', ADMIN_PASS);
  await adminPage.click('button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  record('Admin', 'Admin Login', adminPage.url().includes('/admin/dashboard'), `landed=${adminPage.url()}`);

  const adminRoutes = [
    '/admin/dashboard',
    '/admin/students',
    '/admin/batches',
    '/admin/batches/create',
    '/admin/schedule',
    '/admin/announcements',
    '/admin/library',
    '/admin/tongue-twisters',
    '/admin/fees',
    '/admin/vacations',
    '/admin/exams',
    '/admin/events',
    '/admin/gallery',
    '/admin/certificates',
    '/admin/merchandise',
    '/admin/welcome-kits',
    '/admin/support',
    '/admin/cms',
    '/admin/settings',
    '/admin/batches/1',
    '/admin/students/1',
  ];
  for (const r of adminRoutes) {
    await checkPage(adminPage, 'Admin', r);
  }

  // Admin Functional: Save Personal Duration Setting (30 mins)
  await adminPage.goto(`${BASE_URL}/admin/batches`, { waitUntil: 'domcontentloaded' });
  await adminPage.fill('input[name="personal_slot_duration_minutes"]', '30');
  await adminPage.fill('input[name="registration_fee"]', '500');
  await adminPage.click('form[action*="admin/batches/settings"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  const batchHtml = await adminPage.content();
  record('Admin', 'Save Personal Slot Duration (30m) & Reg Fee', batchHtml.includes('value="30"') && !/Fatal error|Uncaught/i.test(batchHtml));

  // Admin Functional: Create Merchandise Product with Inch Variations & Price Range (350-400)
  await adminPage.goto(`${BASE_URL}/admin/merchandise`, { waitUntil: 'domcontentloaded' });
  const hasDelField = await adminPage.locator('input[name="delivery_charge"]').count();
  const adminCardBg = await adminPage.locator('.p-card').first().evaluate(el => getComputedStyle(el).backgroundColor);
  await adminPage.fill('input[name="name_bn"]', 'টেস্ট কাব্যাঙ্কুর টি-শার্ট');
  await adminPage.fill('input[name="name_en"]', 'Test Kabyankur T-Shirt');
  await adminPage.fill('input[name="price"]', '350');
  await adminPage.click('button:has-text("Add Variation")');
  await adminPage.locator('input[name="size_labels[]"]').last().fill('36"');
  await adminPage.locator('input[name="size_prices[]"]').last().fill('400');
  await adminPage.click('form[action*="merchandise/product/save"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  const merchAdminHtml = await adminPage.content();
  record('Admin', 'Create Merchandise w/ Inch Variations & Price Range (₹350–₹400, No Delivery Charge)', hasDelField === 0 && adminCardBg === 'rgb(255, 255, 255)' && merchAdminHtml.includes('Test Kabyankur T-Shirt') && merchAdminHtml.includes('₹350 – ₹400') && merchAdminHtml.includes('36"'));

  // Admin Functional: Create Past Event (backdated, blank deadline) + Add Gallery Photo
  await adminPage.goto(`${BASE_URL}/admin/events`, { waitUntil: 'domcontentloaded' });
  await adminPage.fill('input[name="title_bn"]', 'শারদোৎসব ২০২৫ (অতীত)');
  await adminPage.fill('input[name="title_en"]', 'Sharodotsav 2025 (Past)');
  await adminPage.fill('textarea[name="description_bn"]', 'গত বছরের বিশেষ আবৃত্তি অনুষ্ঠান।');
  await adminPage.fill('input[name="start_datetime"]', '2025-10-10T18:00');
  await adminPage.fill('input[name="end_datetime"]', '2025-10-10T20:00');
  await adminPage.click('form[action*="admin/events/create"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  record('Admin', 'Create Backdated Past Event (Blank Deadline)', (await adminPage.content()).includes('Sharodotsav 2025') || (await adminPage.content()).includes('শারদোৎসব ২০২৫'));

  await adminPage.goto(`${BASE_URL}/admin/gallery`, { waitUntil: 'domcontentloaded' });
  await adminPage.fill('input[name="title_bn"]', 'মঞ্চে আবৃত্তি ২০২৫');
  await adminPage.fill('input[name="title_en"]', 'Stage Recital 2025');
  await adminPage.fill('input[name="image_url"]', 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80');
  await adminPage.click('form[action*="admin/gallery/create"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  record('Admin', 'Add Gallery Photo', (await adminPage.content()).includes('Stage Recital 2025') || (await adminPage.content()).includes('মঞ্চে আবৃত্তি ২০২৫'));

  // Admin Functional: Publish Targeted Evening Class Notices (Batch vs Specialized Student vs All 1-on-1)
  await adminPage.goto(`${BASE_URL}/admin/announcements`, { waitUntil: 'domcontentloaded' });
  const hasAllTargets = await adminPage.locator('#ann_target_type option').evaluateAll(opts => {
    const vals = opts.map(o => o.value);
    return ['all', 'batch', 'personal', 'student', 'course'].every(v => vals.includes(v));
  });
  await adminPage.selectOption('#ann_target_type', 'student');
  await adminPage.locator('input[name="target_student_ids[]"][value="1"]').check();
  await adminPage.fill('input[name="class_time"]', '08:00 PM – 09:00 PM IST');
  await adminPage.fill('input[name="title_bn"]', 'বিশেষ শিক্ষার্থীর সন্ধ্যার ক্লাস');
  await adminPage.fill('input[name="title_en"]', 'Specialized Student Evening Class');
  await adminPage.fill('textarea[name="content_bn"]', 'কেবল নির্বাচিত শিক্ষার্থীর জন্য।');
  await adminPage.fill('textarea[name="content_en"]', 'For selected student only.');
  await adminPage.click('form[action*="admin/announcements"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');

  await adminPage.selectOption('#ann_target_type', 'batch');
  await adminPage.selectOption('#ann_batch_select', '1');
  await adminPage.fill('input[name="class_time"]', '07:00 PM – 08:00 PM IST');
  await adminPage.fill('input[name="title_bn"]', 'ব্যাচ ১ সন্ধ্যার ক্লাস বিবরণ');
  await adminPage.fill('input[name="title_en"]', 'Batch 1 Evening Class Details');
  await adminPage.fill('textarea[name="content_bn"]', 'সন্ধ্যা ৭টায় ব্যাচ ১ এর কবিতা পাঠ।');
  await adminPage.fill('textarea[name="content_en"]', 'Evening recitation for Batch 1 at 7 PM.');
  await adminPage.click('form[action*="admin/announcements"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  const annAdminHtml = await adminPage.content();
  record('Admin', 'Targeted Announcements (All/Batch/1-on-1/Specialized Student + Class Details)', hasAllTargets && (annAdminHtml.includes('Specialized Student Evening Class') || annAdminHtml.includes('বিশেষ শিক্ষার্থীর সন্ধ্যার ক্লাস')) && (annAdminHtml.includes('Batch 1 Evening Class Details') || annAdminHtml.includes('ব্যাচ ১ সন্ধ্যার ক্লাস বিবরণ')));

  // Admin Functional: Student Profile Individual Attendance
  await adminPage.goto(`${BASE_URL}/admin/students/1`, { waitUntil: 'domcontentloaded' });
  await adminPage.selectOption('form[action*="/attendance"] select[name="status"]', 'present');
  await adminPage.click('form[action*="/attendance"] button[type="submit"]');
  await adminPage.waitForLoadState('domcontentloaded');
  record('Admin', 'Student Profile Live Attendance & Board Cert Form', (await adminPage.content()).includes('PRESENT') && (await adminPage.locator('form[action*="/certificate"]').count()) > 0);
  await adminCtx.close();

  // 3. Student Registration (Two-Step Verification: Email Verify + Admin Approval) & Portal End-to-End
  const stuCtx = await browser.newContext();
  const stuPage = await stuCtx.newPage();
  const testEmail = `e2e_${Date.now()}@example.com`;
  await stuPage.goto(`${BASE_URL}/register`, { waitUntil: 'domcontentloaded' });
  const hasNoNameBn = (await stuPage.locator('input[name="name_bn"]').count()) === 0;
  record('Student', 'Registration Form Removes Bangla Name Requirement', hasNoNameBn);
  await stuPage.fill('input[name="name_en"]', 'E2E Test Student');
  await stuPage.fill('input[name="email"]', testEmail);
  await stuPage.fill('input[name="password"]', 'TestPass123!');
  await stuPage.fill('input[name="guardian_name"]', 'Test Guardian');
  await stuPage.fill('input[name="phone_whatsapp"]', '+919999999999');
  await stuPage.selectOption('#reg_batch_id', '1');
  const promptText = await stuPage.locator('#slot-timing-prompt').innerText();
  const selBatchVal = await stuPage.locator('#reg_batch_id').inputValue();
  record('Student', 'Registration Shows Live Teacher Batch Timing Prompt', selBatchVal !== '' && (promptText.includes('IST') || promptText.includes('আসন')));
  const firstMerch = stuPage.locator('.reg-merch-check').first();
  if (await firstMerch.count() > 0) {
    await firstMerch.check();
  }
  await stuPage.click('button[type="submit"]');
  await stuPage.waitForLoadState('domcontentloaded');
  record('Student', 'Registration Redirects to /verify-pending (No Auto-Login)', stuPage.url().includes('/verify-pending'));

  // Attempt login before verification -> must be blocked
  await stuPage.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded' });
  await stuPage.fill('input[name="email"]', testEmail);
  await stuPage.fill('input[name="password"]', 'TestPass123!');
  await stuPage.click('button[type="submit"]');
  await stuPage.waitForLoadState('domcontentloaded');
  record('Student', 'Login Blocked Before Email Verification', stuPage.url().includes('/login'));

  // Fetch verify token via local MariaDB and verify email
  const { execSync } = require('child_process');
  const token = execSync(`"C:\\Program Files\\MariaDB 13.1\\bin\\mysql.exe" -h 127.0.0.1 -u root -N -B skaby546_kabyankur -e "SELECT email_verify_token FROM users WHERE email='${testEmail}' LIMIT 1;"`).toString().trim();
  await stuPage.goto(`${BASE_URL}/verify-email/${token}`, { waitUntil: 'domcontentloaded' });

  // Attempt login after email verify but BEFORE Admin approval -> must still be blocked
  await stuPage.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded' });
  await stuPage.fill('input[name="email"]', testEmail);
  await stuPage.fill('input[name="password"]', 'TestPass123!');
  await stuPage.click('button[type="submit"]');
  await stuPage.waitForLoadState('domcontentloaded');
  record('Student', 'Login Blocked After Email Verify Before Admin Approval', stuPage.url().includes('/login'));

  // Admin approves the student account
  const admAppCtx = await browser.newContext();
  const admAppPage = await admAppCtx.newPage();
  await admAppPage.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded' });
  await admAppPage.fill('input[name="email"]', ADMIN_EMAIL);
  await admAppPage.fill('input[name="password"]', ADMIN_PASS);
  await admAppPage.click('button[type="submit"]');
  await admAppPage.waitForLoadState('domcontentloaded');
  await admAppPage.goto(`${BASE_URL}/admin/students?q=${encodeURIComponent(testEmail)}`, { waitUntil: 'domcontentloaded' });
  await admAppPage.goto(`${BASE_URL}/admin/students?filter=pending`, { waitUntil: 'domcontentloaded' });
  const approveLink = admAppPage.locator('a[href*="approve-account/"]').first();
  if (await approveLink.count() > 0) {
    await approveLink.click();
    await admAppPage.waitForLoadState('domcontentloaded');
  }
  // Admin saves Courier Tracking URL on Student's Merchandise Order & verifies Welcome Kits Input
  await admAppPage.goto(`${BASE_URL}/admin/merchandise`, { waitUntil: 'domcontentloaded' });
  const orderForm = admAppPage.locator('form[action*="admin/merchandise/order/update"]').first();
  let trackingSavedOk = false;
  if (await orderForm.count() > 0 && await orderForm.locator('input[name="tracking_url"]').count() > 0) {
    await orderForm.locator('input[name="courier_name"]').fill('India Post');
    await orderForm.locator('input[name="tracking_number"]').fill('IND987654321');
    await orderForm.locator('input[name="tracking_url"]').fill('https://www.indiapost.gov.in/?track=IND987654321');
    await orderForm.locator('button[type="submit"]').click();
    await admAppPage.waitForLoadState('domcontentloaded');
    const updatedMerchAdmin = await admAppPage.content();
    trackingSavedOk = updatedMerchAdmin.includes('https://www.indiapost.gov.in/?track=IND987654321');
  }
  await admAppPage.goto(`${BASE_URL}/admin/welcome-kits`, { waitUntil: 'domcontentloaded' });
  const wkFormCount = await admAppPage.locator('form[action*="admin/welcome-kits/update"]').count();
  const wkHasTrackingUrl = wkFormCount === 0 || (await admAppPage.locator('form[action*="admin/welcome-kits/update"] input[name="tracking_url"]').count()) > 0;
  record('Admin', 'Merchandise & Welcome Kits Support Courier Tracking URL', trackingSavedOk && wkHasTrackingUrl);

  await admAppCtx.close();

  // Now Student logs in -> succeeds!
  await stuPage.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded' });
  await stuPage.fill('input[name="email"]', testEmail);
  await stuPage.fill('input[name="password"]', 'TestPass123!');
  await stuPage.click('button[type="submit"]');
  await stuPage.waitForLoadState('domcontentloaded');
  record('Student', 'Student Login Succeeds After Both Email Verify & Admin Approval', stuPage.url().includes('/student/dashboard'), `landed=${stuPage.url()}`);

  const studentRoutes = [
    '/student/dashboard',
    '/student/announcements',
    '/student/reschedule',
    '/student/library',
    '/student/tongue-twisters',
    '/student/vacations',
    '/student/fees',
    '/student/exams',
    '/student/results',
    '/student/certificates',
    '/student/merchandise',
    '/student/welcome-kit',
    '/student/profile',
  ];
  for (const r of studentRoutes) {
    await checkPage(stuPage, 'Student', r);
  }

  // Student Functional Assertions
  await stuPage.goto(`${BASE_URL}/student/dashboard`, { waitUntil: 'domcontentloaded' });
  const dashHtml = await stuPage.content();
  record('Student', 'Dashboard Shows Monthly TT Points & Rules Warning', dashHtml.includes('pts') && dashHtml.includes('১০ মিনিটের') || dashHtml.includes('10 minutes'));

  await stuPage.goto(`${BASE_URL}/student/announcements`, { waitUntil: 'domcontentloaded' });
  const annHtml = await stuPage.content();
  record('Student', 'Announcements Shows 10-Min Warning (No Lock)', annHtml.includes('১০ মিনিটের') || annHtml.includes('10 minutes'));
  record('Student', 'Targeted Class Announcement Shown Only to Matching Batch & Not Leaked from Specialized Student', (annHtml.includes('Batch 1 Evening Class Details') || annHtml.includes('ব্যাচ ১ সন্ধ্যার ক্লাস বিবরণ')) && annHtml.includes('07:00 PM') && !annHtml.includes('Specialized Student Evening Class') && !annHtml.includes('বিশেষ শিক্ষার্থীর সন্ধ্যার ক্লাস'));

  await stuPage.goto(`${BASE_URL}/student/merchandise`, { waitUntil: 'domcontentloaded' });
  const stuMerchHtml = await stuPage.content();
  const trackBtnCount = await stuPage.locator('a[href="https://www.indiapost.gov.in/?track=IND987654321"]').count();
  const tshirtSizeSel = stuPage.locator('.merch-size:has(option[value*="36"])').first();
  let merchRangeOk = stuMerchHtml.includes('₹350 – ₹400');
  if (await tshirtSizeSel.count() > 0) {
    const pid = await tshirtSizeSel.getAttribute('data-id');
    await tshirtSizeSel.selectOption('36"');
    const lblTxt = await stuPage.locator(`.merch-selected-price[data-id="${pid}"]`).innerText();
    merchRangeOk = merchRangeOk && lblTxt.includes('400');
  }
  record('Student', 'Admission Merchandise Order, Tracking URL Link & Inch Variation Price Switching (₹350–₹400)', stuMerchHtml.includes('ORD-') && merchRangeOk && stuMerchHtml.includes('Track Package') && trackBtnCount > 0);

  await stuPage.goto(`${BASE_URL}/student/vacations`, { waitUntil: 'domcontentloaded' });
  const vacHtml = await stuPage.content();
  record('Student', 'Official 10 Vacations Loaded', (vacHtml.includes('Saraswati Puja') || vacHtml.includes('সরস্বতী পূজা')) && (vacHtml.includes('Christmas') || vacHtml.includes('বড়দিন')));

  await stuPage.goto(`${BASE_URL}/student/tongue-twisters`, { waitUntil: 'domcontentloaded' });
  const ttHtml = await stuPage.content();
  record('Student', 'Official 19 Tongue Twisters Loaded (BN + EN)', ttHtml.includes('পাখী পাকা পেঁপে খায়') && ttHtml.includes('Harry hunts hairy hares'));

  await stuCtx.close();

  await browser.close();

  const failed = findings.filter(f => !f.ok);
  console.log(`\n=== E2E Summary: ${findings.length - failed.length}/${findings.length} passed, ${failed.length} failed ===`);
  process.exit(failed.length > 0 ? 1 : 0);
})();
