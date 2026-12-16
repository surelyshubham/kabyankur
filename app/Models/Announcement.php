<?php
declare(strict_types=1);

/**
 * Targeted Announcements & Class Link Model
 */
class Announcement
{
    public static function getForStudent(?int $courseId, ?int $batchId, ?int $studentId = null, string $classType = 'group'): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sid = $studentId ?? 0;
        $isPersonal = ($classType === 'personal') ? 1 : 0;

        $stmt = $pdo->prepare(
            "SELECT * FROM announcements
             WHERE target_type = 'all'
                OR (target_type = 'course' AND target_id = :cid)
                OR (target_type = 'batch' AND target_id = :bid)
                OR (target_type = 'personal' AND :is_personal = 1)
                OR (target_type = 'student' AND (:sid_chk > 0) AND (target_id = :sid OR FIND_IN_SET(:sid_str, IFNULL(target_student_ids, '')) > 0))
             ORDER BY is_highlighted DESC, created_at DESC
             LIMIT 30"
        );
        $stmt->execute([
            'cid' => $courseId ?? 0,
            'bid' => $batchId ?? 0,
            'is_personal' => $isPersonal,
            'sid_chk' => $sid,
            'sid' => $sid,
            'sid_str' => (string)$sid,
        ]);
        return $stmt->fetchAll();
    }

    public static function getAllAdmin(int $limit = 40): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT a.*,
                    b.name_bn AS batch_name_bn, b.name_en AS batch_name_en,
                    c.title_bn AS course_title_bn, c.title_en AS course_title_en
             FROM announcements a
             LEFT JOIN batches b ON a.target_type = "batch" AND a.target_id = b.id
             LEFT JOIN courses c ON a.target_type = "course" AND a.target_id = c.id
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        // Collect all referenced student IDs for clean display labels
        $stuIds = [];
        foreach ($rows as $r) {
            if ($r['target_type'] === 'student') {
                if (!empty($r['target_id'])) $stuIds[(int)$r['target_id']] = true;
                if (!empty($r['target_student_ids'])) {
                    foreach (explode(',', $r['target_student_ids']) as $part) {
                        $pid = (int)trim($part);
                        if ($pid > 0) $stuIds[$pid] = true;
                    }
                }
            }
        }

        $stuMap = [];
        if (!empty($stuIds)) {
            $placeholders = implode(',', array_fill(0, count($stuIds), '?'));
            $sStmt = $pdo->prepare("SELECT id, student_id, name_bn, name_en FROM students WHERE id IN ($placeholders)");
            $sStmt->execute(array_keys($stuIds));
            foreach ($sStmt->fetchAll() as $s) {
                $stuMap[(int)$s['id']] = ($s['name_en'] ?: $s['name_bn']) . ' (' . $s['student_id'] . ')';
            }
        }

        foreach ($rows as &$r) {
            if ($r['target_type'] === 'student') {
                $names = [];
                $rawIds = [];
                if (!empty($r['target_student_ids'])) {
                    foreach (explode(',', $r['target_student_ids']) as $p) {
                        $pid = (int)trim($p);
                        if ($pid > 0) $rawIds[$pid] = true;
                    }
                } elseif (!empty($r['target_id'])) {
                    $rawIds[(int)$r['target_id']] = true;
                }
                foreach (array_keys($rawIds) as $pid) {
                    if (isset($stuMap[$pid])) $names[] = $stuMap[$pid];
                }
                $r['target_students_label'] = implode(', ', $names);
            }
        }
        unset($r);

        return $rows;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO announcements (target_type, target_id, target_student_ids, title_bn, title_en, content_bn, content_en, class_date, class_time, meet_link, is_highlighted)
             VALUES (:tt, :tid, :tsids, :tbn, :ten, :cbn, :cen, :cdate, :ctime, :meet, :hl)'
        );
        $stmt->execute([
            'tt' => $data['target_type'] ?? 'all',
            'tid' => !empty($data['target_id']) ? (int)$data['target_id'] : null,
            'tsids' => !empty($data['target_student_ids']) ? $data['target_student_ids'] : null,
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'cbn' => $data['content_bn'],
            'cen' => $data['content_en'] ?: null,
            'cdate' => !empty($data['class_date']) ? $data['class_date'] : null,
            'ctime' => !empty($data['class_time']) ? $data['class_time'] : null,
            'meet' => $data['meet_link'] ?: null,
            'hl' => !empty($data['is_highlighted']) ? 1 : 0,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function deleteById(int $id): bool
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('DELETE FROM announcements WHERE id = :id LIMIT 1');
        return $stmt->execute(['id' => $id]);
    }
}
