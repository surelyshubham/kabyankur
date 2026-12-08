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
    const ok = status >= 200 && status < 400 && !hasPhpErr && !overflow;
    record(area, `${path} (${vp.w}px)`, ok, `HTTP=${status}, phpErr=${hasPhpErr}, overflow=${overflow}`);
  }
}

(async () => {
  const browser = await chromium.launch({ headless: true });

  // 1. Public Website & Bilingual Toggle
  const pubCtx = await browser.newContext();
  const pubPage = await pubCtx.newPage();
  for (const p of ['/', '/about', '/courses', '/slots', '/contact', '/login', '/register']) {
    await checkPage(pubPage, 'Public', p);
  }
  await pubPage.goto(`${BASE_URL}/lang/en`, { waitUntil: 'domcontentloaded' });
  const enLang = await pubPage.evaluate(() => document.documentElement.lang);
  record('Public', 'English Toggle (/lang/en)', enLang === 'en', `lang=${enLang}`);
  await pubPage.goto(`${BASE_URL}/lang/bn`, { waitUntil: 'domcontentloaded' });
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
    '/admin/certificates',
    '/admin/welcome-kits',
    '/admin/support',
    '/admin/cms',
  ];
  for (const r of adminRoutes) {
    await checkPage(adminPage, 'Admin', r);
  }
  await adminCtx.close();

  // 3. Student Registration & Portal End-to-End
  const stuCtx = await browser.newContext();
  const stuPage = await stuCtx.newPage();
  const testEmail = `e2e_${Date.now()}@example.com`;
  await stuPage.goto(`${BASE_URL}/register`, { waitUntil: 'domcontentloaded' });
  await stuPage.fill('input[name="name_bn"]', 'টেস্ট শিক্ষার্থী');
  await stuPage.fill('input[name="name_en"]', 'E2E Test Student');
  await stuPage.fill('input[name="email"]', testEmail);
  await stuPage.fill('input[name="password"]', 'TestPass123!');
  await stuPage.fill('input[name="guardian_name"]', 'Test Guardian');
  await stuPage.fill('input[name="phone_whatsapp"]', '+919999999999');
  await stuPage.click('button[type="submit"]');
  await stuPage.waitForLoadState('domcontentloaded');
  record('Student', 'Student Registration & Auto-Login', stuPage.url().includes('/student/dashboard'), `landed=${stuPage.url()}`);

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
    '/student/welcome-kit',
    '/student/profile',
  ];
  for (const r of studentRoutes) {
    await checkPage(stuPage, 'Student', r);
  }
  await stuCtx.close();

  await browser.close();

  const failed = findings.filter(f => !f.ok);
  console.log(`\n=== E2E Summary: ${findings.length - failed.length}/${findings.length} passed, ${failed.length} failed ===`);
  process.exit(failed.length > 0 ? 1 : 0);
})();
