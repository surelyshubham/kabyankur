-- Phase 14 Migration: Targeted Class Announcements (All, Batch, Personal 1-on-1, Specialized Students, Course + Class Date/Time)
ALTER TABLE `announcements`
    MODIFY COLUMN `target_type` ENUM('all', 'course', 'batch', 'personal', 'student') NOT NULL DEFAULT 'all',
    ADD COLUMN `target_student_ids` VARCHAR(500) DEFAULT NULL AFTER `target_id`,
    ADD COLUMN `class_date` DATE DEFAULT NULL AFTER `content_en`,
    ADD COLUMN `class_time` VARCHAR(50) DEFAULT NULL AFTER `class_date`;
