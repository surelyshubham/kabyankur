# Kabyankur (কাব্যাঙ্কুর) — Detailed Project Status & Session Handoff (`handoff.md`)

**Last Updated:** 2026-12-08 20:58 IST
**Repository:** `https://github.com/surelyshubham/kabyankur.git`
**Branch:** `main`
**Active Design Reference:** `design.md` (Locked to **Mockup V3 — Global Conservatory & Tiro Bangla**)
**Active Plan Reference:** `plan.md`

---

## 1. Overall Progress Snapshot (`10 / 13` Implementation Steps Completed — Phases 1, 2 & 3 Complete!)

| Phase | Step | Description | Status |
| :--- | :---: | :--- | :--- |
| **Phase 1** | **Steps 1–3** | Scaffolding, `.htaccess`, 20-Table MySQL Schema, Bilingual Engine, Auth, Master Profile & Full Mockup V3 CMS Website | **Done** |
| **Phase 2** | **Steps 4–6** | Google Calendar OAuth2, `.ics` Feed, Batch Management, Reschedules, Student Portal & 15th Fee Gate | **Done** |
| **Phase 3** | **Step 7** | Digital Library (YouTube Unlisted, Google Drive Audio, Poem Lyrics Reader, Drive PDFs) | **Done** |
| **Phase 3** | **Step 8** | Vacation & Annual Holiday Calendar + Auto-Holiday Session Marking | **Done** |
| **Phase 3** | **Step 9** | Fee Payments, Monthly Ledger, Offline Entry, Grace Override & Bangla PDF Invoices (`PdfService`) | **Done** |
| **Phase 3** | **Step 10** | Biannual Exams (Term 1 & Term 2), Results Manager, Hybrid Certificate Engine & Public QR Verification | **Done** |
| **Phase 4** | **Steps 11–13** | Welcome Kit Tracker, Support Desk, Admin Dashboard & CMS, Shared Hosting Cron & Final Verification | **Next** |

---

## 2. Files Created / Modified in Phase 3 (Steps 7–10)
- `app/Models/LibraryItem.php`, `app/Controllers/LibraryController.php`, `views/student/library.php`, `views/admin/library/index.php` — YouTube, Google Drive audio/PDF, and Poem Lyrics reader.
- `app/Models/Vacation.php`, `app/Controllers/VacationController.php`, `views/student/vacations.php`, `views/admin/vacations.php` — Annual holidays + auto-marking coinciding class sessions.
- `app/Services/PdfService.php`, `app/Models/FeeInvoice.php`, `app/Controllers/FeeController.php`, `views/pdf/invoice.php`, `views/student/fees.php`, `views/admin/fees/index.php` — Online/offline fee payments, Grace Override, and Bangla PDF invoices.
- `app/Models/Exam.php`, `app/Models/Certificate.php`, `app/Controllers/ExamController.php`, `app/Controllers/CertificateController.php`, `views/pdf/certificate_template.php`, `views/student/{exams/index,results,certificates}.php`, `views/admin/{exams,certificates}/index.php`, `views/public/verify_certificate.php` — Biannual exams, results, auto/manual certificates, and public verification.
- `index.php` — Wired all Phase 3 routes.

---

## 3. Exact Next Action (Phase 4 — Steps 11–13 in `plan.md`)
Implement **Phase 4** to complete the entire platform:
1. **Step 11:** Welcome Kit Tracker (`WelcomeKitController`, size counts, Pending/Dispatched/Delivered + courier tracking) & Support Desk (`SupportController`, student/visitor tickets + admin inbox replies).
2. **Step 12:** Admin Control Panel (`AdminController`, KPIs Dashboard, Student Directory with batch/fee/hometown filters & legal name approval, Bilingual Website CMS Editor, System Settings, Targeted Announcements & Meet Publisher).
3. **Step 13:** Shared Hosting Daily Cron (`scripts/cron_daily.php`), `docs/SHARED_HOSTING_SETUP.md`, final Playwright responsiveness check & `handoff.md` update.
