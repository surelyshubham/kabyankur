<?php
declare(strict_types=1);

/**
 * Live Class Attendance Model
 */
class Attendance
{
    public static function getForBatchDate(int $batchId, string $date): array
    {
        $pdo = Database::getInstance()->getConnection();
        $m = (int)date('n', strtotime($date));
        $y = (int)date('Y', strtotime($date));
        $stmt = $pdo->prepare(
            "SELECT s.id AS student_pk, s.student_id, s.name_bn, s.name_en, s.phone_whatsapp, u.status AS user_status,
                    fi.status AS fee_status, ar.status AS attendance_status, ar.remarks AS attendance_remarks
             FROM students s
             INNER JOIN users u ON s.user_id = u.id
             LEFT JOIN fee_invoices fi ON fi.student_id = s.id AND fi.billing_month = :m AND fi.billing_year = :y AND fi.invoice_type = 'monthly'
             LEFT JOIN attendance_records ar ON ar.student_id = s.id AND ar.attendance_date = :dt
             WHERE s.batch_id = :bid
             ORDER BY s.name_en ASC, s.id ASC"
        );
        $stmt->execute(['m' => $m, 'y' => $y, 'dt' => $date, 'bid' => $batchId]);
        return $stmt->fetchAll();
    }

    public static function markBatch(int $batchId, string $date, array $statuses, int $markedBy, array $remarks = []): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO attendance_records (student_id, batch_id, attendance_date, status, remarks, marked_by)
             VALUES (:sid, :bid, :dt, :st, :rem, :mb)
             ON DUPLICATE KEY UPDATE status = VALUES(status), batch_id = VALUES(batch_id), remarks = VALUES(remarks), marked_by = VALUES(marked_by)"
        );
        foreach ($statuses as $stuPk => $st) {
            $sid = (int)$stuPk;
            if ($sid <= 0) continue;
            $status = in_array($st, ['present', 'absent', 'late'], true) ? $st : 'present';
            $rem = sanitize((string)($remarks[$sid] ?? ''));
            $stmt->execute([
                'sid' => $sid,
                'bid' => $batchId,
                'dt' => $date,
                'st' => $status,
                'rem' => $rem ?: null,
                'mb' => $markedBy,
            ]);
        }
    }

    public static function markSingle(int $studentPk, ?int $batchId, string $date, string $status, string $remarks, int $markedBy): void
    {
        $pdo = Database::getInstance()->getConnection();
        $valid = in_array($status, ['present', 'absent', 'late'], true) ? $status : 'present';
        $stmt = $pdo->prepare(
            "INSERT INTO attendance_records (student_id, batch_id, attendance_date, status, remarks, marked_by)
             VALUES (:sid, :bid, :dt, :st, :rem, :mb)
             ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks), marked_by = VALUES(marked_by)"
        );
        $stmt->execute([
            'sid' => $studentPk,
            'bid' => $batchId,
            'dt' => $date,
            'st' => $valid,
            'rem' => sanitize($remarks) ?: null,
            'mb' => $markedBy,
        ]);
    }

    public static function getForStudent(int $studentPk, int $limit = 30): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "SELECT ar.*, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en
             FROM attendance_records ar
             LEFT JOIN batches b ON ar.batch_id = b.id
             WHERE ar.student_id = :sid
             ORDER BY ar.attendance_date DESC
             LIMIT " . max(1, (int)$limit)
        );
        $stmt->execute(['sid' => $studentPk]);
        $rows = $stmt->fetchAll();

        $sumStmt = $pdo->prepare(
            "SELECT COUNT(*) AS total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present_count,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) AS late_count,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) AS absent_count
             FROM attendance_records WHERE student_id = :sid"
        );
        $sumStmt->execute(['sid' => $studentPk]);
        $summary = $sumStmt->fetch() ?: ['total' => 0, 'present_count' => 0, 'late_count' => 0, 'absent_count' => 0];

        return ['records' => $rows, 'summary' => $summary];
    }
}
