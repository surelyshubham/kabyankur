-- Phase 9 Migration: Two-Step Account Verification (Email Verification + Admin Approval)
SET NAMES utf8mb4;

ALTER TABLE `users`
  ADD COLUMN `email_verify_token` VARCHAR(64) DEFAULT NULL AFTER `status`,
  ADD COLUMN `email_verified_at` DATETIME DEFAULT NULL AFTER `email_verify_token`,
  ADD COLUMN `admin_approved_at` DATETIME DEFAULT NULL AFTER `email_verified_at`;

-- Preserve access for existing active users (Admin + pre-existing students)
UPDATE `users`
SET `email_verified_at` = COALESCE(`email_verified_at`, NOW()),
    `admin_approved_at` = COALESCE(`admin_approved_at`, NOW())
WHERE `status` = 'active';

-- Update official Phone / WhatsApp number
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES ('whatsapp_number', '+91 90075 89366')
ON DUPLICATE KEY UPDATE `setting_value` = '+91 90075 89366';
