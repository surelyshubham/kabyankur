-- Kabyankur Recitation Academy - MySQL Schema (UTF8MB4 for Bengali Unicode)
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Users (Auth Accounts)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(191) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    `status` ENUM('active', 'pending', 'suspended', 'cancelled') NOT NULL DEFAULT 'active',
    `email_verify_token` VARCHAR(64) DEFAULT NULL,
    `email_verified_at` DATETIME DEFAULT NULL,
    `admin_approved_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Courses
CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `level_code` ENUM('beginner', 'intermediate', 'advanced', 'personal') NOT NULL DEFAULT 'beginner',
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `description_bn` TEXT NOT NULL,
    `description_en` TEXT DEFAULT NULL,
    `syllabus_bn` TEXT DEFAULT NULL,
    `syllabus_en` TEXT DEFAULT NULL,
    `monthly_fee` DECIMAL(10,2) NOT NULL DEFAULT 800.00,
    `exam_fee` DECIMAL(10,2) NOT NULL DEFAULT 300.00,
    `thumbnail_url` VARCHAR(500) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `show_on_home` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Batches (Group & Personal)
CREATE TABLE IF NOT EXISTS `batches` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT UNSIGNED NOT NULL,
    `name_bn` VARCHAR(255) NOT NULL,
    `name_en` VARCHAR(255) DEFAULT NULL,
    `batch_type` ENUM('group', 'personal') NOT NULL DEFAULT 'group',
    `day_of_week` VARCHAR(100) NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `max_students` INT UNSIGNED NOT NULL DEFAULT 8,
    `meet_link` VARCHAR(500) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_batches_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Unified Student Master Profile
CREATE TABLE IF NOT EXISTS `students` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL UNIQUE,
    `student_id` VARCHAR(32) NOT NULL UNIQUE COMMENT 'Format: REC-YYYY-XXX',
    `name_bn` VARCHAR(255) NOT NULL,
    `name_en` VARCHAR(255) NOT NULL,
    `photo_url` VARCHAR(500) DEFAULT NULL,
    `dob` DATE DEFAULT NULL,
    `guardian_name_bn` VARCHAR(255) DEFAULT NULL,
    `guardian_name_en` VARCHAR(255) DEFAULT NULL,
    `hometown_city` VARCHAR(120) DEFAULT NULL,
    `hometown_district` VARCHAR(120) DEFAULT NULL,
    `hometown_state` VARCHAR(120) DEFAULT NULL,
    `hometown_country` VARCHAR(120) DEFAULT 'India',
    `address` TEXT DEFAULT NULL,
    `phone_whatsapp` VARCHAR(30) NOT NULL,
    `email` VARCHAR(191) NOT NULL,
    `course_id` INT UNSIGNED DEFAULT NULL,
    `batch_id` INT UNSIGNED DEFAULT NULL,
    `class_type` ENUM('group', 'personal') NOT NULL DEFAULT 'group',
    `google_email` VARCHAR(191) DEFAULT NULL,
    `google_refresh_token` TEXT DEFAULT NULL,
    `ics_feed_token` VARCHAR(64) DEFAULT NULL UNIQUE,
    `pending_profile_json` JSON DEFAULT NULL COMMENT 'Locked certificate-critical edits awaiting admin approval',
    `break_months` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `re_registration_required` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_students_batch` (`batch_id`),
    INDEX `idx_students_hometown` (`hometown_city`, `hometown_district`),
    CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_students_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_students_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Open Teaching Slots (Public Availability)
CREATE TABLE IF NOT EXISTS `class_slots` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `batch_id` INT UNSIGNED DEFAULT NULL,
    `course_id` INT UNSIGNED NOT NULL,
    `day_of_week` VARCHAR(100) NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `slot_type` ENUM('group', 'personal') NOT NULL DEFAULT 'group',
    `total_seats` INT UNSIGNED NOT NULL DEFAULT 8,
    `booked_seats` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `show_on_home` TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT `fk_slots_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_slots_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Scheduled Class Sessions & Reschedules
CREATE TABLE IF NOT EXISTS `class_sessions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `batch_id` INT UNSIGNED DEFAULT NULL,
    `student_id` INT UNSIGNED DEFAULT NULL COMMENT 'Set for 1-on-1 personal classes',
    `session_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `status` ENUM('scheduled', 'cancelled', 'rescheduled', 'holiday') NOT NULL DEFAULT 'scheduled',
    `original_date` DATE DEFAULT NULL,
    `reason_bn` VARCHAR(500) DEFAULT NULL,
    `reason_en` VARCHAR(500) DEFAULT NULL,
    `google_event_id` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_sessions_date` (`session_date`),
    CONSTRAINT `fk_sessions_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sessions_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Personal 1-on-1 Absence & Reschedule Requests
CREATE TABLE IF NOT EXISTS `session_requests` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL,
    `session_id` INT UNSIGNED NOT NULL,
    `request_type` ENUM('absence', 'reschedule') NOT NULL DEFAULT 'reschedule',
    `requested_date` DATE DEFAULT NULL,
    `requested_time` TIME DEFAULT NULL,
    `reason` TEXT DEFAULT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `admin_note` VARCHAR(500) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_req_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_req_session` FOREIGN KEY (`session_id`) REFERENCES `class_sessions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Targeted Announcements & Google Meet Publisher
CREATE TABLE IF NOT EXISTS `announcements` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `target_type` ENUM('all', 'course', 'batch', 'personal', 'student') NOT NULL DEFAULT 'all',
    `target_id` INT UNSIGNED DEFAULT NULL,
    `target_student_ids` VARCHAR(500) DEFAULT NULL,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `content_bn` TEXT NOT NULL,
    `content_en` TEXT DEFAULT NULL,
    `class_date` DATE DEFAULT NULL,
    `class_time` VARCHAR(50) DEFAULT NULL,
    `meet_link` VARCHAR(500) DEFAULT NULL,
    `is_highlighted` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Digital Library (YouTube, Google Drive Audio, Poem Lyrics, Drive PDFs)
CREATE TABLE IF NOT EXISTS `digital_library` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT UNSIGNED DEFAULT NULL,
    `batch_id` INT UNSIGNED DEFAULT NULL,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `media_type` ENUM('youtube', 'drive_audio', 'lyrics_text', 'drive_pdf') NOT NULL,
    `media_url` VARCHAR(500) DEFAULT NULL,
    `lyrics_bn` LONGTEXT DEFAULT NULL,
    `lyrics_en` LONGTEXT DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_lib_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_lib_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Vacation & Annual Holiday Calendar
CREATE TABLE IF NOT EXISTS `vacations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `description_bn` TEXT DEFAULT NULL,
    `description_en` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Monthly Fee Invoices & Payment Ledger
CREATE TABLE IF NOT EXISTS `fee_invoices` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `invoice_no` VARCHAR(40) NOT NULL UNIQUE,
    `student_id` INT UNSIGNED NOT NULL,
    `billing_month` TINYINT UNSIGNED NOT NULL,
    `billing_year` SMALLINT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `invoice_type` ENUM('monthly', 're_registration', 'admission', 'merchandise') NOT NULL DEFAULT 'monthly',
    `due_date` DATE NOT NULL,
    `status` ENUM('unpaid', 'paid', 'overdue') NOT NULL DEFAULT 'unpaid',
    `payment_method` VARCHAR(50) DEFAULT NULL COMMENT 'razorpay, upi, cash, bank_transfer',
    `transaction_ref` VARCHAR(191) DEFAULT NULL,
    `note` VARCHAR(500) DEFAULT NULL,
    `paid_at` DATETIME DEFAULT NULL,
    `invoice_pdf_path` VARCHAR(500) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_student_month` (`student_id`, `billing_month`, `billing_year`),
    INDEX `idx_invoice_period` (`billing_year`, `billing_month`, `status`),
    CONSTRAINT `fk_invoice_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Single-Month Grace Override (Unlocks Meet Link before payment clears)
CREATE TABLE IF NOT EXISTS `grace_overrides` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL,
    `billing_month` TINYINT UNSIGNED NOT NULL,
    `billing_year` SMALLINT UNSIGNED NOT NULL,
    `reason` VARCHAR(255) DEFAULT NULL,
    `granted_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_grace_month` (`student_id`, `billing_month`, `billing_year`),
    CONSTRAINT `fk_grace_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Biannual Exams (2 Cycles per Academic Year)
CREATE TABLE IF NOT EXISTS `exams` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `academic_year` SMALLINT UNSIGNED NOT NULL,
    `exam_cycle` ENUM('term_1', 'term_2') NOT NULL COMMENT 'term_1=Half-Yearly, term_2=Annual',
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `eligible_batch_ids` VARCHAR(255) DEFAULT NULL COMMENT 'Comma-separated batch IDs or NULL for all',
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `registration_deadline` DATE NOT NULL,
    `exam_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `custom_fields_json` JSON DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Exam Registrations
CREATE TABLE IF NOT EXISTS `exam_registrations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `exam_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `pieces_to_recite` TEXT NOT NULL,
    `level_name` VARCHAR(120) NOT NULL,
    `custom_answers_json` JSON DEFAULT NULL,
    `payment_status` ENUM('not_required', 'pending', 'paid') NOT NULL DEFAULT 'not_required',
    `status` ENUM('submitted', 'approved', 'rejected') NOT NULL DEFAULT 'submitted',
    `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_exam_student` (`exam_id`, `student_id`),
    CONSTRAINT `fk_ereg_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ereg_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Exam Results
CREATE TABLE IF NOT EXISTS `exam_results` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `exam_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `marks_obtained` DECIMAL(5,2) NOT NULL,
    `max_marks` DECIMAL(5,2) NOT NULL DEFAULT 100.00,
    `grade` VARCHAR(20) NOT NULL,
    `pass_status` ENUM('pass', 'distinction', 'fail') NOT NULL DEFAULT 'pass',
    `remarks_bn` TEXT DEFAULT NULL,
    `remarks_en` TEXT DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    UNIQUE KEY `uniq_res_exam_student` (`exam_id`, `student_id`),
    CONSTRAINT `fk_eres_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_eres_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Hybrid Certificates Vault (Auto-Generated + Manual Upload)
CREATE TABLE IF NOT EXISTS `certificates` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `certificate_no` VARCHAR(40) NOT NULL UNIQUE,
    `student_id` INT UNSIGNED NOT NULL,
    `exam_id` INT UNSIGNED DEFAULT NULL,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `cert_type` ENUM('auto', 'manual') NOT NULL DEFAULT 'auto',
    `file_path` VARCHAR(500) NOT NULL,
    `verification_hash` VARCHAR(64) NOT NULL UNIQUE,
    `issue_date` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_cert_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cert_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Complimentary Welcome Kit (T-Shirt & Uttoriyo)
CREATE TABLE IF NOT EXISTS `welcome_kits` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL UNIQUE,
    `tshirt_size` ENUM('XS', 'S', 'M', 'L', 'XL', 'XXL') NOT NULL DEFAULT 'M',
    `uttoriyo_size` VARCHAR(60) NOT NULL DEFAULT 'Standard',
    `status` ENUM('pending', 'dispatched', 'delivered') NOT NULL DEFAULT 'pending',
    `courier_name` VARCHAR(120) DEFAULT NULL,
    `tracking_number` VARCHAR(120) DEFAULT NULL,
    `tracking_url` VARCHAR(500) DEFAULT NULL,
    `notes` VARCHAR(500) DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_kit_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Support Desk & Pre-Enrollment Inquiries
CREATE TABLE IF NOT EXISTS `support_tickets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED DEFAULT NULL,
    `visitor_name` VARCHAR(150) DEFAULT NULL,
    `visitor_email` VARCHAR(191) DEFAULT NULL,
    `visitor_phone` VARCHAR(30) DEFAULT NULL,
    `category` ENUM('inquiry', 'slot_request', 'schedule', 'payment', 'class_access', 'other') NOT NULL DEFAULT 'inquiry',
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('open', 'in_progress', 'resolved') NOT NULL DEFAULT 'open',
    `admin_reply` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_ticket_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. Bilingual Website CMS Content
CREATE TABLE IF NOT EXISTS `cms_pages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `page_key` VARCHAR(60) NOT NULL,
    `section_key` VARCHAR(80) NOT NULL,
    `content_bn` LONGTEXT NOT NULL,
    `content_en` LONGTEXT DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_page_section` (`page_key`, `section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. System Settings (Google OAuth, SMTP, Payment Keys)
CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(100) PRIMARY KEY,
    `setting_value` TEXT DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. Tongue Twisters Practice
CREATE TABLE IF NOT EXISTS `tongue_twisters` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `batch_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = All Batches',
    `language` ENUM('bn', 'en', 'both') NOT NULL DEFAULT 'bn',
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `text_bn` TEXT DEFAULT NULL,
    `text_en` TEXT DEFAULT NULL,
    `tutor_audio_path` VARCHAR(500) DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_tt_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. Tongue Twister Student Voice Submissions & Scores
CREATE TABLE IF NOT EXISTS `tongue_twister_submissions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tongue_twister_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `audio_path` VARCHAR(500) NOT NULL,
    `score` DECIMAL(5,2) DEFAULT NULL,
    `max_score` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
    `tutor_feedback` VARCHAR(500) DEFAULT NULL,
    `status` ENUM('submitted', 'reviewed') NOT NULL DEFAULT 'submitted',
    `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `reviewed_at` DATETIME DEFAULT NULL,
    CONSTRAINT `fk_tts_tt` FOREIGN KEY (`tongue_twister_id`) REFERENCES `tongue_twisters`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tts_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. Events (Online & Offline, Free & Paid with Student Discount)
CREATE TABLE IF NOT EXISTS `events` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(160) NOT NULL UNIQUE,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `description_bn` LONGTEXT NOT NULL,
    `description_en` LONGTEXT DEFAULT NULL,
    `banner_url` VARCHAR(500) DEFAULT NULL,
    `event_mode` ENUM('online', 'offline') NOT NULL DEFAULT 'online',
    `meet_link` VARCHAR(500) DEFAULT NULL COMMENT 'Hidden until registration confirmed',
    `venue_address` TEXT DEFAULT NULL,
    `google_maps_url` VARCHAR(500) DEFAULT NULL,
    `is_paid` TINYINT(1) NOT NULL DEFAULT 0,
    `guest_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `student_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Discounted or 0 fee for enrolled students',
    `max_seats` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = Unlimited',
    `start_datetime` DATETIME NOT NULL,
    `end_datetime` DATETIME NOT NULL,
    `registration_deadline` DATETIME NOT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_events_dates` (`start_datetime`, `end_datetime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 24. Event Partners (Multiple Partners per Event)
CREATE TABLE IF NOT EXISTS `event_partners` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `partner_name` VARCHAR(255) NOT NULL,
    `partner_role` VARCHAR(120) DEFAULT NULL COMMENT 'e.g. Co-Host, Venue Partner, Media Partner',
    `partner_url` VARCHAR(500) DEFAULT NULL,
    `partner_logo_url` VARCHAR(500) DEFAULT NULL,
    CONSTRAINT `fk_ep_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 25. Event Registrations (Enrolled Students + Single-Event Non-Student Guests)
CREATE TABLE IF NOT EXISTS `event_registrations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL for non-student guest registrations',
    `attendee_type` ENUM('student', 'guest') NOT NULL DEFAULT 'guest',
    `attendee_name` VARCHAR(255) NOT NULL,
    `attendee_email` VARCHAR(191) NOT NULL,
    `attendee_phone` VARCHAR(30) NOT NULL,
    `city` VARCHAR(120) DEFAULT NULL,
    `fee_applicable` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `payment_status` ENUM('free', 'pending', 'paid', 'failed') NOT NULL DEFAULT 'free',
    `cashfree_order_id` VARCHAR(120) DEFAULT NULL UNIQUE,
    `payment_ref` VARCHAR(191) DEFAULT NULL,
    `registration_code` VARCHAR(40) NOT NULL UNIQUE,
    `email_sent` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_event_email` (`event_id`, `attendee_email`),
    CONSTRAINT `fk_er_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_er_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 26. Merchandise Products (Admin Managed)
CREATE TABLE IF NOT EXISTS `merchandise_products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `name_bn` VARCHAR(255) NOT NULL,
    `name_en` VARCHAR(255) DEFAULT NULL,
    `description_bn` TEXT DEFAULT NULL,
    `description_en` TEXT DEFAULT NULL,
    `category` ENUM('tshirt', 'uttoriyo', 'bundle', 'other') NOT NULL DEFAULT 'tshirt',
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `max_price` DECIMAL(10,2) DEFAULT NULL,
    `delivery_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `image_url` VARCHAR(500) DEFAULT NULL,
    `sizes_json` JSON DEFAULT NULL COMMENT 'e.g. ["24\"","26\"","28\"","30\"","32\"","34\""]',
    `size_prices_json` JSON DEFAULT NULL COMMENT 'e.g. {"24\"":350,"26\"":350,"30\"":400}',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 27. Merchandise Orders (Admission Add-on & Student Portal Store)
CREATE TABLE IF NOT EXISTS `merchandise_orders` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_no` VARCHAR(40) NOT NULL UNIQUE,
    `student_id` INT UNSIGNED DEFAULT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `order_source` ENUM('admission', 'portal') NOT NULL DEFAULT 'portal',
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `delivery_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `payment_method` ENUM('cashfree', 'manual', 'invoice') NOT NULL DEFAULT 'cashfree',
    `payment_status` ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    `cashfree_order_id` VARCHAR(120) DEFAULT NULL UNIQUE,
    `payment_ref` VARCHAR(191) DEFAULT NULL,
    `shipping_address` TEXT DEFAULT NULL,
    `phone_whatsapp` VARCHAR(30) DEFAULT NULL,
    `order_status` ENUM('pending', 'confirmed', 'dispatched', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    `courier_name` VARCHAR(120) DEFAULT NULL,
    `tracking_number` VARCHAR(120) DEFAULT NULL,
    `tracking_url` VARCHAR(500) DEFAULT NULL,
    `admin_notes` VARCHAR(500) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_mo_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_mo_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 28. Merchandise Order Line Items
CREATE TABLE IF NOT EXISTS `merchandise_order_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED DEFAULT NULL,
    `product_name_bn` VARCHAR(255) NOT NULL,
    `product_name_en` VARCHAR(255) DEFAULT NULL,
    `size_label` VARCHAR(60) DEFAULT 'Standard',
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `line_total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT `fk_moi_order` FOREIGN KEY (`order_id`) REFERENCES `merchandise_orders`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_moi_product` FOREIGN KEY (`product_id`) REFERENCES `merchandise_products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 29. Tongue Twister Monthly Points Ledger
CREATE TABLE IF NOT EXISTS `tongue_twister_points_ledger` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL,
    `submission_id` INT UNSIGNED DEFAULT NULL UNIQUE,
    `points_month` TINYINT UNSIGNED NOT NULL,
    `points_year` SMALLINT UNSIGNED NOT NULL,
    `points` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    `reason` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tt_points_period` (`student_id`, `points_year`, `points_month`),
    CONSTRAINT `fk_ttpl_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ttpl_sub` FOREIGN KEY (`submission_id`) REFERENCES `tongue_twister_submissions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 30. Event-Wise & Academy Photo Gallery
CREATE TABLE IF NOT EXISTS `gallery_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = General Academy Gallery',
    `title_bn` VARCHAR(255) DEFAULT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `image_url` VARCHAR(500) NOT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_gallery_event` (`event_id`),
    CONSTRAINT `fk_gal_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 31. Live Class Attendance Register
CREATE TABLE IF NOT EXISTS `attendance_records` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL,
    `batch_id` INT UNSIGNED DEFAULT NULL,
    `attendance_date` DATE NOT NULL,
    `status` ENUM('present', 'absent', 'late') NOT NULL DEFAULT 'present',
    `remarks` VARCHAR(255) DEFAULT NULL,
    `marked_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_stu_date` (`student_id`, `attendance_date`),
    INDEX `idx_att_batch_date` (`batch_id`, `attendance_date`),
    CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_att_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 32. Google Business Profile (GMB) Reviews
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `reviewer_name` VARCHAR(150) DEFAULT NULL,
    `reviewer_role` VARCHAR(150) DEFAULT 'Google Review',
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `review_text` TEXT DEFAULT NULL,
    `screenshot_url` VARCHAR(500) DEFAULT NULL,
    `source` VARCHAR(60) NOT NULL DEFAULT 'Google Maps',
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 33. Homepage Tutor Voice Samples (Admin Managed)
CREATE TABLE IF NOT EXISTS `voice_samples` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title_bn` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `subtitle_bn` VARCHAR(255) DEFAULT NULL,
    `subtitle_en` VARCHAR(255) DEFAULT NULL,
    `audio_url` VARCHAR(500) NOT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
