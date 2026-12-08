# Kabyankur (কাব্যাঙ্কুর) — Detailed Project Status & Session Handoff (`handoff.md`)

**Last Updated:** 2026-12-08 20:50 IST
**Repository:** `https://github.com/surelyshubham/kabyankur.git`
**Branch:** `main`
**Active Design Reference:** `design.md` (Locked to **Mockup V3 — Global Conservatory & Tiro Bangla**)
**Active Plan Reference:** `plan.md`

---

## 1. Overall Progress Snapshot (`6 / 13` Implementation Steps Completed — Phase 1 & Phase 2 Complete!)

| Phase | Step | Description | Status |
| :--- | :---: | :--- | :--- |
| **Pre-Build** | — | Brand Identity (`logo.png`, `design.md`), 3 Responsive Homepage Mockups, Client Hub (`public/index.html`) | **Done** |
| **Phase 1** | **Steps 1–3** | Scaffolding, `.htaccess`, 20-Table MySQL Schema, Bilingual Engine, Auth, Master Profile & Full Mockup V3 CMS Website | **Done** |
| **Phase 2** | **Step 4** | Google Calendar OAuth2 Service, Student `.ics` Feed, Batch & Slot Management (`BatchController`) | **Done** |
| **Phase 2** | **Step 5** | Class Reschedule, 1-Click Cancellation, 1-on-1 Absence Workflow & `MailService` | **Done** |
| **Phase 2** | **Step 6** | Portal Shell (`portal.css`), Student Dashboard, Announcements, Profile & 15th-of-the-Month `FeeGate` | **Done** |
| **Phase 3** | **Step 7** | Digital Library (YouTube Unlisted, Google Drive Audio, Poem Lyrics Reader, Drive PDFs) | **Next** |
| **Phase 3** | **Steps 8–10** | Vacation Calendar, Fee Ledger & Bangla PDFs (`mPDF`), Biannual Exams & Hybrid Certificates + QR Verify | Pending |
| **Phase 4** | **Steps 11–13** | Welcome Kit Tracker, Support Desk, Admin Dashboard & CMS, Shared Hosting Cron & Verification | Pending |

---

## 2. Files Created / Modified in Phase 2 (Steps 4–6)
- `app/Services/GoogleCalendarService.php` — Pure-PHP cURL OAuth2 refresh token flow + Google Calendar event create/patch/delete.
- `app/Controllers/GoogleCalendarController.php` — Tutor/Student OAuth connect & callback + `/calendar/feed/{token}.ics` WebCal feed.
- `app/Models/Batch.php` & `app/Controllers/BatchController.php` — Group & 1-on-1 batch creation, open slot publishing, unassigned student assignment.
- `app/Services/MailService.php` — UTF-8 HTML email wrapper (PHPMailer SMTP if bundled, `mail()` fallback).
- `app/Models/ClassSession.php` & `app/Models/SessionRequest.php` & `app/Controllers/ClassScheduleController.php` — 1-click Group off/reschedule + 1-on-1 absence/reschedule request & approval workflow.
- `app/Helpers/FeeGate.php` — `FeeGate::getCurrentMonthStatus()` & `FeeGate::isMeetLinkAllowed()` enforcing 15th-of-month unpaid Meet link lockout + Grace Override.
- `app/Models/Announcement.php` & `app/Controllers/StudentController.php` — Student dashboard, announcements, profile (direct contact edits + pending admin approval for legal/guardian names).
- `public/css/portal.css`, `public/js/portal.js`, `views/layouts/{admin,student}.php`, `views/admin/batches/*`, `views/admin/schedule/index.php`, `views/student/{dashboard,announcements,profile,reschedule_request}.php`.
- `index.php` — Wired all Phase 2 routes.

---

## 3. Exact Next Action (Phase 3 — Step 7 in `plan.md`)
Implement **Step 7: Digital Library (YouTube, Google Drive Audio & Poem Lyrics)**:
1. Build `app/Models/LibraryItem.php` and `app/Controllers/LibraryController.php`.
2. Build `views/student/library.php` (tabs for YouTube unlisted embeds, Google Drive audio player, Bangla/English Poem Lyrics reader, Drive PDFs).
3. Build `views/admin/library/index.php` & `create.php` (publish/unpublish, tag by course/batch).
4. Update `plan.md` (`[x]` Step 7) and `handoff.md`.
