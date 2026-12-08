-- Migration: Tongue Twisters Practice & Voice Scoring Module
SET NAMES utf8mb4;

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
