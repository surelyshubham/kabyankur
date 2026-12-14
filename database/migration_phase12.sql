-- Phase 12 Migration: Review Screenshots Gallery in CMS
SET NAMES utf8mb4;

ALTER TABLE `reviews`
  MODIFY COLUMN `reviewer_name` VARCHAR(150) DEFAULT NULL,
  MODIFY COLUMN `review_text` TEXT DEFAULT NULL,
  ADD COLUMN `screenshot_url` VARCHAR(500) DEFAULT NULL AFTER `review_text`;
