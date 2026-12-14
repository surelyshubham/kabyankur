<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/CmsContent.php';
require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/SupportTicket.php';
require_once APP_PATH . '/Services/MailService.php';

/**
 * Public Website Controller (CMS-Managed)
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $pdo = Database::getInstance()->getConnection();
        $reviews = [];
        $voiceSamples = [];
        try {
            $reviews = $pdo->query('SELECT * FROM reviews WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT 12')->fetchAll();
            $voiceSamples = $pdo->query('SELECT * FROM voice_samples WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT 6')->fetchAll();
        } catch (Throwable $e) {
            $reviews = [];
            $voiceSamples = [];
        }

        $this->view('public/home', [
            'pageTitle' => __('app_name'),
            'cms' => CmsContent::getPage('home'),
            'aboutCms' => CmsContent::getPage('about'),
            'courses' => Batch::getHomeCourses(),
            'slots' => Batch::getHomeOpenSlots(),
            'reviews' => $reviews,
            'voiceSamples' => $voiceSamples,
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
        ], 'public');
    }

    public function about(): void
    {
        $this->view('public/about', [
            'pageTitle' => __('about'),
            'cms' => CmsContent::getPage('about'),
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
        ], 'public');
    }

    public function courses(): void
    {
        $this->view('public/courses', [
            'pageTitle' => __('courses'),
            'courses' => Batch::getActiveCourses(),
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
        ], 'public');
    }

    public function slots(): void
    {
        $this->view('public/slots', [
            'pageTitle' => __('open_slots'),
            'slots' => Batch::getOpenSlots(),
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
        ], 'public');
    }

    public function contact(): void
    {
        $this->view('public/contact', [
            'pageTitle' => __('contact'),
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
            'contactEmail' => CmsContent::getSetting('contact_email', 'info@kabyankur.com'),
        ], 'public');
    }

    public function submitInquiry(): void
    {
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('contact'));
        }

        SupportTicket::createInquiry([
            'visitor_name' => sanitize($_POST['name'] ?? ''),
            'visitor_email' => sanitize($_POST['email'] ?? ''),
            'visitor_phone' => sanitize($_POST['phone'] ?? ''),
            'category' => sanitize($_POST['category'] ?? 'inquiry'),
            'subject' => sanitize($_POST['subject'] ?? 'Pre-Enrollment Inquiry'),
            'message' => sanitize($_POST['message'] ?? ''),
        ]);

        $adminEmail = CmsContent::getSetting('contact_email', 'admin@kabyankur.com');
        MailService::send(
            $adminEmail,
            '[Kabyankur Inquiry] ' . sanitize($_POST['subject'] ?? 'Pre-Enrollment Inquiry'),
            '<h3>New Website Inquiry</h3>'
            . '<p><strong>Name:</strong> ' . e(sanitize($_POST['name'] ?? '')) . '</p>'
            . '<p><strong>Email:</strong> ' . e(sanitize($_POST['email'] ?? '')) . ' | <strong>Phone:</strong> ' . e(sanitize($_POST['phone'] ?? '')) . '</p>'
            . '<p><strong>Message:</strong><br>' . nl2br(e(sanitize($_POST['message'] ?? ''))) . '</p>'
        );

        flash('success', Language::current() === 'en'
            ? 'Thank you! Your inquiry has been received. Our tutor will reply shortly.'
            : 'ধন্যবাদ! আপনার বার্তাটি গৃহীত হয়েছে। আমাদের শিক্ষিকা শীঘ্রই যোগাযোগ করবেন।');
        $this->redirect(base_url('contact'));
    }

    public function privacyPolicy(): void { $this->renderPolicy('privacy', Language::current() === 'en' ? 'Privacy Policy' : 'গোপনীয়তা নীতি (Privacy Policy)'); }
    public function terms(): void { $this->renderPolicy('terms', Language::current() === 'en' ? 'Terms & Conditions' : 'শর্তাবলী (Terms & Conditions)'); }
    public function refundPolicy(): void { $this->renderPolicy('refund', Language::current() === 'en' ? 'Refund & Cancellation Policy' : 'রিফান্ড ও বাতিলকরণ নীতিমালা'); }
    public function shippingPolicy(): void { $this->renderPolicy('shipping', Language::current() === 'en' ? 'Shipping & Delivery Policy' : 'শিপিং ও ডেলিভারি নীতিমালা'); }

    private function renderPolicy(string $type, string $heading): void
    {
        $this->view('public/policy', [
            'pageTitle' => $heading,
            'policyType' => $type,
            'heading' => $heading,
            'whatsapp' => CmsContent::getSetting('whatsapp_number', '+91 90075 89366'),
            'contactEmail' => CmsContent::getSetting('contact_email', 'info@kabyankur.com'),
        ], 'public');
    }
}
