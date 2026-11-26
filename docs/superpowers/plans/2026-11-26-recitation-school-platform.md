# Recitation School Platform (Kabyankur) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a complete, production-ready bilingual (Bangla first, English toggle) online recitation school web application featuring public CMS, slot enrollment, student portal, tutor admin dashboard, Google Calendar sync, 15th-of-the-month fee access gating, digital learning library, biannual exams, result sheets, hybrid certificate generation, and welcome kit tracking, designed specifically to run seamlessly on standard shared hosting (PHP 8.x + MySQL + HTML5/CSS/Vanilla JS).

**Architecture:** Lightweight modular MVC architecture for shared hosting: single front-controller (`index.php`) with Apache `.htaccess` URL rewriting, clean PDO MySQL database wrapper with UTF8MB4 encoding for full Bangla Unicode support, session-based bilingual translation engine (`bn` default with `en` toggle and automatic fallback), modular API endpoints, and zero Node/Docker dependencies. Bangla PDF generation uses pure PHP `mPDF` with bundled `Hind Siliguri` / `Noto Sans Bengali` TrueType fonts and complex text shaping enabled.

**Tech Stack:** 
- Frontend: HTML5, Modern Responsive CSS (custom utility-first responsive stylesheet matching the Kabyankur Brand Identity: Marigold Ochre `#F5A623`, Ink Charcoal `#18191B`, Ivory Parchment `#FAF7F2`, and print stylesheets), Vanilla JavaScript (ES6 fetch API, modal handlers, dynamic DOM updates).
- Typography: `Hind Siliguri` (Bengali) + `Plus Jakarta Sans` / `Inter` (English).
- Backend: PHP 8.0+ (Vanilla / Modular lightweight MVC, PDO MySQL, cURL).
- Database: MySQL 5.7+ / MariaDB 10.3+ with `utf8mb4_unicode_ci`.
- Dependencies (pure PHP via bundled `vendor/`): `mpdf/mpdf` (Bangla PDF invoices & certificates), `phpmailer/phpmailer` (SMTP email alerts), Google API PHP Client (or lightweight Google Calendar REST wrapper).
- Hosting Target: Standard cPanel / DirectAdmin Apache shared hosting with mod_rewrite and standard cron jobs.

**Spec & Design Guide:** 
- Spec: Recitation School Platform — Feature Specification & Student Journey.
- Brand Identity: [Kabyankur Brand Identity & Design System](file:///C:/Users/shubh/.gemini/antigravity/brain/5d1ea0e0-d110-4b8b-8f83-bda2fc721203/brand-identity-guidelines.md) (derived from the official logo).

## Global Constraints

- Must work on standard shared hosting without root access, daemon processes, or Node.js runtime.
- Default language is Bangla (`bn`); English (`en`) is toggled via session/cookie; all content must automatically fall back to Bangla if English translation is omitted.
- Student ID format: `REC-YYYY-XXX` (e.g., `REC-2026-001`).
- Date format: Standard ISO `YYYY-MM-DD` in database, localized display in Bangla/English.
- Database collation: `utf8mb4` and `utf8mb4_unicode_ci` on all tables to prevent corruption of Bengali conjunct characters (যুক্তাক্ষর).
- PDF Generation must render Bengali conjunct characters (যুক্তাক্ষর) accurately using embedded TTF fonts and FreeType/HarfBuzz shaper support in `mPDF`.
- Fee Gate Rule: If a student's monthly fee is unpaid after the 15th of the current month, the Google Meet class URL in Announcements is replaced by a payment lock prompt; portal login, billing, library, and support remain accessible.
- Library Media Rule: No local video/audio streaming storage; YouTube URLs for videos (embedded iframe) and Google Drive file IDs for audio and documents.

## Review Focus

1. **Bangla Conjunct Font Rendering in PDFs:** Bengali conjuncts like "ক্ষ", "জ্ঞ", "ঙ্ক", "ষ্ট" breaking into separate characters or question marks in invoices/certificates; verify that `mPDF` configuration has `autoScriptToLang => true`, `autoLangToFont => true`, and `Hind Siliguri` properly registered.
2. **15th-of-the-Month Fee Gate Edge Cases:** System time zone discrepancies (IST / BST) locking out paid students or unlocking overdue students on the 15th/16th; verify strict date comparisons using platform timezone (`Asia/Kolkata` or `Asia/Dhaka`).
3. **Google Calendar Token Expiry & Sync Failures:** Tutor OAuth refresh token expiring or failing silently during reschedule/cancellation; verify token refresh handler and graceful fallback with error logging.
4. **Bilingual Fallback Integrity:** CMS pages or labels missing English keys crashing the template; verify `__()` translation helper always returns Bangla fallback when English is null/empty.
5. **Shared Hosting File Permissions & Security:** Uploaded student photos and external certificates directly exposed or executable; verify `.htaccess` restrictions on `/uploads/` disabling script execution (`php_flag engine off` / `SetHandler none`).

---

## Database Schema Overview

```sql
-- Core Tables
users (id, email, password_hash, role [admin, student], status, created_at)
students (id, user_id, student_id, name_bn, name_en, photo_url, dob, guardian_name_bn, guardian_name_en, hometown_city, hometown_district, hometown_state, hometown_country, address, phone_whatsapp, email, course_id, batch_id, class_type [group, personal], google_email, google_refresh_token, created_at)
courses (id, slug, title_bn, title_en, description_bn, description_en, syllabus_bn, syllabus_en, monthly_fee, exam_fee, is_active)
batches (id, course_id, name_bn, name_en, day_of_week, start_time, end_time, max_students, meet_link, is_active)
class_slots (id, tutor_id, day_of_week, start_time, end_time, slot_type [group, personal], is_booked)
class_sessions (id, batch_id, student_id, session_date, start_time, end_time, status [scheduled, cancelled, rescheduled], original_date, cancel_reason, google_event_id)
session_requests (id, student_id, session_id, requested_date, requested_time, reason, status [pending, approved, rejected], admin_note, created_at)
announcements (id, target_type [all, batch, course], target_id, title_bn, title_en, content_bn, content_en, meet_link, is_highlighted, created_at)
digital_library (id, course_id, batch_id, title_bn, title_en, media_type [youtube, drive_audio, lyrics_text, drive_pdf], media_url, lyrics_bn, lyrics_en, is_published, created_at)
vacations (id, title_bn, title_en, start_date, end_date, description_bn, description_en)
fee_invoices (id, invoice_no, student_id, billing_month, billing_year, amount, due_date, status [unpaid, paid, overdue], payment_method, transaction_ref, paid_at, invoice_pdf_path)
grace_overrides (id, student_id, billing_month, billing_year, reason, granted_by, created_at)
exams (id, academic_year, exam_cycle [term_1, term_2], title_bn, title_en, start_date, end_date, registration_deadline, exam_fee, is_active)
exam_registrations (id, exam_id, student_id, pieces_to_recite, level_name, payment_status, status [submitted, approved, rejected], submitted_at)
exam_results (id, exam_id, student_id, marks_obtained, max_marks, grade, pass_status [pass, distinction, fail], remarks_bn, remarks_en, is_published, published_at)
certificates (id, certificate_no, student_id, exam_id, cert_type [auto, manual], file_path, verification_hash, issue_date, created_at)
welcome_kits (id, student_id, tshirt_size, uttoriyo_size, status [pending, dispatched, delivered], courier_name, tracking_number, notes, updated_at)
support_tickets (id, student_id, visitor_name, visitor_email, visitor_phone, category, subject, message, status [open, in_progress, resolved], admin_reply, created_at, updated_at)
cms_pages (id, page_key, section_key, content_bn, content_en, updated_at)
settings (setting_key, setting_value, updated_at)
```

---

## File Structure & Directory Layout

```
KABYANKUR/
├── .htaccess                 # Apache rewrite rules, security headers
├── config/
│   ├── config.php            # Environment configs (DB, Base URL, Mail, Google API)
│   ├── database.php          # PDO MySQL singleton connection
│   └── constants.php         # App constants, fee gate date (15), student ID prefix
├── app/
│   ├── Core/
│   │   ├── Router.php        # Simple RESTful query/path router
│   │   ├── Controller.php    # Base controller with view renderer & json responses
│   │   ├── Auth.php          # Session auth, password hashing, role guard
│   │   ├── Language.php      # Bilingual engine (bn/en switch & translation helper)
│   │   └── View.php          # PHP view rendering helper
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── StudentController.php
│   │   ├── AdminController.php
│   │   ├── BatchController.php
│   │   ├── FeeController.php
│   │   ├── ExamController.php
│   │   ├── CertificateController.php
│   │   ├── LibraryController.php
│   │   ├── SupportController.php
│   │   └── GoogleCalendarController.php
│   ├── Models/
│   │   ├── Student.php
│   │   ├── Batch.php
│   │   ├── Announcement.php
│   │   ├── FeeInvoice.php
│   │   ├── Exam.php
│   │   ├── Certificate.php
│   │   ├── LibraryItem.php
│   │   ├── SupportTicket.php
│   │   └── CmsContent.php
│   ├── Services/
│   │   ├── GoogleCalendarService.php  # OAuth2 & Calendar event sync
│   │   ├── PdfService.php             # mPDF Bengali Invoice & Certificate generator
│   │   ├── MailService.php            # PHPMailer SMTP notification wrapper
│   │   └── PaymentService.php         # Payment gateway & manual ledger handler
│   └── Helpers/
│       ├── functions.php              # Global helper functions (__(), sanitize(), etc.)
│       └── bengali_numbers.php        # English to Bengali numeral converter
├── lang/
│   ├── bn.php                # Bengali static UI dictionary
│   └── en.php                # English static UI dictionary
├── views/
│   ├── layouts/
│   │   ├── public.php        # Public website header/footer layout
│   │   ├── student.php       # Student portal layout
│   │   └── admin.php         # Admin panel layout
│   ├── public/               # Home, About, Courses, Contact, Slots, Enroll
│   ├── student/              # Dashboard, Announcements, Classes, Library, Fees, Exams, Certificates
│   ├── admin/                # Tutor dashboard, batches, calendar, fees, exams, certificates, CMS
│   └── pdf/                  # Invoice and Certificate HTML templates for mPDF
├── public/
│   ├── css/
│   │   ├── style.css         # Main stylesheet with responsive grid & utilities
│   │   ├── portal.css        # Student & Admin portal layout & component styles
│   │   └── print.css         # Print & PDF rendering styles
│   ├── js/
│   │   ├── app.js            # General JS, language switcher, mobile menu
│   │   ├── calendar.js       # Front-end schedule viewer & reschedule modal
│   │   └── portal.js         # Student/Admin AJAX actions & form validations
│   ├── fonts/
│   │   ├── HindSiliguri-Regular.ttf
│   │   └── HindSiliguri-Bold.ttf
│   ├── images/               # School logo, certificate borders, icons
│   └── uploads/              # Photos, certificates, drive attachments (.htaccess protected)
│       └── .htaccess         # Blocks direct script execution
├── storage/
│   ├── certificates/         # Generated PDF certificates
│   └── invoices/             # Generated PDF invoices
├── database/
│   ├── schema.sql            # Complete database schema
│   └── seed.sql              # Initial admin user, sample courses, and CMS content
├── vendor/                   # mPDF, PHPMailer, Google Client libraries (pre-packaged)
└── index.php                 # Single entry point
```

---

## Implementation Tasks

### Task 1: Project Scaffolding, Shared Hosting Routing & Database Schema

**Files:**
- Create: `.htaccess`
- Create: `config/config.php`, `config/database.php`, `config/constants.php`
- Create: `app/Core/Router.php`, `app/Core/Controller.php`, `app/Core/View.php`
- Create: `database/schema.sql`, `database/seed.sql`
- Create: `index.php`

**Interfaces:**
- Produces: `Database::getInstance()->getConnection()` returning `PDO` instance with UTF8MB4.
- Produces: `Router::add($method, $path, $handler)` and `Router::dispatch($uri, $method)`.

- [ ] **Step 1: Create `.htaccess` with shared hosting security and rewriting**
  Route all requests through `index.php`, force HTTPS, prevent directory browsing (`Options -Indexes`), and set `PHP_VALUE` defaults if supported.

- [ ] **Step 2: Create `config/database.php` and `config/config.php`**
  Setup PDO connection with `PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"`, error mode exceptions, and default fetch mode `FETCH_ASSOC`.

- [ ] **Step 3: Write complete MySQL `database/schema.sql`**
  Include all 19 relational tables with proper primary keys, foreign keys, UTF8MB4 collation, and indexes on `student_id`, `billing_month`, `session_date`, and `exam_id`.

- [ ] **Step 4: Build minimalist Router and Base Controller in `app/Core/`**
  Implement regex-based path matcher supporting route parameters (e.g. `/student/invoice/{id}`) and JSON/view response helpers.

- [ ] **Step 5: Verify entry point `index.php` routes successfully**
  Test running local PHP built-in server or shared hosting emulator and verify `/api/health` returns `{"status":"ok"}`.

---

### Task 2: Core Auth, Bilingual Engine & Master Profile System

**Files:**
- Create: `app/Core/Language.php`
- Create: `lang/bn.php`, `lang/en.php`
- Create: `app/Core/Auth.php`
- Create: `app/Helpers/functions.php`, `app/Helpers/bengali_numbers.php`
- Create: `app/Models/Student.php`
- Create: `app/Controllers/AuthController.php`
- Create: `views/auth/login.php`, `views/auth/register.php`

**Interfaces:**
- Consumes: `Database::getInstance()`, `Session`
- Produces: `__($key, $default = '')` translation helper with automatic Bangla fallback.
- Produces: `Auth::login($email, $password)`, `Auth::user()`, `Auth::requireRole($role)`.
- Produces: `Student::generateStudentId($year)` returning `REC-YYYY-XXX`.

- [ ] **Step 1: Implement `Language.php` and dictionary files `lang/bn.php` & `lang/en.php`**
  Store UI strings: navigation, labels, buttons, validation errors, fee statuses. Build global helper `__($key)` which checks `$_SESSION['lang'] ?? 'bn'`, retrieves string, and falls back to `bn.php` if missing in `en.php`.

- [ ] **Step 2: Implement Bengali numeral converter in `bengali_numbers.php`**
  Build `en2bn_num($number)` and `bn2en_num($str)` to convert digits (0-9 <-> ০-৯) for dates, fees, and marks.

- [ ] **Step 3: Implement Auth system in `app/Core/Auth.php`**
  Build secure session management using `password_hash(PASSWORD_BCRYPT)`, role-based protection (`admin`, `student`), session timeout, and CSRF token generator/validator.

- [ ] **Step 4: Implement Student Model with Master Profile fields**
  Include Student ID generator `REC-YYYY-001`, photo upload validator (max 2MB, JPG/PNG, stored in `public/uploads/photos/`), and profile updater.

- [ ] **Step 5: Build Login & Registration views with bilingual toggle**
  Create responsive authentication screens with immediate language toggle and validation feedback.

---

### Task 3: Public Website CMS & Bilingual Dynamic Pages

**Files:**
- Create: `app/Models/CmsContent.php`
- Create: `app/Controllers/HomeController.php`
- Create: `views/layouts/public.php`
- Create: `views/public/home.php`, `views/public/about.php`, `views/public/courses.php`, `views/public/contact.php`, `views/public/slots.php`
- Create: `public/css/style.css`, `public/js/app.js`

**Interfaces:**
- Consumes: `CmsContent::getSection($page, $section, $lang)`
- Produces: Public web routes `/`, `/about`, `/courses`, `/contact`, `/slots`, `/enroll`.

- [ ] **Step 1: Build `views/layouts/public.php` with Bangla/English toggle**
  Include responsive navbar, top-bar bilingual toggle (`?lang=bn` / `?lang=en`), quick contact info, and responsive mobile drawer.

- [ ] **Step 2: Build CMS Content Model and Home page**
  Render landing hero, philosophy of recitation, tutor intro teaser, featured courses, recent accomplishments, and enrollment CTA.

- [ ] **Step 3: Build About & Pedagogical page**
  Tutor bio, tradition of recitation, teaching methodology, student journey highlights.

- [ ] **Step 4: Build Courses & Fee Structure page**
  Display levels (Beginner, Intermediate, Advanced), syllabus points, fee structure, biannual examination overview (2 exams per year), and complimentary welcome kit showcase (T-shirt & Uttoriyo).

- [ ] **Step 5: Build Live Availability & Pre-Enrollment Inquiry Form**
  Fetch open slots from `class_slots` with real-time remaining seat badges. Include inquiry form for full/unmatched time requests saving to `support_tickets`.

---

### Task 4: Availability, Batch Management & Google Calendar Sync

**Files:**
- Create: `app/Services/GoogleCalendarService.php`
- Create: `app/Models/Batch.php`
- Create: `app/Controllers/BatchController.php`
- Create: `app/Controllers/GoogleCalendarController.php`
- Create: `views/admin/batches/index.php`, `views/admin/batches/create.php`, `views/admin/calendar.php`

**Interfaces:**
- Consumes: Google Calendar API via OAuth2 Refresh Token stored in `settings`.
- Produces: `GoogleCalendarService::createEvent($sessionData)`, `GoogleCalendarService::updateEvent($eventId, $updateData)`, `GoogleCalendarService::deleteEvent($eventId)`.
- Produces: WebCal/ICS feed endpoint `/calendar/feed/{student_hash}.ics` for students not using direct OAuth.

- [ ] **Step 1: Implement `GoogleCalendarService.php` with OAuth2 Refresh Token flow**
  Build pure PHP cURL Google Calendar client that auto-refreshes access tokens via `refresh_token` stored in database settings, avoiding heavy external dependencies.

- [ ] **Step 2: Build Tutor Google Account linking in Admin Settings**
  Create OAuth redirect handler `/admin/google/callback` to exchange auth code for refresh token and save to `settings`.

- [ ] **Step 3: Implement Batch & Slot Management in Admin Panel**
  Create, edit, and assign students to recurring Group Batches (weekly fixed slot) and Personal (1-on-1) classes.

- [ ] **Step 4: Auto-sync batch schedule to Tutor's Google Calendar**
  When a batch schedule or individual session is created, trigger `GoogleCalendarService::createEvent()` and record `google_event_id` in `class_sessions`.

- [ ] **Step 5: Provide Optional Student Google Calendar Sync & ICS Feed**
  Allow students to either authenticate their Google Calendar via portal or copy a subscription `.ics` URL to get live calendar updates on phone/desktop.

---

### Task 5: Class Reschedule, Cancellation & 1-on-1 Absence Workflow

**Files:**
- Create: `app/Models/ClassSession.php`, `app/Models/SessionRequest.php`
- Create: `app/Controllers/ClassScheduleController.php`
- Create: `views/student/reschedule_request.php`
- Create: `views/admin/reschedule_manager.php`

**Interfaces:**
- Consumes: `ClassSession`, `GoogleCalendarService`, `MailService`
- Produces: `ClassSession::markCancelled($sessionId, $reason)`
- Produces: `ClassSession::reschedule($sessionId, $newDate, $newTime, $reason)`
- Produces: Student-facing absence & slot change submission endpoint `/student/request-reschedule`.

- [ ] **Step 1: Implement One-Click Group Class Cancellation & Reschedule (Tutor)**
  Build modal in Admin to Mark Class Off or Reschedule date/time with a note; automatically updates `class_sessions`, updates Google Calendar event, and queues announcement banner.

- [ ] **Step 2: Implement 1-on-1 Student Absence & Slot Reschedule Request**
  In Student Portal, personal class students can report absence or request open alternate slots. Creates record in `session_requests` with status `pending`.

- [ ] **Step 3: Implement Tutor Approval/Rejection Interface for Reschedule Requests**
  One-click approval updates the session, moves Google Calendar event for both tutor and student, and triggers automated email/portal alert.

- [ ] **Step 4: In-Portal & Email Notifications for Class Updates**
  Send immediate notification upon cancellation or reschedule with highlighted badge in Student Portal Announcements.

---

### Task 6: Student Portal Dashboard, Announcements & 15th Fee Gate

**Files:**
- Create: `app/Controllers/StudentController.php`
- Create: `app/Models/Announcement.php`
- Create: `views/layouts/student.php`
- Create: `views/student/dashboard.php`, `views/student/announcements.php`
- Create: `public/css/portal.css`, `public/js/portal.js`

**Interfaces:**
- Consumes: `FeeInvoice::getStudentFeeStatus($studentId, $currentMonth, $currentYear)`
- Produces: `FeeGate::isMeetLinkAllowed($studentId)` returning boolean.

- [ ] **Step 1: Build Student Portal Layout & Navigation**
  Responsive sidebar/topbar with bilingual labels, Student ID badge, language toggle, and navigation to Dashboard, Classes, Library, Fees, Exams, Certificates, and Support.

- [ ] **Step 2: Build 15th-of-the-Month Fee Gate Logic**
  Implement `FeeGate::isMeetLinkAllowed($studentId)`:
  - If current day of month <= 15: allow Meet link.
  - If current day > 15: check if fee for current month is `paid` OR if an active record exists in `grace_overrides`. If neither, return `false`.

- [ ] **Step 3: Build Announcements & Smart Class Links View**
  Display batch-specific tutor notices, rescheduled class alerts with highlighted status, and the daily Google Meet link.
  - If allowed: display active button `[ Join Live Google Meet Class ]`.
  - If locked by Fee Gate: hide URL completely and display locked banner: `"Monthly fee for [Month] is due. Pay Now to Unlock Class Link"` with direct checkout button.

- [ ] **Step 4: Build Admin Meet URL & Announcement Publisher**
  Tutor interface to post targeted announcements (All, by Course, by Batch) with optional Google Meet link and priority banner toggle.

---

### Task 7: Digital Library (YouTube, Google Drive Audio & Lyrics)

**Files:**
- Create: `app/Models/LibraryItem.php`
- Create: `app/Controllers/LibraryController.php`
- Create: `views/student/library.php`
- Create: `views/admin/library/index.php`, `views/admin/library/create.php`

**Interfaces:**
- Consumes: `digital_library` table scoped by student's enrolled `course_id` and `batch_id`.
- Produces: Responsive embeds for YouTube (unlisted videos), custom HTML5 audio player for Google Drive audio IDs, and dual-language poem reader.

- [ ] **Step 1: Implement Library Item Model & Filter Logic**
  Store and filter resources by category: `youtube`, `drive_audio`, `lyrics_text`, `drive_pdf`. Restrict visibility by course level or specific batch.

- [ ] **Step 2: Build Student Digital Library View with Tabbed Filters**
  - Tutorial Videos: Embedded responsive YouTube iframe (using privacy-enhanced `youtube-nocookie.com/embed/{id}`).
  - Recitation Audio Clips: Stream Google Drive audio preview via direct Drive streaming link with custom clean HTML5 audio controls.
  - Poem Lyrics (কবিতার লিরিক্স): Clean typography viewer with Bangla font (`Hind Siliguri`) and toggleable English transliteration/translation, print-friendly button.
  - Reference PDFs: Google Drive embedded PDF viewer.

- [ ] **Step 3: Build Admin Library Manager**
  CRUD interface for tutor to add/edit materials, paste YouTube URLs, Google Drive file IDs, and author/format poem lyrics in both languages.

---

### Task 8: Vacation & Annual Holiday Calendar

**Files:**
- Create: `app/Models/Vacation.php`
- Create: `app/Controllers/VacationController.php`
- Create: `views/student/vacations.php`
- Create: `views/admin/vacations.php`

**Interfaces:**
- Produces: `Vacation::isHoliday($date)` returning holiday record or false.
- Produces: Automated "No Class / Holiday" tag on batch schedules and calendar views.

- [ ] **Step 1: Implement Vacation Model & Schedule Collision Check**
  Provide query method to check if a session date falls within any holiday range (`start_date <= :date AND end_date >= :date`).

- [ ] **Step 2: Build Student Vacation List View**
  Annual holiday calendar displaying dates in Bengali & English, holiday name (e.g., Durga Puja Vacation, Eid, Summer Break), and duration.

- [ ] **Step 3: Build Admin Vacation List Manager**
  Add, edit, or delete scheduled vacations with bilingual title/notes; option to auto-cancel or mark off coinciding batch sessions.

---

### Task 9: Fee Payments, Invoicing Ledger & Bangla PDF Generator

**Files:**
- Create: `app/Services/PdfService.php`
- Create: `app/Services/PaymentService.php`
- Create: `app/Models/FeeInvoice.php`
- Create: `app/Controllers/FeeController.php`
- Create: `views/student/fees.php`
- Create: `views/admin/fees/index.php`, `views/admin/fees/manual_entry.php`
- Create: `views/pdf/invoice.php`

**Interfaces:**
- Consumes: `mPDF` library bundled with `Hind Siliguri` font.
- Produces: `PdfService::generateInvoicePdf($invoiceId)` generating compliant Bengali PDF in `storage/invoices/`.
- Produces: Payment webhook handler `/api/payment/webhook` and manual offline payment logger.

- [ ] **Step 1: Configure `mPDF` with Bengali Unicode & Complex Font Shaper**
  In `PdfService.php`, configure mPDF with:
  ```php
  'fontDir' => [__DIR__ . '/../../public/fonts'],
  'fontdata' => [
      'hindsiliguri' => [
          'R' => 'HindSiliguri-Regular.ttf',
          'B' => 'HindSiliguri-Bold.ttf',
          'useOTL' => 0xFF,
          'useKashida' => 75
      ]
  ],
  'default_font' => 'hindsiliguri',
  'autoScriptToLang' => true,
  'autoLangToFont' => true
  ```
  Verify Bengali conjuncts (যুক্তাক্ষর) like "রবীন্দ্রসংগীত", "বৃত্তি", "কাব্যঙ্কুর" render without clipping or glyph splitting.

- [ ] **Step 2: Build HTML Invoice Template in `views/pdf/invoice.php`**
  Format school header, Student ID, student name (Bangla & English), guardian name, billing month, fee breakdown, payment timestamp, transaction ID, and verified QR code.

- [ ] **Step 3: Build Student Fee Payment & Ledger Interface**
  Display current fee status (Paid, Due, Overdue with amount in INR/BDT), direct payment button (integrated payment gateway / UPI QR), payment history table, and 1-click PDF invoice download.

- [ ] **Step 4: Build Admin Fee Tracker & Offline Payment Entry**
  List all students with month-by-month filter. Log offline payments (Cash, direct UPI, Bank transfer) with date and note. Immediate trigger: marks Paid, creates invoice, unlocks Google Meet link.
  Include Single-Month Grace Override toggle with reason field.

---

### Task 10: Biannual Exam Management, Results & Hybrid Certificates

**Files:**
- Create: `app/Models/Exam.php`, `app/Models/ExamRegistration.php`, `app/Models/ExamResult.php`, `app/Models/Certificate.php`
- Create: `app/Controllers/ExamController.php`, `app/Controllers/CertificateController.php`
- Create: `views/student/exams/index.php`, `views/student/exams/register.php`, `views/student/results.php`, `views/student/certificates.php`
- Create: `views/admin/exams/index.php`, `views/admin/exams/results_entry.php`, `views/admin/certificates/index.php`
- Create: `views/pdf/certificate_template.php`

**Interfaces:**
- Consumes: Verified student profile data, exam results, `PdfService`.
- Produces: Auto-generated printable PDF certificates with unique verification hash and QR code, plus manual PDF upload vault.

- [ ] **Step 1: Implement Biannual Exam Setup (Term 1 & Term 2)**
  Admin can create 2 formal exam cycles per academic year with registration windows, recitation piece requirements, and optional exam fees.

- [ ] **Step 2: Build Pre-filled Student Exam Registration Form**
  Auto-populate verified Master Profile info (Student ID, Bangla/English name, guardian name, hometown, address) so student only enters pieces to recite and selects level.

- [ ] **Step 3: Build Admin Marks & Results Publisher**
  Bulk or individual entry of marks, grade (A+, A, B, etc.), status (Pass / Distinction / Retake), and remarks in Bangla & English. 1-click "Publish Results" triggers notification.

- [ ] **Step 4: Build Hybrid Certificate Generation Engine**
  - Auto-Generation: Upon result publication, `PdfService::generateCertificatePdf()` creates high-resolution landscape certificate containing school crest, ornate border, Student Name, Guardian Name, Hometown, Course, Grade, Issue Date, Digital Signature, and Verification ID (`CERT-YYYY-XXXX`).
  - Manual Upload: Allow tutor to upload scanned external cultural board or custom PDF certificates directly to a student's vault.

- [ ] **Step 5: Public Certificate Verification Endpoint**
  Build public route `/verify-certificate/{cert_no}` showing verified student details and exam record to prevent certificate forgery.

---

### Task 11: Welcome Kit Tracking & Support Desk System

**Files:**
- Create: `app/Models/WelcomeKit.php`, `app/Models/SupportTicket.php`
- Create: `app/Controllers/WelcomeKitController.php`, `app/Controllers/SupportController.php`
- Create: `views/student/welcome_kit.php`, `views/student/support.php`
- Create: `views/admin/welcome_kits.php`, `views/admin/support_inbox.php`

**Interfaces:**
- Consumes: Student registration size choices (T-shirt: S, M, L, XL, XXL; Uttoriyo size/variant).
- Produces: Welcome kit fulfillment dashboard with batch export, and full ticketing system for pre-enrollment & student support.

- [ ] **Step 1: Welcome Kit Submission & Student Status View**
  Capture T-Shirt size and Uttoriyo variant during onboarding or from profile. Show live status badge (Pending -> Dispatched -> Delivered) with courier tracking info.

- [ ] **Step 2: Admin Welcome Kit Fulfillment Dashboard**
  Tutor view summarizing total counts by size (e.g. 14 Medium, 8 Large) for batch manufacturing/procurement, and update fulfillment status with tracking numbers.

- [ ] **Step 3: Student & Visitor Support Desk**
  Unified ticket submission for prospective students (inquiries/slot requests) and enrolled students (billing, class links, reschedule help).

- [ ] **Step 4: Admin Support Inbox & Reply Thread**
  Tutor dashboard to filter tickets by status (Open, In Progress, Resolved), compose replies with email notification dispatched to the student.

---

### Task 12: Admin Control Panel Dashboard & Bilingual Website CMS

**Files:**
- Create: `app/Controllers/AdminController.php`
- Create: `views/layouts/admin.php`
- Create: `views/admin/dashboard.php`
- Create: `views/admin/cms/edit_page.php`
- Create: `views/admin/settings.php`

**Interfaces:**
- Consumes: Aggregated statistics (total students, pending fees, upcoming classes, unread tickets).
- Produces: Full bilingual CMS editor allowing tutor to modify Home, About, Courses, Contact, and Fee details in Bangla and English without touching code.

- [ ] **Step 1: Build Admin Dashboard Overview**
  Stats cards: Active Students, This Month Collections vs Due, Today's Classes, Pending Reschedule Requests, Open Support Tickets. Quick action shortcuts.

- [ ] **Step 2: Build Bilingual Website CMS Editor**
  Clean form interface to edit copy, headers, philosophy, tutor profile, syllabus, and photos across all public pages in dual Bangla and English columns.

- [ ] **Step 3: Build Student Directory with Advanced Filtering**
  Filter students by batch, course, fee status (Paid, Due, Overdue), welcome kit status, and hometown. Quick view student master profile with 1-click fee/attendance history.

- [ ] **Step 4: Build System Settings Manager**
  Configure School details, WhatsApp contact number, Payment Gateway keys, SMTP mail credentials, Google OAuth keys, and 15th-of-the-month fee rule configuration.

---

### Task 13: Shared Hosting Deployment Configuration, Testing & Verification

**Files:**
- Create: `docs/SHARED_HOSTING_SETUP.md`
- Create: `scripts/cron_daily.php`
- Create: `public/uploads/.htaccess`
- Test: Core bilingual fallback tests, Fee Gate date tests, Bangla PDF generation test.

**Interfaces:**
- Produces: cPanel / Shared Hosting 1-click deployment guide, database setup script, and scheduled cPanel cron job for fee status updates & class reminders.

- [ ] **Step 1: Create `scripts/cron_daily.php` for Shared Hosting cPanel Cron**
  Daily script (run via cPanel Cron: `php -q /home/username/public_html/scripts/cron_daily.php`):
  - Flags unpaid fees as `overdue` on the 16th of each month.
  - Sends email reminders for upcoming classes and due payments.
  - Generates upcoming monthly fee invoice drafts.

- [ ] **Step 2: Implement File Security via `.htaccess` in `/public/uploads/`**
  Disable script execution inside uploads directory:
  ```apache
  <FilesMatch "\.(php|phtml|php3|php4|php5|php7|phps|cgi|pl|py|sh)$">
      Order Deny,Allow
      Deny from all
  </FilesMatch>
  ```

- [ ] **Step 3: Verification - Bengali Typography & Conjuncts in PDF**
  Execute sample invoice and certificate PDF generation and inspect output to ensure characters with Hasanta, Kar, and complex conjuncts (e.g., "কাব্য", "রবীন্দ্র", "উত্তরীয়") are rendered flawlessly without overlap or distortion.

- [ ] **Step 4: Verification - 15th-of-the-Month Fee Gate Edge Cases**
  Simulate student with unpaid fee on the 14th (Meet link visible) vs 16th (Meet link locked with paywall banner) and verify manual Grace Override restores link immediately.

- [ ] **Step 5: Write Comprehensive Shared Hosting Deployment Guide**
  Detail step-by-step instructions for cPanel / shared hosting (MySQL database creation via phpMyAdmin, uploading files, setting permissions on `/storage/` and `/public/uploads/`, configuring `.env`/`config.php`, and setting up cron).

---

## Execution Options

Please review this implementation plan. Which execution approach would you prefer?

1. **Subagent-driven** - A fresh subagent implements each task and a fresh reviewer checks it before the next one starts, then a whole-branch review at the end. Most thorough; costs a fresh context per task and per review.
2. **Native** - I implement every task myself in this session, the way this harness runs work, then one fresh reviewer on the most capable model checks the whole branch. Cheapest and fastest; no independent review until the end. Runs well with a mid-tier session model, since the plan carries the design.

**Recommendation:** I recommend **Native** execution, because this is a clean greenfield project with a unified PHP/MySQL architecture where tasks build progressively upon the database schema and shared core helpers.
