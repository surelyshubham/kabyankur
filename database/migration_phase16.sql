-- Phase 16 Migration: Inch/Variation-Based Merchandise Pricing & Range (e.g. 24", 26", 28" => ₹350 - ₹400)
ALTER TABLE `merchandise_products`
    ADD COLUMN `max_price` DECIMAL(10,2) DEFAULT NULL AFTER `price`,
    ADD COLUMN `size_prices_json` JSON DEFAULT NULL AFTER `sizes_json`;
