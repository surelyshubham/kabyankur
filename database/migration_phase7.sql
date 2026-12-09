-- Phase 7 Migration for Existing Live Databases (MySQL 5.7/8.0 & MariaDB compatible)
-- Run this once in phpMyAdmin if upgrading an existing database where users/students/fee_invoices already exist.
SET NAMES utf8mb4;

ALTER TABLE `users`
  MODIFY COLUMN `status` ENUM('active', 'pending', 'suspended', 'cancelled') NOT NULL DEFAULT 'active';

ALTER TABLE `students`
  ADD COLUMN `break_months` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `pending_profile_json`,
  ADD COLUMN `re_registration_required` TINYINT(1) NOT NULL DEFAULT 0 AFTER `break_months`;

ALTER TABLE `fee_invoices`
  ADD COLUMN `invoice_type` ENUM('monthly', 're_registration', 'admission', 'merchandise') NOT NULL DEFAULT 'monthly' AFTER `amount`;
