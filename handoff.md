# Kabyankur (কাব্যাঙ্কুর) — Detailed Project Status & Session Handoff (`handoff.md`)

**Last Updated:** 2026-12-08 20:23 IST
**Repository:** `https://github.com/surelyshubham/kabyankur.git`
**Branch:** `main`
**Active Design Reference:** `design.md` (Locked to **Mockup V3 — Global Conservatory & Tiro Bangla**)
**Active Plan Reference:** `plan.md`

---

## 1. Overall Progress Snapshot (`2 / 13` Implementation Steps Completed)

| Phase | Step | Description | Status |
| :--- | :---: | :--- | :--- |
| **Pre-Build** | — | Brand Identity (`logo.png`, `design.md`), 3 Responsive Homepage Mockups, Client Hub (`public/index.html`) | **Done** |
| **Phase 1** | **Step 1** | Project Scaffolding, `.htaccess` Routing, Core MVC & 20-Table MySQL UTF8MB4 Schema | **Done (`30b2b1a`)** |
| **Phase 1** | **Step 2** | Bilingual Engine (`bn`/`en` + Bangla fallback), Auth System (`bcrypt`, CSRF, roles) & Unified Student Master Profile (`REC-YYYY-XXX`) | **Done** |
| **Phase 1** | **Step 3** | Shared Design CSS (`style.css`, `app.js`) & CMS-Managed Public Website (Home, About, Courses, Slots, Contact) | **Next** |
| **Phase 2** | **Steps 4–6** | Google Calendar Sync, Reschedule/Absence Workflow, Student Portal Shell & 15th-of-Month Fee Gate | Pending |
| **Phase 3** | **Steps 7–10** | Digital Library, Vacations, Fee Ledger & Bangla PDFs (`mPDF`), Biannual Exams & Hybrid Certificates | Pending |
| **Phase 4** | **Steps 11–13** | Welcome Kit Tracker, Support Desk, Admin Panel & CMS, Shared Hosting Cron & Verification | Pending |

---

## 2. Files Created / Modified in Step 2
- `app/Core/Language.php` — Session-based `bn`/`en` switcher, `Language::get()` UI translation with automatic Bangla fallback, `Language::field()` for bilingual DB columns.
- `lang/bn.php` & `lang/en.php` — Bilingual UI dictionaries for navigation, auth, and Master Profile registration fields.
- `app/Helpers/functions.php` — Global `__()` helper, `e()` HTML escaping, `sanitize()`, `csrf_token()`, `csrf_field()`, `verify_csrf()`, `flash()`, `get_flash()`, `base_url()`.
- `app/Helpers/bengali_numbers.php` — `en2bn_num()`, `bn2en_num()`, `format_num_lang()`.
- `app/Core/Auth.php` — Session login (`password_verify`), `session_regenerate_id(true)`, `Auth::requireRole()`, `Auth::logout()`.
- `app/Models/Student.php` — `generateStudentId()` (`REC-YYYY-XXX`), `uploadPhoto()` (2MB limit, `finfo` MIME check), `createMasterProfile()` (transactional insert into `users`, `students`, and `welcome_kits`).
- `app/Controllers/AuthController.php` — Login, register, logout, and `/lang/{code}` switcher.
- `views/auth/login.php` & `views/auth/register.php` — Responsive `design.md`-compliant auth pages (`Tiro Bangla` + `Plus Jakarta Sans`, `--gold`, `--charcoal`, `--paper`).
- `index.php` — Wired `/login`, `/register`, `/logout`, `/lang/{code}` routes and initialized `Language::init()`.

---

## 3. Exact Next Action (Step 3 in `plan.md`)
Implement **Step 3: Shared Design CSS & Public Website (CMS-Managed)**:
1. Extract Mockup V3 styles into `public/css/style.css` and `public/js/app.js` matching `design.md`.
2. Update `.htaccess` so `/css/*`, `/js/*`, `/images/*`, `/uploads/*` resolve cleanly to `public/` on shared hosting.
3. Build `app/Models/CmsContent.php`, `app/Models/Batch.php`, `app/Models/SupportTicket.php`.
4. Build `app/Controllers/HomeController.php`, `views/layouts/public.php`, and public views (`home.php`, `about.php`, `courses.php`, `slots.php`, `contact.php`).
5. Update `plan.md` (`[x]` Step 3) and `handoff.md`.
