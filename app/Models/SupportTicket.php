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

    public static function getForStudent(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM support_tickets WHERE student_id = :sid ORDER BY created_at DESC');
        $stmt->execute(['sid' => $studentPk]);
        return $stmt->fetchAll();
    }

    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT st.*, s.student_id AS student_code, s.name_bn, s.email AS student_email
                FROM support_tickets st
                LEFT JOIN students s ON st.student_id = s.id
                ORDER BY FIELD(st.status, "open", "in_progress", "resolved"), st.created_at DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function replyTicket(int $ticketId, string $status, string $reply): ?string
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE support_tickets SET status = :st, admin_reply = :rep WHERE id = :id');
        $stmt->execute(['st' => $status, 'rep' => $reply, 'id' => $ticketId]);

        $eStmt = $pdo->prepare('SELECT COALESCE(s.email, st.visitor_email) AS target_email FROM support_tickets st LEFT JOIN students s ON st.student_id = s.id WHERE st.id = :id LIMIT 1');
        $eStmt->execute(['id' => $ticketId]);
        return $eStmt->fetchColumn() ?: null;
    }
}
