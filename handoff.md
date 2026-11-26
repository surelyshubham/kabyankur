# Kabyankur (কাব্যাঙ্কুর) — Session Handoff (`handoff.md`)

**Last Updated:** 2026-11-26 20:37 IST
**Active Design Reference:** `design.md` (Mockup V3 — Global Conservatory & Tiro Bangla)
**Active Plan Reference:** `plan.md`

---

## Current Progress Summary

- **Completed:**
  - **Step 1: Project Scaffolding, `.htaccess` Routing & MySQL Schema** (`plan.md` checked `[x]`).
- **Next Step:** **Step 2: Bilingual Engine, Auth System & Unified Student Master Profile** in `plan.md`.

---

## Files Created / Modified in Step 1
- `.htaccess` — Front-controller rewriting to `index.php`, directory listing disabled, sensitive internal folders (`app/`, `config/`, `database/`, `storage/`, `scripts/`, `docs/`, `lang/`, `views/`, `vendor/`) blocked from direct HTTP access.
- `public/uploads/.htaccess` — Disables PHP/CGI/script execution inside uploads.
- `config/config.php` — Environment config (DB, Mail, Google OAuth, Payment Gateway, `Asia/Kolkata` timezone).
- `config/constants.php` — Path constants, `REC` student ID prefix, `FEE_GATE_CUTOFF_DAY = 15`, `DEFAULT_LANG = 'bn'`, upload size limits.
- `config/database.php` — `Database::getInstance()->getConnection()` PDO MySQL singleton with `utf8mb4_unicode_ci`.
- `app/Core/Router.php`, `app/Core/Controller.php`, `app/Core/View.php` — Lightweight MVC routing, JSON/view responses, template renderer.
- `index.php` — Front controller with `/api/health` route and temporary `/` fallback to `public/mockup_home_v3.html`.
- `database/schema.sql` — All 20 UTF8MB4 relational tables (`users`, `courses`, `batches`, `students`, `class_slots`, `class_sessions`, `session_requests`, `announcements`, `digital_library`, `vacations`, `fee_invoices`, `grace_overrides`, `exams`, `exam_registrations`, `exam_results`, `certificates`, `welcome_kits`, `support_tickets`, `cms_pages`, `settings`).
- `database/seed.sql` — Default admin account (`admin@kabyankur.com`), 3 sample courses, 3 batches, open slots, 2 sample holidays, CMS seed content, default settings.
- Directory tree scaffolded with `.gitkeep` placeholders.

---

## Verification Notes
- All files created and verified on disk.
- Local `php` CLI is not installed in Windows PATH, so live PHP/MySQL execution should be tested on XAMPP/Laragon or cPanel shared hosting.

---

## Next Step
Execute **Step 2** from `plan.md`:
1. Implement `app/Core/Language.php`, `lang/bn.php`, `lang/en.php`, and global `__()` translation helper with Bangla fallback.
2. Implement `app/Helpers/functions.php` and `app/Helpers/bengali_numbers.php`.
3. Implement `app/Core/Auth.php` (login, bcrypt, role guards, CSRF).
4. Implement `app/Models/Student.php` (`REC-YYYY-XXX` ID generator, photo upload, Master Profile fields).
5. Build `app/Controllers/AuthController.php`, `views/auth/login.php`, and `views/auth/register.php` following `design.md`.
6. Update `handoff.md` upon completion.
