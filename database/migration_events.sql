-- Migration: Events, Multiple Partners & Cashfree Registrations
SET NAMES utf8mb4;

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

CREATE TABLE IF NOT EXISTS `event_partners` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id` INT UNSIGNED NOT NULL,
    `partner_name` VARCHAR(255) NOT NULL,
    `partner_role` VARCHAR(120) DEFAULT NULL COMMENT 'e.g. Co-Host, Venue Partner, Media Partner',
    `partner_url` VARCHAR(500) DEFAULT NULL,
    `partner_logo_url` VARCHAR(500) DEFAULT NULL,
    CONSTRAINT `fk_ep_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
