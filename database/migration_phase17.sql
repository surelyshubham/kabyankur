-- Phase 17 Migration: Courier Tracking URL for Merchandise Orders & Welcome Kits
ALTER TABLE `merchandise_orders`
    ADD COLUMN `tracking_url` VARCHAR(500) DEFAULT NULL AFTER `tracking_number`;

ALTER TABLE `welcome_kits`
    ADD COLUMN `tracking_url` VARCHAR(500) DEFAULT NULL AFTER `tracking_number`;
