-- Phase 11 Migration: Homepage Tutor Voice Samples
SET NAMES utf8mb4;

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
