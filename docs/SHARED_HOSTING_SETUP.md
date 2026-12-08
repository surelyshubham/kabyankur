# Kabyankur (কাব্যাঙ্কুর) — cPanel / Shared Linux Hosting Setup Guide

## 1. Upload Application Files
1. Upload the project files (`app/`, `config/`, `database/`, `lang/`, `public/`, `scripts/`, `storage/`, `views/`, `.htaccess`, `index.php`) to your `public_html/` directory (excluding `.git/` and `docs/`).
2. Ensure writable permissions (`0755` or `0775`) on:
   - `public/uploads/photos/`
   - `public/uploads/certificates/`
   - `storage/invoices/`
   - `storage/certificates/`

## 2. Create MySQL Database & Import Schema
1. In **cPanel → MySQL® Databases**, create a database and user, and grant **ALL PRIVILEGES**.
2. In **cPanel → phpMyAdmin**, select the database and import:
   - `database/schema.sql` (20 UTF8MB4 tables)
   - `database/seed.sql` (initial admin, courses, batches, slots, holidays, CMS content)
3. Update `config/config.php` with your DB `name`, `user`, `pass`, SMTP email credentials, and Google OAuth client ID/secret.
4. Log in to `/login` using `admin@kabyankur.com` and immediately change the admin password.

## 3. Optional Bangla PDF Engine (`mPDF`)
- For direct server-side PDF downloads, upload `vendor/` (from `composer require mpdf/mpdf phpmailer/phpmailer`) and place `HindSiliguri-Regular.ttf` & `HindSiliguri-Bold.ttf` in `public/fonts/`.
- If `vendor/` is not uploaded, `PdfService` automatically renders print-ready Bengali HTML invoices and landscape certificates using `Tiro Bangla` with 1-click **Print / Save PDF**.

## 4. Daily Cron Job (15th Fee Gate & Reminders)
In **cPanel → Cron Jobs**, add a daily job at `0 6 * * *`:
```bash
/usr/local/bin/php -q /home/YOUR_CPANEL_USER/public_html/scripts/cron_daily.php >/dev/null 2>&1
```
