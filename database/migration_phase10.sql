-- Phase 10 Migration: Homepage Visibility Controls & GMB Reviews Table
SET NAMES utf8mb4;

ALTER TABLE `courses`
  ADD COLUMN `show_on_home` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_active`;

ALTER TABLE `class_slots`
  ADD COLUMN `show_on_home` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_active`;

CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `reviewer_name` VARCHAR(150) NOT NULL,
    `reviewer_role` VARCHAR(150) DEFAULT 'Google Review',
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `review_text` TEXT NOT NULL,
    `source` VARCHAR(60) NOT NULL DEFAULT 'Google Maps',
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
