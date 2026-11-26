-- Kabyankur Recitation Academy - Initial Seed Data
SET NAMES utf8mb4;

-- Default Tutor Admin Account (Password: Admin@1234 — change immediately after login!)
INSERT INTO `users` (`email`, `password_hash`, `role`, `status`) VALUES
('admin@kabyankur.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Initial Courses
INSERT INTO `courses` (`slug`, `level_code`, `title_bn`, `title_en`, `description_bn`, `description_en`, `syllabus_bn`, `syllabus_en`, `monthly_fee`, `exam_fee`, `thumbnail_url`) VALUES
('foundation-elocution', 'beginner', 'প্রারম্ভিক আবৃত্তি ও বর্ণোচ্চারণ', 'Foundation Elocution & Phonetics', 'ছোটদের জড়তা কাটানো, শ-ষ-স এবং র-ড়-ঢ় এর শুদ্ধ উচ্চারণ ও ছন্দময় কবিতা পাঠ।', 'Overcoming shyness, perfecting Bengali consonants & sibilants, and joyful rhythmic rhymes.', 'বর্ণোচ্চারণ, স্বরক্ষেপণ, ছড়ার ছন্দ, প্রাথমিক কবিতা', 'Phonetics, vocal warmups, rhyme meter, beginner poems', 800.00, 300.00, 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80'),
('personal-mentorship', 'personal', 'ব্যক্তিগত ১-অন-১ মেন্টরশিপ ও ভয়েস কোচিং', 'Personal 1-on-1 Mentorship & Coaching', 'পছন্দসই সময়সূচি, পোর্টাল থেকে রিশিডিউল সুবিধা ও সরাসরি একক কণ্ঠ-পরিমার্জন।', 'Flexible personal timing, instant reschedule requests via portal, and tailored poetic repertoire.', 'ব্যক্তিগত উচ্চারণ সংশোধন, কণ্ঠস্বর পরিমার্জন, মঞ্চ প্রস্তুতি', 'Individualized articulation, voice modulation, stage prep', 1500.00, 300.00, 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80'),
('advanced-stage-elocution', 'advanced', 'উচ্চাঙ্গ আবৃত্তি ও মঞ্চ উপস্থাপনা', 'Advanced Stage Performance & Dramatics', 'রবীন্দ্র-নজরুল ও আধুনিক নাট্যকবিতা, শ্রুতিনাটক এবং প্রফেশনাল মাইক্রোফোন টেকনিক।', 'Dramatic monologues, audio theatre, background score synchronization & stage confidence.', 'মাত্রাবৃত্ত ও অক্ষরবৃত্ত ছন্দ, শ্রুতিনাটক, মাইক্রোফোন টেকনিক', 'Classical meters, audio drama, microphone mastery', 1000.00, 400.00, 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80');

-- Initial Batches
INSERT INTO `batches` (`course_id`, `name_bn`, `name_en`, `batch_type`, `day_of_week`, `start_time`, `end_time`, `max_students`) VALUES
(1, 'প্রারম্ভিক আবৃত্তি (ব্যাচ A)', 'Foundation Batch A', 'group', 'Friday & Saturday', '18:00:00', '19:00:00', 8),
(2, 'পার্সোনাল ১-অন-১ স্লট', 'Personal 1-on-1 Slot', 'personal', 'Flexible', '19:00:00', '19:45:00', 1),
(3, 'উচ্চাঙ্গ ও মঞ্চ (ব্যাচ B)', 'Advanced Stage Batch B', 'group', 'Sunday & Wednesday', '19:30:00', '20:30:00', 6);

-- Open Public Slots
INSERT INTO `class_slots` (`batch_id`, `course_id`, `day_of_week`, `start_time`, `end_time`, `slot_type`, `total_seats`, `booked_seats`) VALUES
(1, 1, 'Friday & Saturday', '18:00:00', '19:00:00', 'group', 8, 5),
(2, 2, 'Flexible Weekly Slot', '19:00:00', '19:45:00', 'personal', 3, 2),
(3, 3, 'Sunday & Wednesday', '19:30:00', '20:30:00', 'group', 6, 2);

-- Sample Holidays
INSERT INTO `vacations` (`title_bn`, `title_en`, `start_date`, `end_date`, `description_bn`, `description_en`) VALUES
('শারদীয় দুর্গাপূজা অবকাশ', 'Durga Puja Vacation', '2026-10-18', '2026-10-25', 'মহাপঞ্চমী থেকে বিজয়া দশমী পর্যন্ত সকল গ্রুপ ও পার্সোনাল ক্লাস বন্ধ থাকবে।', 'All group and personal classes will remain closed for Durga Puja.'),
('শীতকালীন ছুটি', 'Winter Break', '2026-12-25', '2027-01-01', 'বড়দিন ও নববর্ষ উপলক্ষে একাডেমির বার্ষিক শীতকালীন অবকাশ।', 'Annual winter holiday for Christmas and New Year.');

-- Sample CMS Content
INSERT INTO `cms_pages` (`page_key`, `section_key`, `content_bn`, `content_en`) VALUES
('home', 'hero_title', 'শব্দের বুননে কাব্য, <br>কণ্ঠের সাধে ফুটুক <span>কাব্যাঙ্কুর</span>', 'Master the Art of Voice, <br>Let Every Verse Resonate at <span>Kabyankur</span>'),
('home', 'hero_subtitle', 'ঘরে বসেই বিশ্বের যেকোনো প্রান্ত থেকে শিখুন শুদ্ধ বাংলা উচ্চারণ, স্বরক্ষেপণ এবং মঞ্চ আবৃত্তি।', 'Authentic Bengali elocution, vocal modulation, and poetic storytelling from anywhere in the world.'),
('about', 'tutor_name', 'সুস্মিতা রায়চৌধুরী', 'Susmita Raychaudhuri'),
('about', 'tutor_bio', 'দেড় দশকেরও বেশি সময় ধরে বেতার, দূরদর্শন ও মঞ্চে বাচনিক শিল্পচর্চার পর কাব্যাঙ্কুর প্রতিষ্ঠিত হয়েছে।', 'Founded after over 15 years in radio, stage dramatics, and vocal pedagogy.');

-- Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('whatsapp_number', '+91 98765 43210'),
('contact_email', 'info@kabyankur.com'),
('fee_gate_day', '15'),
('tutor_google_connected', '0');
