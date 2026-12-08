<?php
declare(strict_types=1);

/**
 * Biannual Exams (Term 1 & Term 2), Registrations & Results Model
 */
class Exam
{
    public static function getAllExams(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT * FROM exams ORDER BY academic_year DESC, exam_cycle DESC, id DESC')->fetchAll();
    }

    public static function getActiveExamsForStudent(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT * FROM exams WHERE is_active = 1 ORDER BY academic_year DESC, exam_cycle ASC')->fetchAll();
    }

    public static function createExam(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO exams (academic_year, exam_cycle, title_bn, title_en, eligible_batch_ids, start_date, end_date, registration_deadline, exam_fee, is_active)
             VALUES (:yr, :cyc, :tbn, :ten, :bids, :sdate, :edate, :rdead, :efee, 1)'
        );
        $stmt->execute([
            'yr' => (int)$data['academic_year'],
            'cyc' => $data['exam_cycle'],
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'bids' => $data['eligible_batch_ids'] ?: null,
            'sdate' => $data['start_date'],
            'edate' => $data['end_date'],
            'rdead' => $data['registration_deadline'],
            'efee' => (float)($data['exam_fee'] ?? 0),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function registerStudent(int $examId, int $studentPk, string $pieces, string $level, float $examFee): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO exam_registrations (exam_id, student_id, pieces_to_recite, level_name, payment_status, status)
             VALUES (:eid, :sid, :pieces, :lvl, :pstat, :st)
             ON DUPLICATE KEY UPDATE pieces_to_recite = :pieces2, level_name = :lvl2'
        );
        $stmt->execute([
            'eid' => $examId,
            'sid' => $studentPk,
            'pieces' => $pieces,
            'lvl' => $level,
            'pstat' => $examFee > 0 ? 'paid' : 'not_required',
            'st' => 'submitted',
            'pieces2' => $pieces,
            'lvl2' => $level,
        ]);
    }

    public static function getStudentRegistrations(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT exam_id, status, pieces_to_recite FROM exam_registrations WHERE student_id = :sid');
        $stmt->execute(['sid' => $studentPk]);
        $out = [];
        foreach ($stmt->fetchAll() as $r) {
            $out[(int)$r['exam_id']] = $r;
        }
        return $out;
    }

    public static function saveResult(array $data): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO exam_results (exam_id, student_id, marks_obtained, max_marks, grade, pass_status, remarks_bn, remarks_en, is_published, published_at)
             VALUES (:eid, :sid, :marks, :maxm, :grade, :pstat, :rbn, :ren, :pub, :pubat)
             ON DUPLICATE KEY UPDATE
               marks_obtained = :marks2, max_marks = :maxm2, grade = :grade2, pass_status = :pstat2,
               remarks_bn = :rbn2, remarks_en = :ren2, is_published = :pub2, published_at = :pubat2'
        );
        $pub = !empty($data['is_published']) ? 1 : 0;
        $pubAt = $pub ? date('Y-m-d H:i:s') : null;
        $stmt->execute([
            'eid' => (int)$data['exam_id'], 'sid' => (int)$data['student_id'],
            'marks' => (float)$data['marks_obtained'], 'maxm' => (float)($data['max_marks'] ?? 100),
            'grade' => $data['grade'], 'pstat' => $data['pass_status'],
            'rbn' => $data['remarks_bn'] ?: null, 'ren' => $data['remarks_en'] ?: null,
            'pub' => $pub, 'pubat' => $pubAt,
            'marks2' => (float)$data['marks_obtained'], 'maxm2' => (float)($data['max_marks'] ?? 100),
            'grade2' => $data['grade'], 'pstat2' => $data['pass_status'],
            'rbn2' => $data['remarks_bn'] ?: null, 'ren2' => $data['remarks_en'] ?: null,
            'pub2' => $pub, 'pubat2' => $pubAt,
        ]);
    }

    public static function getStudentResults(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT er.*, e.academic_year, e.exam_cycle, e.title_bn AS exam_title_bn, e.title_en AS exam_title_en
             FROM exam_results er
             INNER JOIN exams e ON er.exam_id = e.id
             WHERE er.student_id = :sid AND er.is_published = 1
             ORDER BY e.academic_year DESC, e.exam_cycle DESC'
        );
        $stmt->execute(['sid' => $studentPk]);
        return $stmt->fetchAll();
    }
}
