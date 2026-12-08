# Kabyankur (কাব্যাঙ্কুর) — Detailed Project Status & Session Handoff (`handoff.md`)

**Last Updated:** 2026-12-08 20:26 IST
**Repository:** `https://github.com/surelyshubham/kabyankur.git`
**Branch:** `main`
**Active Design Reference:** `design.md` (Locked to **Mockup V3 — Global Conservatory & Tiro Bangla**)
**Active Plan Reference:** `plan.md`

---

## 1. Overall Progress Snapshot (`3 / 13` Implementation Steps Completed — Phase 1 Complete!)

| Phase | Step | Description | Status |
| :--- | :---: | :--- | :--- |
| **Phase 1** | **Step 1** | Project Scaffolding, `.htaccess` Routing, Core MVC & 20-Table MySQL UTF8MB4 Schema | **Done (`30b2b1a`)** |
| **Phase 1** | **Step 2** | Bilingual Engine (`bn`/`en` + Bangla fallback), Auth System (`bcrypt`, CSRF, roles) & Unified Student Master Profile (`REC-YYYY-XXX`) | **Done (`bea83bd`)** |
| **Phase 1** | **Step 3** | Shared Design CSS (`style.css`, `app.js`) & CMS-Managed Public Website (Home, About, Courses, Slots, Contact) | **Done** |
| **Phase 2** | **Step 4** | Tutor Google Calendar OAuth2 Sync, Student `.ics` Feed & Batch/Slot Management | **Next** |
| **Phase 2** | **Steps 5–6** | Class Reschedule/Absence Workflow, Student Portal Shell & 15th-of-the-Month Fee Gate | Pending |
| **Phase 3** | **Steps 7–10** | Digital Library, Vacations, Fee Ledger & Bangla PDFs (`mPDF`), Biannual Exams & Hybrid Certificates | Pending |
| **Phase 4** | **Steps 11–13** | Welcome Kit Tracker, Support Desk, Admin Panel & CMS, Shared Hosting Cron & Verification | Pending |

---

## 2. Files Created / Modified in Step 3
- `.htaccess` — Added clean asset rewrite mapping `/css/*`, `/js/*`, `/images/*`, `/uploads/*`, `/fonts/*` to `public/*` on shared hosting.
- `public/css/style.css` & `public/js/app.js` — Extracted `design.md` tokens, `Tiro Bangla` + `Plus Jakarta Sans` typography, responsive breakpoints (`1024px`, `768px`, `560px`), and mobile drawer toggle.
- `app/Models/CmsContent.php`, `app/Models/Batch.php`, `app/Models/SupportTicket.php` — DB models for bilingual CMS pages, active courses, live open slots, and pre-enrollment inquiries.
- `app/Controllers/HomeController.php` — Public routes (`/`, `/about`, `/courses`, `/slots`, `/contact`, `POST /contact`).
- `views/layouts/public.php` & `views/public/{home,about,courses,slots,contact}.php` — Responsive CMS-driven public website templates; `home.php` includes all 8 Mockup V3 sections (Hero + Class Finder, Credibility Strip, Audio Sample Preview, Filterable Open Slots, 4-Step Student Journey, Ecosystem Bento Grid, Performance Gallery, Instructor Profile, Global Testimonials).
- `index.php` — Wired all public routes to `HomeController`.

---

## 3. Exact Next Action (Step 4 in `plan.md`)
Implement **Step 4: Tutor Google Calendar OAuth Sync & Batch/Slot Management**:
1. Build `app/Services/GoogleCalendarService.php` (pure-PHP cURL OAuth2 refresh token flow + event CRUD).
2. Build `app/Controllers/GoogleCalendarController.php` (Tutor OAuth connect/callback + Student `.ics` WebCal feed).
3. Extend `app/Models/Batch.php` & build `app/Controllers/BatchController.php` + `views/admin/batches/` views.
4. Update `plan.md` (`[x]` Step 4) and `handoff.md`.
