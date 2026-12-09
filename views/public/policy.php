<?php $lang = Language::current(); ?>
<section class="section" style="padding: 48px 0 72px;">
  <div class="container" style="max-width: 880px;">
    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 20px; padding: 36px 32px; box-shadow: 0 12px 32px rgba(20,21,23,0.05);">
      <span class="badge" style="background: var(--gold-soft); color: var(--gold-deep); padding: 4px 12px; border-radius: 20px; font-size: 12.5px; font-weight: 700;">
        <?= $lang === 'en' ? 'Legal & Payment Compliance' : 'আইনি ও পেমেন্ট নীতিমালা' ?>
      </span>
      <h1 style="margin: 12px 0 8px; font-size: 32px;"><?= e($heading) ?></h1>
      <p style="color: var(--ink-muted); font-size: 13.5px; margin-bottom: 24px;" class="font-en">
        Last Updated: <?= date('F Y') ?> | Kabyankur Recitation Academy (https://kabyankur.in)
      </p>

      <div style="line-height: 1.85; font-size: 15.5px; color: var(--ink-secondary);">
        <?php if ($policyType === 'privacy'): ?>
          <?php if ($lang === 'en'): ?>
            <p>Kabyankur Recitation Academy ("we", "our", "us") respects your privacy and is committed to protecting the personal data of our students, parents/guardians, event attendees, and website visitors.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">1. Information We Collect</h3>
            <p>We collect student and guardian names, date of birth, email address, WhatsApp/phone number, residential/shipping address, profile photographs, voice recordings submitted for tongue-twister/recitation practice, and payment transaction references.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">2. How We Use Information</h3>
            <p>Your information is used strictly for class scheduling, Google Calendar sync, issuing monthly fee invoices and verified certificates, shipping official academy merchandise, event registrations, and sending class/birthday/payment notifications.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">3. Payment Security (Cashfree)</h3>
            <p>Online payments are processed securely through <strong>Cashfree Payments</strong>. We do not store your credit/debit card numbers, CVV, UPI PINs, or net-banking credentials on our servers.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">4. Data Sharing & Contact</h3>
            <p>We never sell or rent personal data to third parties. For privacy requests or data deletion, contact us at <strong><?= e($contactEmail) ?></strong> or WhatsApp <strong><?= e($whatsapp) ?></strong>.</p>
          <?php else: ?>
            <p>কাব্যাঙ্কুর আবৃত্তি একাডেমি আমাদের শিক্ষার্থী, অভিভাবক এবং ওয়েবসাইট ভিজিটরদের ব্যক্তিগত তথ্যের গোপনীয়তা রক্ষায় প্রতিশ্রুতিবদ্ধ।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">১. সংগৃহীত তথ্য</h3>
            <p>ভর্তি, ইভেন্ট রেজিস্ট্রেশন ও পোর্টাল ব্যবহারের জন্য আমরা শিক্ষার্থী ও অভিভাবকের নাম, জন্মতারিখ, ইমেইল, হোয়াটসঅ্যাপ নম্বর, ঠিকানা, ছবি এবং অনুশীলনের ভয়েস রেকর্ডিং সংগ্রহ করি।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">২. তথ্যের ব্যবহার</h3>
            <p>সংগৃহীত তথ্য শুধুমাত্র ক্লাস পরিচালনা, গুগল ক্যালেন্ডার সিঙ্ক, মাসিক ফি রসিদ ও সার্টিফিকেট প্রদান, মার্চেন্ডাইজ ডেলিভারি এবং একাডেমিক নোটিশ পাঠানোর কাজে ব্যবহৃত হয়।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">৩. পেমেন্ট নিরাপত্তা (Cashfree)</h3>
            <p>অনলাইন পেমেন্টসমূহ <strong>Cashfree Payments</strong>-এর নিরাপদ গেটওয়ের মাধ্যমে সম্পন্ন হয়। আমরা কোনো কার্ড নম্বর, সিভিভি বা ইউপিআই পিন সংরক্ষণ করি না।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">৪. যোগাযোগ</h3>
            <p>গোপনীয়তা সংক্রান্ত যেকোনো প্রশ্নে যোগাযোগ করুন: <strong><?= e($contactEmail) ?></strong> | WhatsApp: <strong><?= e($whatsapp) ?></strong>।</p>
          <?php endif; ?>

        <?php elseif ($policyType === 'terms'): ?>
          <?php if ($lang === 'en'): ?>
            <p>By enrolling at Kabyankur Recitation Academy, purchasing merchandise, or registering for events via <strong>kabyankur.in</strong>, you agree to the following terms and payment conditions:</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">1. Monthly Tuition & Fee Gate</h3>
            <p>Monthly tuition fees must be paid by the <strong>15th of each month</strong>. Unpaid accounts after the 15th may have their live Google Meet class link temporarily restricted until dues are cleared.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">2. Break, Absence & Re-Registration</h3>
            <p>If a student takes a 1-month break, both the previous missed month and next month's fee must be paid to resume. Continuous absence/non-payment exceeding <strong>2 months</strong> results in registration cancellation; re-joining requires 50% of the registration fee plus the current month's fee.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">3. Classroom Conduct</h3>
            <p>Students must join within 10 minutes of class start time, keep their camera ON during recitation, and maintain an indexed poetry notebook.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">4. Online Payments</h3>
            <p>All payments are denominated in Indian Rupees (INR) and processed via Cashfree Payments or authorized academy channels.</p>
          <?php else: ?>
            <p>কাব্যাঙ্কুর আবৃত্তি একাডেমিতে ভর্তি, মার্চেন্ডাইজ ক্রয় অথবা অনুষ্ঠানে নিবন্ধনের মাধ্যমে আপনি নিচের শর্তাবলীতে সম্মত হচ্ছেন:</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">১. মাসিক ফি ও পেমেন্ট</h3>
            <p>প্রতি মাসের <strong>১৫ তারিখের মধ্যে</strong> মাসিক ফি পরিশোধ করতে হবে। ১৫ তারিখের পরে ফি বকেয়া থাকলে গুগল মিট লিংক সাময়িকভাবে বন্ধ থাকতে পারে।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">২. বিরতি ও পুনঃনিবন্ধন নিয়ম</h3>
            <p>১ মাস ক্লাস বন্ধ থাকলে পুনরায় যুক্ত হতে আগের ও পরের মাসের ফি একসাথে দিতে হবে। টানা ২ মাসের বেশি অনুপস্থিত থাকলে রেজিস্ট্রেশন বাতিল হবে এবং পুনরায় ভর্তির জন্য অর্ধেক রেজিস্ট্রেশন ফি ও চলতি মাসের ফি প্রযোজ্য হবে।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">৩. ক্লাস শৃঙ্খলা</h3>
            <p>ক্লাস শুরু হওয়ার ১০ মিনিটের মধ্যে জয়েন করতে হবে, আবৃত্তির সময় ক্যামেরা অন রাখতে হবে এবং সূচিপত্র সহ কবিতার খাতা বজায় রাখতে হবে।</p>
          <?php endif; ?>

        <?php elseif ($policyType === 'refund'): ?>
          <?php if ($lang === 'en'): ?>
            <p>Please review our Refund & Cancellation Policy carefully before making any payment on <strong>kabyankur.in</strong>:</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">1. Tuition & Admission Fees</h3>
            <p>Monthly tuition fees, admission/re-registration fees, and exam fees are <strong>non-refundable</strong> once the billing cycle or exam registration has commenced.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">2. Event Tickets</h3>
            <p>Paid event registrations are non-refundable unless the academy cancels or reschedules the event, in which case a full refund will be initiated within <strong>5–7 business days</strong>.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">3. Duplicate / Failed Transactions</h3>
            <p>If your account was debited twice or for a failed transaction, please email <strong><?= e($contactEmail) ?></strong> with your Cashfree Order ID / transaction reference. Verified duplicate payments are refunded to the original payment method within <strong>5–7 business days</strong>.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">4. Merchandise</h3>
            <p>Merchandise (T-Shirts & Uttoriyo) may only be exchanged if delivered damaged or in the wrong size, reported within 48 hours of delivery.</p>
          <?php else: ?>
            <p>অনলাইন পেমেন্ট করার আগে অনুগ্রহ করে আমাদের রিফান্ড ও বাতিলকরণ নীতিমালা পড়ে নিন:</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">১. মাসিক ফি ও পরীক্ষা ফি</h3>
            <p>মাসিক বেতন, ভর্তি বা পুনঃনিবন্ধন ফি এবং পরীক্ষার ফি একবার পরিশোধ হয়ে গেলে ফেরতযোগ্য নয়।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">২. ইভেন্ট টিকিট</h3>
            <p>একাডেমি কোনো অনুষ্ঠান বাতিল না করলে ইভেন্ট রেজিস্ট্রেশন ফি ফেরতযোগ্য নয়। বাতিল হলে ৫–৭ কর্মদিবসের মধ্যে সম্পূর্ণ অর্থ ফেরত দেওয়া হবে।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">৩. ডুপ্লিকেট বা ব্যর্থ লেনদেন</h3>
            <p>একই পেমেন্ট দুবার কেটে গেলে বা ব্যর্থ হলে অর্ডার আইডি সহ <strong><?= e($contactEmail) ?></strong>-এ যোগাযোগ করুন; যাচাইয়ের পর ৫–৭ কর্মদিবসের মধ্যে মূল মাধ্যমে অর্থ ফেরত দেওয়া হবে।</p>
          <?php endif; ?>

        <?php elseif ($policyType === 'shipping'): ?>
          <?php if ($lang === 'en'): ?>
            <p>This policy applies to physical academy merchandise (Official Kabyankur T-Shirts and Ceremonial Uttoriyo) ordered during admission or via the Student Portal.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">1. Processing & Dispatch</h3>
            <p>Confirmed merchandise orders are processed and dispatched within <strong>3–5 business days</strong> via registered courier partners.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">2. Delivery Timeline & Charges</h3>
            <p>Standard delivery within India takes <strong>5–10 business days</strong> depending on pin code. Applicable delivery charges are displayed transparently at checkout before payment.</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">3. Order Tracking</h3>
            <p>Once dispatched, courier name and tracking numbers are updated directly in your Student Portal under <strong>Merchandise</strong>. For assistance, contact <strong><?= e($whatsapp) ?></strong>.</p>
          <?php else: ?>
            <p>ভর্তির সময় অথবা স্টুডেন্ট পোর্টাল থেকে অর্ডার করা অফিসিয়াল টি-শার্ট ও উত্তরীয় ডেলিভারির ক্ষেত্রে এই নীতিমালা প্রযোজ্য:</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">১. প্রসেসিং ও ডিসপ্যাচ</h3>
            <p>অর্ডার কনফার্ম হওয়ার ৩–৫ কর্মদিবসের মধ্যে কুরিয়ারের মাধ্যমে পণ্য পাঠানো হয়।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">২. ডেলিভারি সময় ও চার্জ</h3>
            <p>ভারতের মধ্যে সাধারণত ৫–১০ কর্মদিবসে ডেলিভারি সম্পন্ন হয়। নির্ধারিত ডেলিভারি চার্জ অর্ডার করার সময়ই স্পষ্টভাবে দেখানো হয়।</p>
            <h3 style="margin: 20px 0 8px; color: var(--ink);">৩. অর্ডার ট্র্যাকিং</h3>
            <p>পণ্য পাঠানো হলে স্টুডেন্ট পোর্টালের <strong>মার্চেন্ডাইজ</strong> বিভাগে কুরিয়ার ও ট্র্যাকিং নম্বর আপডেট করা হয়। সহায়তার জন্য: <strong><?= e($whatsapp) ?></strong>।</p>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
