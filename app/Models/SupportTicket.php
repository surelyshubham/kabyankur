<?php
declare(strict_types=1);

/**
 * Support Tickets & Pre-Enrollment Inquiries Model
 */
class SupportTicket
{
    public static function createInquiry(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO support_tickets (student_id, visitor_name, visitor_email, visitor_phone, category, subject, message, status)
             VALUES (:sid, :vname, :vemail, :vphone, :cat, :sub, :msg, :status)'
        );
        $stmt->execute([
            'sid' => $data['student_id'] ?? null,
            'vname' => $data['visitor_name'] ?? null,
            'vemail' => $data['visitor_email'] ?? null,
            'vphone' => $data['visitor_phone'] ?? null,
            'cat' => $data['category'] ?? 'inquiry',
            'sub' => $data['subject'],
            'msg' => $data['message'],
            'status' => 'open',
        ]);
        return (int)$pdo->lastInsertId();
    }
}
