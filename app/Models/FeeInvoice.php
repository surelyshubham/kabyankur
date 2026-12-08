<?php
declare(strict_types=1);

/**
 * Monthly Fee Invoices & Grace Override Model
 */
class FeeInvoice
{
    public static function getOrCreateCurrentMonthInvoice(int $studentPk, float $amount): array
    {
        $month = (int)date('n');
        $year = (int)date('Y');
        $pdo = Database::getInstance()->getConnection();

        $stmt = $pdo->prepare('SELECT * FROM fee_invoices WHERE student_id = :sid AND billing_month = :m AND billing_year = :y LIMIT 1');
        $stmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year]);
        $inv = $stmt->fetch();

        if ($inv) return $inv;

        $invNo = INVOICE_PREFIX . '-' . $year . str_pad((string)$month, 2, '0', STR_PAD_LEFT) . '-' . str_pad((string)$studentPk, 4, '0', STR_PAD_LEFT);
        $dueDate = sprintf('%04d-%02d-15', $year, $month);

        $ins = $pdo->prepare(
            'INSERT INTO fee_invoices (invoice_no, student_id, billing_month, billing_year, amount, due_date, status)
             VALUES (:ino, :sid, :m, :y, :amt, :due, :st)'
        );
        $ins->execute([
            'ino' => $invNo, 'sid' => $studentPk, 'm' => $month, 'y' => $year,
            'amt' => $amount, 'due' => $dueDate, 'st' => ((int)date('j') > FEE_GATE_CUTOFF_DAY) ? 'overdue' : 'unpaid',
        ]);

        $stmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year]);
        return $stmt->fetch();
    }

    public static function getStudentLedger(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM fee_invoices WHERE student_id = :sid ORDER BY billing_year DESC, billing_month DESC');
        $stmt->execute(['sid' => $studentPk]);
        return $stmt->fetchAll();
    }

    public static function findById(int $invoiceId): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT fi.*, s.student_id AS student_code, s.name_bn, s.name_en, s.guardian_name_bn, s.email, c.title_bn AS course_title_bn, c.title_en AS course_title_en
             FROM fee_invoices fi
             INNER JOIN students s ON fi.student_id = s.id
             LEFT JOIN courses c ON s.course_id = c.id
             WHERE fi.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $invoiceId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function markPaid(int $studentPk, int $month, int $year, float $amount, string $method, string $ref = '', string $note = ''): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id FROM fee_invoices WHERE student_id = :sid AND billing_month = :m AND billing_year = :y LIMIT 1');
        $stmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year]);
        $id = $stmt->fetchColumn();

        if ($id) {
            $upd = $pdo->prepare(
                "UPDATE fee_invoices SET status = 'paid', amount = :amt, payment_method = :pm, transaction_ref = :tref, note = :note, paid_at = NOW() WHERE id = :id"
            );
            $upd->execute(['amt' => $amount, 'pm' => $method, 'tref' => $ref, 'note' => $note, 'id' => $id]);
        } else {
            $invNo = INVOICE_PREFIX . '-' . $year . str_pad((string)$month, 2, '0', STR_PAD_LEFT) . '-' . str_pad((string)$studentPk, 4, '0', STR_PAD_LEFT);
            $dueDate = sprintf('%04d-%02d-15', $year, $month);
            $ins = $pdo->prepare(
                "INSERT INTO fee_invoices (invoice_no, student_id, billing_month, billing_year, amount, due_date, status, payment_method, transaction_ref, note, paid_at)
                 VALUES (:ino, :sid, :m, :y, :amt, :due, 'paid', :pm, :tref, :note, NOW())"
            );
            $ins->execute([
                'ino' => $invNo, 'sid' => $studentPk, 'm' => $month, 'y' => $year,
                'amt' => $amount, 'due' => $dueDate, 'pm' => $method, 'tref' => $ref, 'note' => $note,
            ]);
        }
    }

    public static function grantGraceOverride(int $studentPk, int $month, int $year, string $reason, int $adminId): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO grace_overrides (student_id, billing_month, billing_year, reason, granted_by)
             VALUES (:sid, :m, :y, :r, :aid)
             ON DUPLICATE KEY UPDATE reason = :r2'
        );
        $stmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year, 'r' => $reason, 'aid' => $adminId, 'r2' => $reason]);
    }

    public static function getAdminTracker(int $month, int $year): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT s.id AS student_pk, s.student_id, s.name_bn, s.name_en, c.monthly_fee,
                       fi.id AS invoice_id, fi.status AS fee_status, fi.payment_method, fi.paid_at,
                       go.id AS grace_id
                FROM students s
                LEFT JOIN courses c ON s.course_id = c.id
                LEFT JOIN fee_invoices fi ON fi.student_id = s.id AND fi.billing_month = :m AND fi.billing_year = :y
                LEFT JOIN grace_overrides go ON go.student_id = s.id AND go.billing_month = :m2 AND go.billing_year = :y2
                ORDER BY s.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['m' => $month, 'y' => $year, 'm2' => $month, 'y2' => $year]);
        return $stmt->fetchAll();
    }
}
