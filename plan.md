# Kabyankur (কাব্যাঙ্কুর) — Step-by-Step Implementation Plan (`plan.md`)

> **Tech Stack:** Vanilla HTML5, CSS3, ES6 JavaScript + PHP 8.x (Modular MVC) + MySQL (UTF8MB4) — 100% compatible with standard cPanel/Shared Hosting.
> **Design Reference:** Strictly follows `design.md` (Mockup V3 — Global Conservatory & Tiro Bangla).
> **Rule:** Execute steps sequentially, verify each step before marking `[x]`, and update `handoff.md` after every step.

---

## Phase 1: Foundation, Database & Core Engine
- [x] **Step 1: Project Scaffolding, `.htaccess` Routing & MySQL Schema**
  - Create directory structure (`app/Core`, `app/Controllers`, `app/Models`, `app/Services`, `app/Helpers`, `config`, `database`, `lang`, `views`, `public/css`, `public/js`, `public/uploads`, `storage/invoices`, `storage/certificates`, `scripts`).
  - Create root `.htaccess` (clean URL routing to `index.php`, block direct access to `config/`, `app/`, `database/`, `storage/`).
  - Create `public/uploads/.htaccess` (disable PHP/script execution).
  - Create `config/config.php`, `config/constants.php`, `config/database.php` (PDO MySQL `utf8mb4_unicode_ci`).
  - Create `app/Core/Router.php`, `app/Core/Controller.php`, `app/Core/View.php`, and `index.php` entry point.
  - Write complete `database/schema.sql` (all 19 tables) and `database/seed.sql` (default admin, sample courses, batches, CMS pages).

- [x] **Step 2: Bilingual Engine, Auth System & Unified Student Master Profile**
  - Build `app/Core/Language.php`, `lang/bn.php`, `lang/en.php`, and global `__()` helper with automatic fallback to Bangla (`bn` default).
  - Build `app/Helpers/functions.php` (CSRF, sanitize, flash messages, redirect) and `app/Helpers/bengali_numbers.php` (`en2bn_num()`).
  - Build `app/Core/Auth.php` (session login, `bcrypt`, role guards for `admin` and `student`).
  - Build `app/Models/Student.php` with Master Profile (`REC-YYYY-XXX` ID generator, photo upload validation, guardian, hometown, address, WhatsApp, email, welcome kit fields).
  - Build `app/Controllers/AuthController.php` and responsive `views/auth/login.php`, `views/auth/register.php`.

- [x] **Step 3: Shared Design CSS & Public Website (CMS-Managed)**
  - Extract Mockup V3 styles into `public/css/style.css` and `public/js/app.js` matching `design.md` (`Tiro Bangla` + `Plus Jakarta Sans`, mobile drawer, responsive breakpoints).
  - Build `app/Models/CmsContent.php`, `app/Models/Batch.php`, `app/Models/SupportTicket.php`.
  - Build `app/Controllers/HomeController.php` and `views/layouts/public.php`.
  - Build public views: `home.php` (Mockup V3 layout wired to live DB), `about.php`, `courses.php` (syllabus, fees, 2 exams/year overview, welcome kit), `slots.php` (live seat counts + direct enroll), and `contact.php` (pre-enrollment inquiry / alternate slot request form).

---

## Phase 2: Scheduling, Google Calendar & Student Portal Core
- [x] **Step 4: Tutor Google Calendar OAuth Sync & Batch/Slot Management**
  - Build `app/Services/GoogleCalendarService.php` (pure-PHP cURL OAuth2 refresh token flow + event CRUD).
  - Build `app/Controllers/GoogleCalendarController.php` (Tutor OAuth connect/callback + Student optional Google sync & `.ics` WebCal feed).
  - Build `app/Models/Batch.php` & `app/Controllers/BatchController.php` (Group batches & Personal 1-on-1 slots, seat limits, calendar conflict check).
  - Build Admin batch/slot management views (`views/admin/batches/`).

- [x] **Step 5: Class Reschedule, Cancellation & 1-on-1 Absence Workflow**
  - Build `app/Models/ClassSession.php`, `app/Models/SessionRequest.php`, and `app/Services/MailService.php` (PHPMailer/SMTP wrapper).
  - Build `app/Controllers/ClassScheduleController.php`:
    - Tutor 1-click "Mark Class Off (Cancelled)" or "Reschedule" on Group/Personal sessions (auto-updates Google Calendar, posts highlighted Announcement banner, emails affected students).
    - Student 1-on-1 absence / alternate slot request form + Tutor 1-click Approve/Reject workflow.

- [x] **Step 6: Student Portal Shell, Dashboard, Announcements & 15th Fee Gate**
  - Build `public/css/portal.css` & `public/js/portal.js` adhering to `design.md`.
  - Build `views/layouts/student.php` (responsive sidebar + mobile drawer + language toggle).
  - Build `app/Models/Announcement.php` and `FeeGate` helper (`isMeetLinkAllowed($studentId)` enforcing 15th-of-the-month unpaid lockout + Grace Override check).
  - Build `app/Controllers/StudentController.php` and views: `dashboard.php` (fee status, upcoming classes, notices, open exams), `announcements.php` (smart Google Meet URL vs Paywall banner), `profile.php` (contact updates + certificate-critical fields locked behind admin approval).

---

## Phase 3: Learning Resources, Billing & Assessments
- [x] **Step 7: Digital Library (YouTube, Google Drive Audio & Poem Lyrics)**
  - Build `app/Models/LibraryItem.php` and `app/Controllers/LibraryController.php`.
  - Build `views/student/library.php` (course/batch-scoped tabs: embedded unlisted YouTube videos, Google Drive audio player, clean Bangla/English Poem Lyrics reader, Drive PDF viewer).
  - Build `views/admin/library/` CRUD manager (publish/unpublish, tag by course/batch).

- [x] **Step 8: Vacation & Annual Holiday Calendar**
  - Build `app/Models/Vacation.php` and `app/Controllers/VacationController.php`.
  - Build `views/student/vacations.php` (bilingual holiday calendar) and `views/admin/vacations.php` (manage breaks, auto-mark coinciding sessions as "No Class / Holiday", optional school-wide notice).

- [x] **Step 9: Fee Payments, Invoicing Ledger & Bangla PDF Generator**
  - Bundle/configure `mPDF` with Bengali TTF (`Tiro Bangla` / `Hind Siliguri`) and `useOTL => 0xFF` in `app/Services/PdfService.php`.
  - Build `views/pdf/invoice.php` (Bangla/English invoice template).
  - Build `app/Models/FeeInvoice.php`, `app/Services/PaymentService.php`, `app/Controllers/FeeController.php` (Online gateway checkout + webhook, offline UPI/cash manual entry, Grace Override toggle).
  - Build `views/student/fees.php` (pay now, payment history, PDF invoice download) and `views/admin/fees/` (monthly tracker, manual entry, grace override).

- [x] **Step 10: Biannual Exams, Results & Hybrid Certificate Engine**
  - Build `app/Models/Exam.php`, `ExamRegistration.php`, `ExamResult.php`, `Certificate.php`.
  - Build `app/Controllers/ExamController.php` & `CertificateController.php`.
  - Build `views/student/exams/` (Term 1 & Term 2 biannual cycles, pre-filled registration forms, optional exam fee), `views/student/results.php` (marks, grade, distinction, tutor remarks, downloadable result sheet), `views/student/certificates.php`.
  - Build `views/pdf/certificate_template.php` (Landscape A4 ornate certificate with QR code) + public `/verify-certificate/{cert_no}` verification route.
  - Build `views/admin/exams/` & `views/admin/certificates/` (exam builder, bulk/individual marks entry, auto-generate certificates + manual PDF/image upload).

---

## Phase 4: Operations, Admin CMS & Shared Hosting Deployment
- [x] **Step 11: Welcome Kit Tracker & Support Desk System**
  - Build `app/Models/WelcomeKit.php` & `SupportTicket.php`, `WelcomeKitController.php` & `SupportController.php`.
  - Build `views/student/welcome_kit.php` & `support.php`.
  - Build `views/admin/welcome_kits.php` (size counts summary/export, Pending/Dispatched/Delivered status + courier tracking) and `views/admin/support_inbox.php` (visitor & student tickets + email reply).

- [x] **Step 12: Admin Control Panel Dashboard, Directory & Bilingual CMS**
  - Build `views/layouts/admin.php` and `app/Controllers/AdminController.php`.
  - Build `views/admin/dashboard.php` (KPIs: active students, monthly collections vs due, today's classes, pending 1-on-1 requests, open tickets).
  - Build `views/admin/students/` (searchable/filterable Student Directory by batch, fee status, hometown + profile lock approval).
  - Build `views/admin/cms/edit_page.php` (bilingual CMS editor for Home, About, Courses, Contact) and `views/admin/settings.php` (school info, SMTP, Google OAuth, payment gateway keys).

- [x] **Step 13: Shared Hosting Cron, Security Hardening & Verification**
  - Create `scripts/cron_daily.php` (16th-of-month overdue flagging, upcoming class reminders, invoice generation).
  - Create `docs/SHARED_HOSTING_SETUP.md` (cPanel MySQL import, folder permissions, cron setup).
  - Verify responsive layouts across all portal/public pages with Playwright, verify Bangla PDF conjunct rendering, and test 15th-of-month fee gate edge cases.

---

## Phase 5: Interactive Practice Modules
- [x] **Step 14: Tongue Twisters Practice, In-Browser Voice Recording & Scoring**
  - Add `tongue_twisters` and `tongue_twister_submissions` tables (`database/migration_tongue_twisters.sql` + `schema.sql`).
  - Build `app/Models/TongueTwister.php` & `app/Controllers/TongueTwisterController.php` (language selection `bn`/`en`/`both`, group batch assignment, tutor audio upload, student MediaRecorder upload, tutor audio review & scoring).
  - Build `views/admin/tongue_twisters.php` & `views/student/tongue_twisters.php` strictly following `design.md`.

---

## Phase 6: Events, Multiple Partners & Cashfree Auto-Payments
- [x] **Step 15: Events Hub, Shareable Event Pages, Dual Registration & Cashfree Integration**
  - Add `events`, `event_partners`, and `event_registrations` tables (`database/migration_events.sql` + `schema.sql`).
  - Support Online (hidden Meet link until confirmed) & Offline events (`venue_address` + `google_maps_url`), Free & Paid events with configurable **Student Discount** (`student_fee` vs `guest_fee`), `max_seats` limit, `registration_deadline`, and **multiple partners** per event.
  - Build `app/Services/CashfreeService.php` (Cashfree Orders API + Webhook signature verification for automatic payment confirmation & email dispatch).
  - Build `app/Models/Event.php` & `app/Controllers/EventController.php`:
    - Public `/events` (auto-grouped: **Current**, **Upcoming**, **Past**) & shareable `/events/{slug}` with auto-filled student or single-event guest registration.
    - Admin `/admin/events` (create/edit events, add multiple partners, view registrations, manual override/mark paid, and CSV/list view).
  - Build `views/public/events/index.php`, `views/public/events/show.php`, and `views/admin/events/index.php` adhering strictly to `design.md`.

---

## Phase 7: Academy Rules, Merchandise Store, Schedule & Points Alignment (Added per Notes)
### Step 16: Real Academy Divisions, Paid Merchandise Store, 30-Min Configurable Slots, Break Policy, Vacations & Tongue Twister Points
- **Goal:** Align the platform with the official academy rulebook, weekly schedule, vacation calendar, tongue twister points system, and paid merchandise workflow.
- **Database Schema & Seed Updates (`database/schema.sql`, `database/seed.sql`):**
  - Replace generic courses/batches/slots with the 4 official divisions (**Ahladi**, **Kisholoy**, **Sobujer Obhijaan**, **Sesh Saptak**) and the exact Mon–Sun group + 30-min personal weekly timetable.
  - Seed all **10 official vacations** and all **19 Tongue Twisters** (15 Bangla + 4 English).
  - Add `merchandise_products`, `merchandise_orders`, `merchandise_order_items`, and `tongue_twister_points_ledger` tables.
  - Add `cancelled` status to `users.status`, `break_months` & `re_registration_required` to `students`, `invoice_type` to `fee_invoices`, and configurable settings (`personal_slot_duration_minutes = 30`, `registration_fee = 500`).
- **Paid Merchandise Store + Admission Checkout Add-on:**
  - Seed official merchandise (**T-Shirt Junior/Teen ₹380**, **T-Shirt Sesh Saptak ₹400**, **Uttoriyo ₹90**).
  - Allow students to optionally add Merchandise (with size selection & delivery charge) during **Admission/Registration** (`/register`).
  - Build **Student Merchandise Portal** (`/student/merchandise`) with product cards, cart/order placement, Cashfree or manual payment, and delivery tracking.
  - Build **Admin Merchandise Manager** (`/admin/merchandise`) to add/edit products, upload product images, configure prices & delivery charges, and manage order fulfillment.
- **Configurable Personal Slot Duration & Break/Absence Policy:**
  - Remove hardcoded 45-minute personal class duration; read configurable `personal_slot_duration_minutes` (default `30`) editable by Admin in `/admin/batches`.
  - Implement Rule 11 in `scripts/cron_daily.php` and Admin/Billing: 1-month break requires previous + next month fee; >2 months unpaid/absent marks registration `cancelled` and requires half registration fee + current month fee to re-join.
- **Rules Notice & Tongue Twister Monthly Points:**
  - Display the 10-minute join window **warning** (without locking the Meet link), Camera ON, and indexed notebook rules in the Student Portal & Registration flow.
  - Credit monthly points to `tongue_twister_points_ledger` when Admin marks/scores submissions and display monthly + total points on Student Dashboard & Admin Tongue Twisters.

---

## Phase 8: Merchandise CSS/Pricing Fix, Batch Roster, Live Attendance, Board Certs & Event-Wise Gallery
- [x] **Steps 17–21:**
  - Fix Merchandise layout (`'student'` / `'admin'`), `.p-card`/`.p-table` styling, and remove `delivery_charge` across UI & backend.
  - Add `gallery_items` & `attendance_records` tables (`database/schema.sql`, `database/migration_phase8.sql`).
  - Build Admin Batch Roster & Live Batch Attendance (`/admin/batches/{id}`) and Admin Student Profile (`/admin/students/{id}`) with Board Certificate upload & Individual Attendance.
  - Allow backdated/past Events (optional `registration_deadline`) and build Event-Wise Gallery (`/gallery`, `/admin/gallery`, and `/events/{slug}`).
