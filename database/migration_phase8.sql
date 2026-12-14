-- Phase 8 Migration: Gallery & Live Attendance + Zero Merchandise Delivery Charge
SET NAMES utf8mb4;

UPDATE `merchandise_products` SET `delivery_charge` = 0.00;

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
