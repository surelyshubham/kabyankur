<?php
declare(strict_types=1);

/**
 * Kabyankur Recitation Academy - Front Controller
 */
session_start();

require_once __DIR__ . '/config/constants.php';
$config = require CONFIG_PATH . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Kolkata');

require_once CONFIG_PATH . '/database.php';
require_once APP_PATH . '/Core/Language.php';
require_once APP_PATH . '/Core/Auth.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/View.php';
require_once APP_PATH . '/Helpers/functions.php';
require_once APP_PATH . '/Helpers/bengali_numbers.php';

Language::init();

$router = new Router();

// Health Check Endpoint
$router->get('/api/health', function () {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'ok',
        'app' => 'Kabyankur Recitation Academy',
        'php_version' => PHP_VERSION,
        'lang' => Language::current(),
        'timestamp' => date('c'),
    ]);
});

// Authentication & Language Routes
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/verify-pending', ['AuthController', 'verifyPending']);
$router->get('/verify-email/{token}', ['AuthController', 'verifyEmail']);
$router->post('/verify-resend', ['AuthController', 'resendVerification']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/lang/{code}', ['AuthController', 'switchLang']);

// Public Website Routes (CMS-Managed)
$router->get('/', ['HomeController', 'index']);
$router->get('/about', ['HomeController', 'about']);
$router->get('/courses', ['HomeController', 'courses']);
$router->get('/slots', ['HomeController', 'slots']);
$router->get('/contact', ['HomeController', 'contact']);
$router->post('/contact', ['HomeController', 'submitInquiry']);
$router->get('/privacy-policy', ['HomeController', 'privacyPolicy']);
$router->get('/terms-and-conditions', ['HomeController', 'terms']);
$router->get('/refund-policy', ['HomeController', 'refundPolicy']);
$router->get('/shipping-policy', ['HomeController', 'shippingPolicy']);

// Google Calendar OAuth & .ics Feed
$router->get('/admin/google/connect', ['GoogleCalendarController', 'connectTutor']);
$router->get('/student/google/connect', ['GoogleCalendarController', 'connectStudent']);
$router->get('/google/callback', ['GoogleCalendarController', 'callback']);
$router->get('/calendar/feed/{token}.ics', ['GoogleCalendarController', 'icsFeed']);

// Student Portal Core (Phase 2)
$router->get('/student/dashboard', ['StudentController', 'dashboard']);
$router->get('/student/announcements', ['StudentController', 'announcements']);
$router->get('/student/profile', ['StudentController', 'profile']);
$router->post('/student/profile', ['StudentController', 'updateProfile']);
$router->get('/student/reschedule', ['ClassScheduleController', 'studentRequestForm']);
$router->post('/student/reschedule', ['ClassScheduleController', 'studentSubmitRequest']);

// Admin Batch & Schedule Management (Phase 2)
$router->get('/admin/batches', ['BatchController', 'index']);
$router->get('/admin/batches/create', ['BatchController', 'createForm']);
$router->post('/admin/batches/create', ['BatchController', 'store']);
$router->post('/admin/batches/assign', ['BatchController', 'assignStudent']);
$router->get('/admin/schedule', ['ClassScheduleController', 'adminIndex']);
$router->post('/admin/schedule/create', ['ClassScheduleController', 'adminCreateSession']);
$router->post('/admin/schedule/cancel', ['ClassScheduleController', 'adminCancelSession']);
$router->post('/admin/schedule/reschedule', ['ClassScheduleController', 'adminRescheduleSession']);
$router->post('/admin/schedule/decide', ['ClassScheduleController', 'adminDecideRequest']);

// Phase 3: Digital Library, Vacations, Fees & Bangla PDFs, Exams & Certificates
$router->get('/student/library', ['LibraryController', 'studentIndex']);
$router->get('/admin/library', ['LibraryController', 'adminIndex']);
$router->post('/admin/library/create', ['LibraryController', 'adminStore']);
$router->get('/admin/library/toggle/{id}', ['LibraryController', 'adminToggle']);

$router->get('/student/vacations', ['VacationController', 'studentIndex']);
$router->get('/admin/vacations', ['VacationController', 'adminIndex']);
$router->post('/admin/vacations/create', ['VacationController', 'adminStore']);
$router->get('/admin/vacations/delete/{id}', ['VacationController', 'adminDelete']);

$router->get('/student/fees', ['FeeController', 'studentIndex']);
$router->post('/student/fees/pay', ['FeeController', 'studentPay']);
$router->get('/student/fees/return', ['FeeController', 'cashfreeReturn']);
$router->post('/api/cashfree/fee-webhook', ['FeeController', 'cashfreeWebhook']);
$router->get('/fees/invoice/{id}', ['FeeController', 'downloadInvoice']);
$router->get('/admin/fees', ['FeeController', 'adminIndex']);
$router->post('/admin/fees/manual-pay', ['FeeController', 'adminManualPay']);
$router->post('/admin/fees/grace', ['FeeController', 'adminGraceOverride']);

$router->get('/student/exams', ['ExamController', 'studentExams']);
$router->post('/student/exams/register', ['ExamController', 'studentRegisterExam']);
$router->get('/student/results', ['ExamController', 'studentResults']);
$router->get('/admin/exams', ['ExamController', 'adminIndex']);
$router->post('/admin/exams/create', ['ExamController', 'adminCreateExam']);
$router->post('/admin/exams/result', ['ExamController', 'adminSaveResult']);

$router->get('/student/certificates', ['CertificateController', 'studentVault']);
$router->get('/certificates/download/{certNo}', ['CertificateController', 'download']);
$router->get('/verify-certificate/{certNo}', ['CertificateController', 'verifyPublic']);
$router->get('/admin/certificates', ['CertificateController', 'adminIndex']);
$router->post('/admin/certificates/auto', ['CertificateController', 'adminIssueAuto']);
$router->post('/admin/certificates/upload', ['CertificateController', 'adminUploadManual']);

// Phase 4: Welcome Kits, Support Desk, Admin Dashboard, Student Directory & CMS
$router->get('/student/welcome-kit', ['WelcomeKitController', 'studentIndex']);
$router->post('/student/welcome-kit', ['WelcomeKitController', 'studentUpdateSizes']);
$router->post('/student/support', ['SupportController', 'studentSubmit']);

$router->get('/admin/dashboard', ['AdminController', 'dashboard']);
$router->get('/admin/students', ['AdminController', 'students']);
$router->get('/admin/students/toggle/{id}', ['AdminController', 'toggleStudentStatus']);
$router->get('/admin/students/approve/{id}', ['AdminController', 'approveProfileEdit']);
$router->get('/admin/announcements', ['AdminController', 'announcements']);
$router->post('/admin/announcements', ['AdminController', 'storeAnnouncement']);
$router->get('/admin/announcements/delete/{id}', ['AdminController', 'deleteAnnouncement']);
$router->get('/admin/cms', ['AdminController', 'cms']);
$router->post('/admin/cms/save', ['AdminController', 'saveCms']);
$router->get('/admin/welcome-kits', ['WelcomeKitController', 'adminIndex']);
$router->post('/admin/welcome-kits/update', ['WelcomeKitController', 'adminUpdate']);
$router->get('/admin/support', ['SupportController', 'adminIndex']);
$router->post('/admin/support/reply', ['SupportController', 'adminReply']);

// Phase 5: Tongue Twisters Practice, Recording & Scoring
$router->get('/student/tongue-twisters', ['TongueTwisterController', 'studentIndex']);
$router->post('/student/tongue-twisters/submit', ['TongueTwisterController', 'studentSubmit']);
$router->get('/admin/tongue-twisters', ['TongueTwisterController', 'adminIndex']);
$router->post('/admin/tongue-twisters/create', ['TongueTwisterController', 'adminStore']);
$router->post('/admin/tongue-twisters/score', ['TongueTwisterController', 'adminScore']);

// Phase 6: Events, Multiple Partners & Cashfree Auto-Payments
$router->get('/events', ['EventController', 'index']);
$router->get('/events/payment/return', ['EventController', 'cashfreeReturn']);
$router->get('/events/{slug}', ['EventController', 'show']);
$router->post('/events/{slug}/register', ['EventController', 'register']);
$router->post('/api/cashfree/webhook', ['EventController', 'cashfreeWebhook']);
$router->get('/admin/events', ['EventController', 'adminIndex']);
$router->post('/admin/events/create', ['EventController', 'adminStore']);
$router->post('/admin/events/mark-paid', ['EventController', 'adminMarkPaid']);

// Phase 7: Paid Merchandise Store, Configurable 30-Min Slots, Break Policy & Tongue Twister Points
$router->get('/student/merchandise', ['MerchandiseController', 'studentIndex']);
$router->post('/student/merchandise/order', ['MerchandiseController', 'studentOrder']);
$router->get('/student/merchandise/return', ['MerchandiseController', 'cashfreeReturn']);
$router->post('/api/cashfree/merchandise-webhook', ['MerchandiseController', 'cashfreeWebhook']);
$router->get('/admin/merchandise', ['MerchandiseController', 'adminIndex']);
$router->post('/admin/merchandise/product/save', ['MerchandiseController', 'adminSaveProduct']);
$router->get('/admin/merchandise/product/toggle/{id}', ['MerchandiseController', 'adminToggleProduct']);
$router->post('/admin/merchandise/order/update', ['MerchandiseController', 'adminUpdateOrder']);
$router->post('/admin/batches/settings', ['BatchController', 'saveSettings']);
$router->post('/admin/students/reregister', ['AdminController', 'reRegisterStudent']);
$router->get('/admin/students/approve-account/{id}', ['AdminController', 'approveAccount']);
$router->get('/admin/students/csv-template', ['AdminController', 'downloadCsvTemplate']);
$router->post('/admin/students/import-csv', ['AdminController', 'importStudentsCsv']);
$router->get('/admin/settings', ['AdminController', 'settings']);
$router->post('/admin/settings', ['AdminController', 'saveSettings']);

// Phase 8: Batch Roster & Live Attendance, Student Profile & Board Cert Upload, Event-Wise Gallery
$router->get('/gallery', ['GalleryController', 'publicIndex']);
$router->get('/admin/gallery', ['GalleryController', 'adminIndex']);
$router->post('/admin/gallery/create', ['GalleryController', 'adminStore']);
$router->get('/admin/gallery/delete/{id}', ['GalleryController', 'adminDelete']);
$router->get('/admin/batches/{id}', ['BatchController', 'show']);
$router->post('/admin/batches/{id}/attendance', ['BatchController', 'saveAttendance']);
$router->get('/admin/students/{id}', ['AdminController', 'studentProfile']);
$router->post('/admin/students/{id}/certificate', ['AdminController', 'uploadStudentCertificate']);
$router->post('/admin/students/{id}/attendance', ['AdminController', 'markStudentAttendance']);
$router->post('/admin/batches/course-media', ['BatchController', 'updateCourseMedia']);
$router->get('/admin/batches/slot-toggle/{id}', ['BatchController', 'toggleSlotHome']);
$router->post('/admin/cms/reviews/add', ['AdminController', 'addReview']);
$router->get('/admin/cms/reviews/delete/{id}', ['AdminController', 'deleteReview']);
$router->post('/admin/cms/samples/add', ['AdminController', 'addVoiceSample']);
$router->get('/admin/cms/samples/delete/{id}', ['AdminController', 'deleteVoiceSample']);

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
