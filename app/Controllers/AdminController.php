<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Announcement.php';
require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/CmsContent.php';

/**
 * Admin Control Panel Controller
 */
class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $m = (int)date('n');
        $y = (int)date('Y');

        $totalStudents = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
        $paidThisMonth = (int)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM fee_invoices WHERE billing_month={$m} AND billing_year={$y} AND status='paid'")->fetchColumn();
        $pendingReqs = (int)$pdo->query("SELECT COUNT(*) FROM session_requests WHERE status='pending'")->fetchColumn();
        $openTickets = (int)$pdo->query("SELECT COUNT(*) FROM support_tickets WHERE status='open'")->fetchColumn();
        $todayClasses = $pdo->query("SELECT cs.*, b.name_bn FROM class_sessions cs LEFT JOIN batches b ON cs.batch_id=b.id WHERE cs.session_date = CURDATE() ORDER BY cs.start_time ASC")->fetchAll();

        $this->view('admin/dashboard', [
            'pageTitle' => Language::current() === 'en' ? 'Tutor Admin Dashboard' : 'টিউটর অ্যাডমিন ড্যাশবোর্ড',
            'totalStudents' => $totalStudents,
            'paidThisMonth' => $paidThisMonth,
            'pendingReqs' => $pendingReqs,
            'openTickets' => $openTickets,
            'todayClasses' => $todayClasses,
        ], 'admin');
    }

    public function students(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $q = sanitize($_GET['q'] ?? '');
        $sql = 'SELECT s.*, b.name_bn AS batch_name_bn, c.title_bn AS course_title_bn
                FROM students s
                LEFT JOIN batches b ON s.batch_id = b.id
                LEFT JOIN courses c ON s.course_id = c.id';
        if ($q !== '') {
            $sql .= ' WHERE s.student_id LIKE :q OR s.name_bn LIKE :q2 OR s.name_en LIKE :q3 OR s.hometown_city LIKE :q4';
        }
        $sql .= ' ORDER BY s.id DESC';
        $stmt = $pdo->prepare($sql);
        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt->execute(['q' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like]);
        } else {
            $stmt->execute();
        }

        $this->view('admin/students/index', [
            'pageTitle' => Language::current() === 'en' ? 'Student Directory' : 'শিক্ষার্থী ডিরেক্টরি',
            'students' => $stmt->fetchAll(),
            'q' => $q,
        ], 'admin');
    }

    public function approveProfileEdit(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT pending_profile_json FROM students WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $json = $stmt->fetchColumn();
        if ($json) {
            $data = json_decode((string)$json, true);
            if ($data) {
                $upd = $pdo->prepare('UPDATE students SET name_bn = :nbn, name_en = :nen, guardian_name_bn = :g, guardian_name_en = :g2, pending_profile_json = NULL WHERE id = :id');
                $upd->execute([
                    'nbn' => $data['name_bn'], 'nen' => $data['name_en'],
                    'g' => $data['guardian_name'], 'g2' => $data['guardian_name'],
                    'id' => (int)$id,
                ]);
            }
        }
        flash('success', 'Student legal/certificate profile update approved.');
        $this->redirect(base_url('admin/students'));
    }

    public function announcements(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $list = $pdo->query('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 30')->fetchAll();

        $this->view('admin/announcements', [
            'pageTitle' => Language::current() === 'en' ? 'Targeted Announcements & Meet Publisher' : 'নোটিশ ও গুগল মিট পাবলিশার',
            'announcements' => $list,
            'batches' => Batch::getAllBatches(),
            'courses' => Batch::getActiveCourses(),
        ], 'admin');
    }

    public function storeAnnouncement(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/announcements'));
        }

        Announcement::create([
            'target_type' => sanitize($_POST['target_type'] ?? 'all'),
            'target_id' => $_POST['target_id'] ?: null,
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'content_bn' => sanitize($_POST['content_bn'] ?? ''),
            'content_en' => sanitize($_POST['content_en'] ?? ''),
            'meet_link' => sanitize($_POST['meet_link'] ?? ''),
            'is_highlighted' => isset($_POST['is_highlighted']),
        ]);

        flash('success', 'Announcement published (15th-of-month fee gate enforced automatically).');
        $this->redirect(base_url('admin/announcements'));
    }

    public function cms(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $sections = $pdo->query('SELECT * FROM cms_pages ORDER BY page_key ASC, section_key ASC')->fetchAll();

        $this->view('admin/cms/edit_page', [
            'pageTitle' => Language::current() === 'en' ? 'Bilingual Website CMS' : 'ওয়েবসাইট CMS এডিটর',
            'sections' => $sections,
        ], 'admin');
    }

    public function saveCms(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/cms'));
        }
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE cms_pages SET content_bn = :cbn, content_en = :cen WHERE id = :id');
        $stmt->execute([
            'cbn' => $_POST['content_bn'] ?? '',
            'cen' => $_POST['content_en'] ?? '',
            'id' => (int)$_POST['id'],
        ]);
        flash('success', 'CMS content updated.');
        $this->redirect(base_url('admin/cms'));
    }
}
