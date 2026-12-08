<?php
declare(strict_types=1);

/**
 * 15th-of-the-Month Fee Access Gate
 */
class FeeGate
{
    public static function getCurrentMonthStatus(int $studentPk, ?int $dayOverride = null): array
    {
        $month = (int)date('n');
        $year = (int)date('Y');
        $day = $dayOverride ?? (int)date('j');

        $pdo = Database::getInstance()->getConnection();

        $invStmt = $pdo->prepare(
            'SELECT id, status, amount FROM fee_invoices WHERE student_id = :sid AND billing_month = :m AND billing_year = :y LIMIT 1'
        );
        $invStmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year]);
        $invoice = $invStmt->fetch();

        $isPaid = $invoice && $invoice['status'] === 'paid';

        $graceStmt = $pdo->prepare(
            'SELECT id FROM grace_overrides WHERE student_id = :sid AND billing_month = :m AND billing_year = :y LIMIT 1'
        );
        $graceStmt->execute(['sid' => $studentPk, 'm' => $month, 'y' => $year]);
        $hasGrace = (bool)$graceStmt->fetchColumn();

        $meetAllowed = $isPaid || $hasGrace || ($day <= FEE_GATE_CUTOFF_DAY);

        $statusLabel = 'due';
        if ($isPaid) {
            $statusLabel = 'paid';
        } elseif ($day > FEE_GATE_CUTOFF_DAY) {
            $statusLabel = 'overdue';
        }

        return [
            'status' => $statusLabel,
            'is_paid' => $isPaid,
            'has_grace' => $hasGrace,
            'meet_allowed' => $meetAllowed,
            'month' => $month,
            'year' => $year,
            'invoice_id' => $invoice['id'] ?? null,
        ];
    }

    public static function isMeetLinkAllowed(int $studentPk, ?int $dayOverride = null): bool
    {
        $info = self::getCurrentMonthStatus($studentPk, $dayOverride);
        return $info['meet_allowed'];
    }
}
