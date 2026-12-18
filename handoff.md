# Kabyankur (কাব্যাঙ্কুর) — Detailed Project Status & Session Handoff (`handoff.md`)

**Last Updated:** 2026-12-18 18:30 IST
**Repository:** `https://github.com/surelyshubham/kabyankur.git`
**Branch:** `main`
**Active Design Reference:** `design.md` (Locked to **Mockup V3 — Global Conservatory & Tiro Bangla**)
**Active Plan Reference:** `plan.md`

---

## 1. Overall Progress Snapshot (`21 / 21` Steps Completed — Phases 1–8 Complete!)

| Phase | Steps | Description | Status |
| :--- | :---: | :--- | :--- |
| **Phase 1** | **Steps 1–3** | Scaffolding, `.htaccess`, 20-Table MySQL Schema, Bilingual Engine, Auth, Master Profile & Full Mockup V3 CMS Website | **Done** |
| **Phase 2** | **Steps 4–6** | Google Calendar OAuth2, `.ics` Feed, Batch Management, Reschedules, Student Portal & 15th Fee Gate | **Done** |
| **Phase 3** | **Steps 7–10** | Digital Library, Vacation Calendar, Fee Ledger & Bangla PDFs (`mPDF`), Biannual Exams & Hybrid Certificates + QR Verify | **Done** |
| **Phase 4** | **Steps 11–13** | Welcome Kit Tracker, Support Desk, Admin Dashboard, Student Directory, Bilingual CMS, Daily Cron & Shared Hosting Guide | **Done** |
| **Phase 5** | **Step 14** | Tongue Twisters Practice (`bn`/`en`/`both`, group-scoped), In-Browser Student Voice Recording & Tutor Scoring | **Done** |
| **Phase 6** | **Step 15** | Events Hub (`/events`, `/events/{slug}`), Multiple Partners, Student Discount, Seat/Deadline Limits, Google Maps & Cashfree Auto-Payment | **Done** |
| **Phase 7** | **Step 16** | Official 4 Divisions & Mon–Sun Schedule, 10 Vacations, 19 Tongue Twisters + Monthly Points Ledger, Paid Merchandise Store + Admission Add-ons, Configurable 30-min Personal Slots, Rule 11 Break/Cancellation Policy, 10-Min Warning Notice, Student Support Form & `/admin/settings` | **Done** |
| **Phase 8** | **Steps 17–21** | Merchandise CSS/Layout Fix & Zero Delivery Charge, Batch Roster & Live Attendance (`/admin/batches/{id}`), Student Profile Board Certificate Upload & Attendance (`/admin/students/{id}`), Backdated Past Events & Event-Wise Gallery (`/gallery`, `/admin/gallery`) — **107/107 Playwright E2E Passed** | **Done** |
| **Phase 9** | **Step 22** | Cashfree Legal Business Name (`Kabyankur Recitation Academy`), Pure-PHP SMTP (`MailService`), Two-Step Student Verification (Email Verify + Admin Approval), Admin Registration/Inquiry Alerts & Bulk Student CSV Import — **112/112 Playwright E2E Passed** | **Done** |
| **Phase 10** | **Step 23** | Admin Department Image & Homepage Visibility Controls (`/admin/batches`), Real Google Business Profile (GMB) Reviews Manager (`/admin/cms` + `home.php`), Icon-Only Floating WhatsApp Widget — **112/112 Playwright E2E Passed** | **Done** |
| **Phase 11** | **Step 24** | Horizontal GMB Reviews Slider + Admin-Managed Tutor Voice Samples (`voice_samples` table, MP3/Audio upload in `/admin/cms`, real `<audio>` player on `home.php`) — **112/112 Playwright E2E Passed** | **Done** |
| **Phase 12** | **Step 25** | Review Screenshots Gallery (`reviews.screenshot_url`) + Admin Upload & Horizontal Slider on `/` — **112/112 Playwright E2E Passed** | **Done** |
| **Phase 13** | **Step 26** | Live Teacher Batch & Slot Timing Selector on `/register` (filtered by Department & Group/1-on-1, live seats left, `#slot-timing-prompt` confirmation, deep-link pre-selection from `/` and `/slots`, `students.batch_id` persistence & admin notification) — **113/113 Playwright E2E Passed** | **Done** |
| **Phase 14** | **Step 27** | Targeted Evening Class Announcements (`all`, `batch`, `personal` 1-on-1, `student` multi-select specialized students, `course`) with Class Date/Time fields, Admin Published Notices Table + Delete (`/admin/announcements/delete/{id}`), Student Audience Badges, Post-15th 10-Min Warning Fix (`views/student/announcements.php`), & `database/migration_phase14.sql` — **115/115 Playwright E2E Passed** | **Done** |
| **Phase 15** | **Step 28** | English Set as Default Main Site Language (`DEFAULT_LANG = 'en'` in `config/constants.php`), Removed Bangla Name Input (`name_bn`) From Student Registration (`views/auth/register.php`, auto-populated fallback in `AuthController` & `Student`), & Fixed Email Verification/Approval Absolute URLs via `abs_url()` (`app/Helpers/functions.php`) — **117/117 Playwright E2E Passed** | **Done** |
| **Phase 16** | **Step 29** | Unlimited Inch-Based Merchandise Variations & Price Range (`max_price` + `size_prices_json` in `schema.sql` & `migration_phase16.sql`), Admin `+ Add Variation` Builder (`24"`, `26"`, `28"` = ₹350; `30"`, `32"`, `34"`, `36"` = ₹400), Live Range Display (`₹350 – ₹400`), & Live Size Price Switching on `/register` and `/student/merchandise` — **117/117 Playwright E2E Passed** | **Done** |
| **Phase 17** | **Step 30** | Courier Tracking URL (`tracking_url` column on `merchandise_orders` & `welcome_kits` in `schema.sql` & `database/migration_phase17.sql`), Admin Tracking URL input in `/admin/merchandise` & `/admin/welcome-kits`, & clickable `🚚 Track Package ↗` button in `/student/merchandise` & `/student/welcome-kit` — **118/118 Playwright E2E Passed** | **Done** |

---

## 2. Files Created / Modified in Phase 4 & Phase 5
- `database/migration_tongue_twisters.sql` & `database/schema.sql` — Added `tongue_twisters` and `tongue_twister_submissions` tables.
- `app/Models/TongueTwister.php`, `app/Controllers/TongueTwisterController.php`, `views/admin/tongue_twisters.php`, `views/student/tongue_twisters.php` — Admin Tongue Twister creator (language dropdown `bn`/`en`/`both`, group batch assignment, reference audio upload), Student in-browser `MediaRecorder` recording & upload, and Admin audio playback + scoring/feedback.
- `app/Models/WelcomeKit.php`, `app/Controllers/WelcomeKitController.php`, `views/student/welcome_kit.php`, `views/admin/welcome_kits.php` — Size summary counts, Pending/Dispatched/Delivered status + courier tracking.
- `app/Models/SupportTicket.php`, `app/Controllers/SupportController.php`, `views/admin/support_inbox.php` — Student & visitor support desk with email replies.
- `app/Controllers/AdminController.php`, `views/admin/dashboard.php`, `views/admin/students/index.php`, `views/admin/announcements.php`, `views/admin/cms/edit_page.php`, `views/layouts/admin.php` — KPIs, Active/Inactive/Unpaid student status tabs & 1-click Activate/Deactivate toggle, Upcoming Birthdays widget (Today / 24h / 48h / Next 7 days), Student Directory with filters, Targeted Announcements & Meet Publisher, Bilingual CMS editor.
- `scripts/cron_daily.php` — Daily cPanel cron job (monthly invoice generation, 14th fee reminder, 16th overdue flagging, and 48h / 24h / same-day student birthday email alerts to tutor).
- `docs/SHARED_HOSTING_SETUP.md` — Complete cPanel upload, DB import, permissions, and cron setup guide.
- `index.php` — Wired all Phase 4 routes.

---

## 3. Deployment Readiness Checklist
1. Update `config/config.php` with production MySQL credentials, SMTP credentials, and Google OAuth keys.
2. Upload project files to `public_html/` (excluding `.git/` and `docs/`).
3. Ensure `database/schema.sql`, `database/seed.sql`, and incremental migrations (through `database/migration_phase17.sql`) are imported into MySQL.
4. Set `0755` permissions on `public/uploads/` and `storage/`.
5. Configure daily cPanel cron job pointing to `scripts/cron_daily.php`.
