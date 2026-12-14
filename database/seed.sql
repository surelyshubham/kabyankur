-- Kabyankur Recitation Academy - Official Seed Data (Idempotent / Safe to Re-Import)
SET NAMES utf8mb4;

-- 1. Default Tutor Admin Account (Password: password — change immediately after login!)
INSERT INTO `users` (`email`, `password_hash`, `role`, `status`, `email_verified_at`, `admin_approved_at`) VALUES
('admin@kabyankur.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', NOW(), NOW())
ON DUPLICATE KEY UPDATE `email_verified_at` = COALESCE(`email_verified_at`, NOW()), `admin_approved_at` = COALESCE(`admin_approved_at`, NOW());

-- 2. Official 4 Age Divisions + Personal 1-on-1 Mentorship (Upsert by slug)
INSERT INTO `courses` (`slug`, `level_code`, `title_bn`, `title_en`, `description_bn`, `description_en`, `syllabus_bn`, `syllabus_en`, `monthly_fee`, `exam_fee`, `thumbnail_url`) VALUES
('ahladi', 'beginner', 'বিভাগ আহ্লাদী (২.৫ – ৭ বছর)', 'Division Ahladi (Ages 2.5 – 7 yrs)', 'মাসে ৪টি ক্লাস (৩টি আবৃত্তি ও ১টি কণ্ঠস্বর ও উচ্চারণ অনুশীলন)। ছোটদের জড়তা কাটানো, শ-ষ-স-র-ড়-ঢ় শুদ্ধ উচ্চারণ ও ছন্দময় কবিতা পাঠ।', '4 classes/month (3 recitation + 1 voice & articulation). Overcoming shyness, phonetics, and joyful rhythmic rhymes.', 'বর্ণোচ্চারণ, স্বরক্ষেপণ, ছড়ার ছন্দ, সূচিপত্র সহ কবিতার খাতা', 'Phonetics, vocal warmups, rhyme meter, indexed notebook practice', 800.00, 300.00, 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80'),
('kisholoy', 'intermediate', 'বিভাগ কিশলয় (৮ – ১৩ বছর)', 'Division Kisholoy (Ages 8 – 13 yrs)', 'মাসে ৪টি ক্লাস (৩টি আবৃত্তি ও ১টি ভয়েস/আর্টিকুলেশন) এবং বাংলা পড়া শেখার জন্য মাসে ১টি অতিরিক্ত শনি/রবিবার গল্পপাঠের ক্লাস।', '4 classes/month (3 recitation + 1 voice/articulation) plus 1 monthly weekend story-reading class for Bangla reading fluency.', 'শুদ্ধ উচ্চারণ, গল্পপাঠ, ভাব ও রস, মঞ্চ উপস্থাপন', 'Articulation, story reading, poetic expression, stage presentation', 800.00, 300.00, 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80'),
('sobujer-obhijaan', 'intermediate', 'বিভাগ সবুজের অভিযান (১৩+ – ১৭ বছর)', 'Division Sobujer Obhijaan (Ages 13+ – 17 yrs)', 'মাসে ৪টি ক্লাস (৩টি আবৃত্তি ও ১টি ভয়েস/আর্টিকুলেশন)। ছন্দ বিশ্লেষণ, কণ্ঠ-পরিমার্জন ও একক পরিবেশনা।', '4 classes/month (3 recitation + 1 voice/articulation). Meter analysis, vocal modulation & solo performance.', 'মাত্রাবৃত্ত ও অক্ষরবৃত্ত ছন্দ, আবৃত্তি ও উপস্থাপনা', 'Poetic meters, recitation technique & solo delivery', 900.00, 350.00, 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80'),
('sesh-saptak', 'advanced', 'বিভাগ শেষ সপ্তক (১৮+ বছর)', 'Division Sesh Saptak (Ages 18+)', 'মাসে ৪টি ক্লাস (৩টি আবৃত্তি ও ১টি ভয়েস/আর্টিকুলেশন) এবং মাঝে মাঝে শ্রুতিনাটক ও গল্পপাঠ। সর্বোচ্চ বয়সের কোনো সীমা নেই।', '4 classes/month (3 recitation + 1 voice/articulation) with occasional audio drama & story reading. No upper age limit.', 'উচ্চাঙ্গ কবিতা, শ্রুতিনাটক, গল্পপাঠ ও মাইক্রোফোন টেকনিক', 'Classical poetry, audio drama, story reading & mic mastery', 1000.00, 400.00, 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=800&q=80'),
('personal-mentorship', 'personal', 'ব্যক্তিগত ১-অন-১ কোচিং (৩০ মিনিট)', 'Personal 1-on-1 Coaching (30 Mins)', '৩০ মিনিটের একক কণ্ঠ-পরিমার্জন, ব্যক্তিগত সময়সূচি ও সরাসরি মেন্টরশিপ।', '30-minute individualized 1-on-1 vocal coaching, custom schedule, and direct mentorship.', 'ব্যক্তিগত উচ্চারণ সংশোধন, কণ্ঠস্বর পরিমার্জন, মঞ্চ প্রস্তুতি', 'Individualized articulation, voice modulation, stage prep', 1500.00, 300.00, 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80')
ON DUPLICATE KEY UPDATE
  `level_code` = VALUES(`level_code`),
  `title_bn` = VALUES(`title_bn`),
  `title_en` = VALUES(`title_en`),
  `description_bn` = VALUES(`description_bn`),
  `description_en` = VALUES(`description_en`),
  `syllabus_bn` = VALUES(`syllabus_bn`),
  `syllabus_en` = VALUES(`syllabus_en`),
  `monthly_fee` = VALUES(`monthly_fee`),
  `exam_fee` = VALUES(`exam_fee`);

-- 3. Official Weekly Group Batches (1 hour, capacity 10-12) & Personal 1-on-1 Slots (30 mins)
INSERT INTO `batches` (`course_id`, `name_bn`, `name_en`, `batch_type`, `day_of_week`, `start_time`, `end_time`, `max_students`)
SELECT c.id, v.name_bn, v.name_en, v.batch_type, v.day_of_week, v.start_time, v.end_time, v.max_students
FROM (
  SELECT 'ahladi' AS slug, 'বিভাগ আহ্লাদী — ব্যাচ ১ (সোমবার)' AS name_bn, 'Ahladi Batch 1 (Monday)' AS name_en, 'group' AS batch_type, 'Monday' AS day_of_week, '20:00:00' AS start_time, '21:00:00' AS end_time, 10 AS max_students
  UNION ALL SELECT 'ahladi', 'বিভাগ আহ্লাদী — ব্যাচ ২ (বৃহস্পতিবার)', 'Ahladi Batch 2 (Thursday)', 'group', 'Thursday', '19:30:00', '20:30:00', 10
  UNION ALL SELECT 'kisholoy', 'কিশলয় + সবুজের অভিযান — ব্যাচ ১ (মঙ্গলবার)', 'Kisholoy + Sobujer Obhijaan Batch 1 (Tuesday)', 'group', 'Tuesday', '20:05:00', '21:05:00', 12
  UNION ALL SELECT 'sobujer-obhijaan', 'কিশলয় + সবুজের অভিযান — ব্যাচ ২ (শনিবার)', 'Kisholoy + Sobujer Obhijaan Batch 2 (Saturday)', 'group', 'Saturday', '21:10:00', '22:10:00', 12
  UNION ALL SELECT 'sesh-saptak', 'বিভাগ শেষ সপ্তক (মঙ্গলবার)', 'Sesh Saptak Batch (Tuesday)', 'group', 'Tuesday', '21:05:00', '22:05:00', 12
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (সোমবার রাত ৯:০৫)', 'Personal 1-on-1 (Mon 9:05 PM)', 'personal', 'Monday', '21:05:00', '21:35:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (সোমবার রাত ৯:৩৫)', 'Personal 1-on-1 (Mon 9:35 PM)', 'personal', 'Monday', '21:35:00', '22:05:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (মঙ্গলবার সন্ধ্যা ৭:৩০)', 'Personal 1-on-1 (Tue 7:30 PM)', 'personal', 'Tuesday', '19:30:00', '20:00:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (বুধবার রাত ৮:০০)', 'Personal 1-on-1 (Wed 8:00 PM)', 'personal', 'Wednesday', '20:00:00', '20:30:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (বুধবার রাত ৮:৩৫)', 'Personal 1-on-1 (Wed 8:35 PM)', 'personal', 'Wednesday', '20:35:00', '21:05:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (বুধবার রাত ৯:০৫)', 'Personal 1-on-1 (Wed 9:05 PM)', 'personal', 'Wednesday', '21:05:00', '21:35:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (বৃহস্পতিবার রাত ৮:৩৫)', 'Personal 1-on-1 (Thu 8:35 PM)', 'personal', 'Thursday', '20:35:00', '21:05:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (বৃহস্পতিবার রাত ৯:০৫)', 'Personal 1-on-1 (Thu 9:05 PM)', 'personal', 'Thursday', '21:05:00', '21:35:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শুক্রবার রাত ৮:০০)', 'Personal 1-on-1 (Fri 8:00 PM)', 'personal', 'Friday', '20:00:00', '20:30:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শুক্রবার রাত ৮:৩০)', 'Personal 1-on-1 (Fri 8:30 PM)', 'personal', 'Friday', '20:30:00', '21:00:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শুক্রবার রাত ৯:০০)', 'Personal 1-on-1 (Fri 9:00 PM)', 'personal', 'Friday', '21:00:00', '21:30:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শুক্রবার রাত ৯:৩০)', 'Personal 1-on-1 (Fri 9:30 PM)', 'personal', 'Friday', '21:30:00', '22:00:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার সকাল ১০:০০)', 'Personal 1-on-1 (Sat 10:00 AM)', 'personal', 'Saturday', '10:00:00', '10:30:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার সকাল ১০:৩৫)', 'Personal 1-on-1 (Sat 10:35 AM)', 'personal', 'Saturday', '10:35:00', '11:05:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার সকাল ১১:১০)', 'Personal 1-on-1 (Sat 11:10 AM)', 'personal', 'Saturday', '11:10:00', '11:40:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার সকাল ১১:৪০)', 'Personal 1-on-1 (Sat 11:40 AM)', 'personal', 'Saturday', '11:40:00', '12:10:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার রাত ৮:০০)', 'Personal 1-on-1 (Sat 8:00 PM)', 'personal', 'Saturday', '20:00:00', '20:30:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (শনিবার রাত ৮:৩৫)', 'Personal 1-on-1 (Sat 8:35 PM)', 'personal', 'Saturday', '20:35:00', '21:05:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (রবিবার সকাল ১০:৩০)', 'Personal 1-on-1 (Sun 10:30 AM)', 'personal', 'Sunday', '10:30:00', '11:00:00', 1
  UNION ALL SELECT 'personal-mentorship', 'পার্সোনাল ১-অন-১ (রবিবার সকাল ১১:০৫)', 'Personal 1-on-1 (Sun 11:05 AM)', 'personal', 'Sunday', '11:05:00', '11:35:00', 1
) v
INNER JOIN `courses` c ON c.slug = v.slug
WHERE NOT EXISTS (SELECT 1 FROM `batches` b WHERE b.name_en = v.name_en);

-- 4. Open Public Slots (Synced with Official Weekly Timetable)
INSERT INTO `class_slots` (`batch_id`, `course_id`, `day_of_week`, `start_time`, `end_time`, `slot_type`, `total_seats`, `booked_seats`)
SELECT b.id, b.course_id, b.day_of_week, b.start_time, b.end_time, b.batch_type, b.max_students, 0
FROM `batches` b
WHERE b.name_en IN (
  'Ahladi Batch 1 (Monday)',
  'Ahladi Batch 2 (Thursday)',
  'Kisholoy + Sobujer Obhijaan Batch 1 (Tuesday)',
  'Kisholoy + Sobujer Obhijaan Batch 2 (Saturday)',
  'Sesh Saptak Batch (Tuesday)',
  'Personal 1-on-1 (Mon 9:05 PM)',
  'Personal 1-on-1 (Tue 7:30 PM)',
  'Personal 1-on-1 (Wed 8:00 PM)',
  'Personal 1-on-1 (Fri 8:00 PM)',
  'Personal 1-on-1 (Sat 10:00 AM)',
  'Personal 1-on-1 (Sun 10:30 AM)'
)
AND NOT EXISTS (SELECT 1 FROM `class_slots` cs WHERE cs.batch_id = b.id);

-- 5. Official 10 Academy Vacations
INSERT INTO `vacations` (`title_bn`, `title_en`, `start_date`, `end_date`, `description_bn`, `description_en`)
SELECT v.title_bn, v.title_en, v.start_date, v.end_date, v.description_bn, v.description_en
FROM (
  SELECT 'সরস্বতী পূজা' AS title_bn, 'Saraswati Puja' AS title_en, '2026-01-23' AS start_date, '2026-01-23' AS end_date, 'সরস্বতী পূজা উপলক্ষে একাডেমির ছুটি।' AS description_bn, 'Academy holiday on account of Saraswati Puja.' AS description_en
  UNION ALL SELECT 'হোলি / দোলযাত্রা', 'Holi / Dol Yatra', '2026-03-04', '2026-03-04', 'দোলযাত্রা ও হোলি উপলক্ষে ছুটি।', 'Holiday for Holi / Dol Yatra.'
  UNION ALL SELECT '৭ই এপ্রিল বিশেষ ছুটি', '7th April Holiday', '2026-04-07', '2026-04-07', '৭ই এপ্রিল বার্ষিক ছুটি।', 'Scheduled holiday on 7th April.'
  UNION ALL SELECT '১লা বৈশাখ (পহেলা বৈশাখ)', 'Pohela Boishakh (1st Boishakh)', '2026-04-15', '2026-04-15', 'বাংলা নববর্ষ উপলক্ষে ছুটি।', 'Holiday for Bengali New Year (Pohela Boishakh).'
  UNION ALL SELECT 'ঈদ', 'Eid', '2026-03-21', '2026-03-21', 'ঈদ উপলক্ষে একাডেমির ছুটি।', 'Academy holiday on account of Eid.'
  UNION ALL SELECT 'মহরম', 'Muharram', '2026-06-26', '2026-06-26', 'মহরম উপলক্ষে একাডেমির ছুটি।', 'Academy holiday for Muharram.'
  UNION ALL SELECT 'দুর্গাপূজা (পঞ্চমী থেকে লক্ষ্মীপূজা)', 'Durga Puja (Panchami to Lakshmi Puja)', '2026-10-16', '2026-10-25', 'মহাপঞ্চমী থেকে কোজাগরী লক্ষ্মীপূজা পর্যন্ত সকল ক্লাস বন্ধ থাকবে।', 'All classes remain closed from Maha Panchami through Lakshmi Puja.'
  UNION ALL SELECT '২৮শে অক্টোবর বিশেষ ছুটি', '28th October Holiday', '2026-10-28', '2026-10-28', '২৮শে অক্টোবর নির্ধারিত ছুটি।', 'Scheduled holiday on 28th October.'
  UNION ALL SELECT 'কালীপূজা / দিওয়ালি', 'Kali Puja / Diwali', '2026-11-08', '2026-11-08', 'কালীপূজা ও দীপাবলি উপলক্ষে ছুটি।', 'Holiday for Kali Puja / Diwali.'
  UNION ALL SELECT 'বড়দিন ও ইংরেজি নববর্ষ', 'Christmas & New Year', '2026-12-25', '2027-01-02', '২৫শে ডিসেম্বর থেকে ২রা জানুয়ারি পর্যন্ত শীতকালীন ছুটি।', 'Winter vacation from 25th December to 2nd January.'
) v
WHERE NOT EXISTS (SELECT 1 FROM `vacations` vac WHERE vac.title_en = v.title_en);

-- 6. Official 19 Tongue Twisters (15 Bangla + 4 English)
INSERT INTO `tongue_twisters` (`batch_id`, `language`, `title_bn`, `title_en`, `text_bn`, `text_en`, `is_published`)
SELECT NULL, v.language, v.title_bn, v.title_en, v.text_bn, v.text_en, 1
FROM (
  SELECT 'bn' AS language, 'টাং টুইস্টার ১: পাকা পেঁপে' AS title_bn, 'Bangla Tongue Twister 1' AS title_en, 'পাখী পাকা পেঁপে খায়' AS text_bn, NULL AS text_en
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ২: কাঁচা গাব', 'Bangla Tongue Twister 2', 'কাঁচা গাব পাকা গাব', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৩: লাল রিল নীল রিল', 'Bangla Tongue Twister 3', 'লাল রিল নীল রিল', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৪: হরলালের রেলগাড়ি', 'Bangla Tongue Twister 4', 'হরলালের রেলগাড়ি', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৫: টাকে কাক', 'Bangla Tongue Twister 5', 'টাকে কাক তাকে কাপ', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৬: তেলে চুল তাজা', 'Bangla Tongue Twister 6', 'তেলে চুল তাজা জলে চুন তাজা', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৭: লাল রিলে নীল রিল', 'Bangla Tongue Twister 7', 'লাল রিলে নীল রিল / নীল রিলে লাল রিল', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৮: মিতা আটা হাতে', 'Bangla Tongue Twister 8', 'মিতা আটা হাতে আদা কাটে', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ৯: হাই রোলার লো রোলার', 'Bangla Tongue Twister 9', 'হাই রোলার লো রোলার লোয়ার রোলার', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১০: করলার কলে', 'Bangla Tongue Twister 10', 'করলার কলে বাড়ে কলেরার কলরব', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১১: লাল ল্যানোলিন', 'Bangla Tongue Twister 11', 'লাল ল্যানোলিন নীল ল্যানোলিন', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১২: লালারি লোলারি', 'Bangla Tongue Twister 12', 'লালারি লোলারি লিলারি লালারি লু', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১৩: দুর্যোধন জর্দা', 'Bangla Tongue Twister 13', 'দুর্যোধন জর্দা খেয়ে দরজা দিয়ে পালিয়ে যায়।', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১৪: চিনি ছাড়া চা', 'Bangla Tongue Twister 14', 'চিনি ছাড়া চায়ের চেয়ে চিনি দেওয়া চা চমৎকার ।', NULL
  UNION ALL SELECT 'bn', 'টাং টুইস্টার ১৫: রুলারে লড়াই', 'Bangla Tongue Twister 15', 'রুলারে লড়াই', NULL
  UNION ALL SELECT 'en', 'English Twister 1: Ship Sails', 'The ship sails on the sea shore', NULL, 'The ship sails on the sea shore'
  UNION ALL SELECT 'en', 'English Twister 2: King Kelly', 'King Kelly keeps kicking kites', NULL, 'King Kelly keeps kicking kites.'
  UNION ALL SELECT 'en', 'English Twister 3: Sandy Shells', 'Sandy sells shiny shells', NULL, 'Sandy sells shiny shells.'
  UNION ALL SELECT 'en', 'English Twister 4: Harry Hunts', 'Harry hunts hairy hares', NULL, 'Harry hunts hairy hares.'
) v
WHERE NOT EXISTS (SELECT 1 FROM `tongue_twisters` tt WHERE tt.title_bn = v.title_bn);

-- 7. Official Paid Merchandise Products (Upsert by slug)
INSERT INTO `merchandise_products` (`slug`, `name_bn`, `name_en`, `description_bn`, `description_en`, `category`, `price`, `delivery_charge`, `image_url`, `sizes_json`, `is_active`, `sort_order`) VALUES
('tshirt-junior-teen', 'কাব্যাঙ্কুর টি-শার্ট (আহ্লাদী / কিশলয় / সবুজের অভিযান)', 'Kabyankur T-Shirt (Ahladi / Kisholoy / Sobujer Obhijaan)', 'একাডেমির অফিসিয়াল কটন টি-শার্ট — বিভাগ আহ্লাদী, কিশলয় ও সবুজের অভিযানের শিক্ষার্থীদের জন্য।', 'Official Kabyankur cotton T-Shirt for Ahladi, Kisholoy & Sobujer Obhijaan students.', 'tshirt', 380.00, 0.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80', '["XS","S","M","L","XL"]', 1, 1),
('tshirt-sesh-saptak', 'কাব্যাঙ্কুর টি-শার্ট (বিভাগ শেষ সপ্তক)', 'Kabyankur T-Shirt (Sesh Saptak)', '১৮+ বিভাগ শেষ সপ্তকের শিক্ষার্থীদের জন্য প্রিমিয়াম অফিসিয়াল টি-শার্ট।', 'Premium official Kabyankur T-Shirt for Division Sesh Saptak (18+).', 'tshirt', 400.00, 0.00, 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&w=600&q=80', '["S","M","L","XL","XXL"]', 1, 2),
('uttoriyo-official', 'কাব্যাঙ্কুর অফিসিয়াল উত্তরীয়', 'Kabyankur Official Uttoriyo', 'বার্ষিক অনুষ্ঠান ও বিশেষ আবৃত্তি পরিবেশনার জন্য কাব্যাঙ্কুর উত্তরীয়।', 'Official Kabyankur ceremonial Uttoriyo for recitals and stage performances.', 'uttoriyo', 90.00, 0.00, 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=600&q=80', '["Standard"]', 1, 3)
ON DUPLICATE KEY UPDATE
  `name_bn` = VALUES(`name_bn`),
  `name_en` = VALUES(`name_en`),
  `price` = VALUES(`price`),
  `delivery_charge` = VALUES(`delivery_charge`);

-- 8. Sample CMS Content (Upsert)
INSERT INTO `cms_pages` (`page_key`, `section_key`, `content_bn`, `content_en`) VALUES
('home', 'hero_title', 'শব্দের বুননে কাব্য, <br>কণ্ঠের সাধে ফুটুক <span>কাব্যাঙ্কুর</span>', 'Master the Art of Voice, <br>Let Every Verse Resonate at <span>Kabyankur</span>'),
('home', 'hero_subtitle', 'ঘরে বসেই বিশ্বের যেকোনো প্রান্ত থেকে শিখুন শুদ্ধ বাংলা উচ্চারণ, স্বরক্ষেপণ এবং মঞ্চ আবৃত্তি।', 'Authentic Bengali elocution, vocal modulation, and poetic storytelling from anywhere in the world.'),
('about', 'tutor_name', 'সুস্মিতা রায়চৌধুরী', 'Susmita Raychaudhuri'),
('about', 'tutor_bio', 'দেড় দশকেরও বেশি সময় ধরে বেতার, দূরদর্শন ও মঞ্চে বাচনিক শিল্পচর্চার পর কাব্যাঙ্কুর প্রতিষ্ঠিত হয়েছে।', 'Founded after over 15 years in radio, stage dramatics, and vocal pedagogy.')
ON DUPLICATE KEY UPDATE `page_key` = `page_key`;

-- 9. Default Settings (Upsert)
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('whatsapp_number', '+91 98765 43210'),
('contact_email', 'info@kabyankur.com'),
('fee_gate_day', '15'),
('personal_slot_duration_minutes', '30'),
('registration_fee', '500'),
('tutor_google_connected', '0')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;
