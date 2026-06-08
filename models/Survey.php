<?php


require_once __DIR__ . '/../config/database.php';

class Survey {

    public static function create(array $data): int {
        Database::query(
            'INSERT INTO surveys (title, description, status, created_by, open_date, close_date)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['title'],
                $data['description'] ?? '',
                $data['status']      ?? 'draft',
                $data['created_by'],
                $data['open_date']   ?? null,
                $data['close_date']  ?? null,
            ]
        );
        return (int) Database::lastInsertId();
    }

    public static function find(int $id): ?array {
        return Database::query('SELECT * FROM surveys WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function all(array $filters = [], int $page = 1, int $perPage = 10): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $where[]  = '(title LIKE ? OR description LIKE ?)';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['created_by'])) {
            $where[]  = 'created_by = ?';
            $params[] = $filters['created_by'];
        }

        $whereSql = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $total = Database::query("SELECT COUNT(*) FROM surveys WHERE $whereSql", $params)->fetchColumn();
        $rows  = Database::query(
            "SELECT s.*, u.name AS creator_name,
                    (SELECT COUNT(*) FROM responses r WHERE r.survey_id = s.id AND r.status='submitted') AS response_count
             FROM surveys s
             JOIN users u ON u.id = s.created_by
             WHERE $whereSql
             ORDER BY s.created_at DESC
             LIMIT $perPage OFFSET $offset",
            $params
        )->fetchAll();

        return ['data' => $rows, 'total' => (int)$total, 'page' => $page, 'last_page' => (int)ceil($total/$perPage)];
    }

    public static function update(int $id, array $data): void {
        Database::query(
            'UPDATE surveys SET title=?, description=?, status=?, open_date=?, close_date=? WHERE id=?',
            [
                $data['title'],
                $data['description'] ?? '',
                $data['status'],
                $data['open_date']   ?? null,
                $data['close_date']  ?? null,
                $id,
            ]
        );
    }

    public static function delete(int $id): void {
        Database::query('DELETE FROM surveys WHERE id = ?', [$id]);
    }

    public static function questions(int $surveyId): array {
        return Database::query(
            'SELECT * FROM questions WHERE survey_id = ? ORDER BY sort_order ASC',
            [$surveyId]
        )->fetchAll();
    }

    public static function saveQuestions(int $surveyId, array $questions): void {
        Database::query('DELETE FROM questions WHERE survey_id = ?', [$surveyId]);

        foreach ($questions as $i => $q) {
            $options    = isset($q['options']) ? json_encode($q['options']) : null;
            $validation = isset($q['validation']) ? json_encode($q['validation']) : null;
            Database::query(
                'INSERT INTO questions (survey_id, question_text, type, is_required, sort_order, options, validation)
                 VALUES (?,?,?,?,?,?,?)',
                [
                    $surveyId,
                    $q['question_text'],
                    $q['type'],
                    (int)($q['is_required'] ?? 0),
                    $i,
                    $options,
                    $validation,
                ]
            );
        }
    }

    public static function assignMembers(int $surveyId, array $userIds, int $assignedBy): void {
        foreach ($userIds as $uid) {
            Database::query(
                'INSERT IGNORE INTO survey_assignments (survey_id, user_id, assigned_by) VALUES (?,?,?)',
                [$surveyId, (int)$uid, $assignedBy]
            );
        }
    }

    public static function assignedTo(int $userId): array {
        return Database::query(
            'SELECT s.*, sa.assigned_at,
                    r.status AS response_status,
                    r.id     AS response_id
             FROM survey_assignments sa
             JOIN surveys s ON s.id = sa.survey_id
             LEFT JOIN responses r ON r.survey_id = s.id AND r.user_id = ?
             WHERE sa.user_id = ? AND s.status IN ("active","closed")
             ORDER BY s.created_at DESC',
            [$userId, $userId]
        )->fetchAll();
    }

    public static function stats(): array {
        $db = Database::getInstance();
        return [
            'total'    => (int)$db->query('SELECT COUNT(*) FROM surveys')->fetchColumn(),
            'active'   => (int)$db->query("SELECT COUNT(*) FROM surveys WHERE status='active'")->fetchColumn(),
            'responses'=> (int)$db->query("SELECT COUNT(*) FROM responses WHERE status='submitted'")->fetchColumn(),
            'members'  => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn(),
        ];
    }

    public static function duplicate(int $id, int $createdBy): int {
        $original = self::find($id);
        if (!$original) return 0;

        $newId = self::create(
            [
            'title'       => 'Copy of ' . $original['title'],
            'description' => $original['description'],
            'status'      => 'draft',
            'created_by'  => $createdBy,
        ]
        );

        $questions = self::questions($id);
        self::saveQuestions($newId, $questions);
        return $newId;
    }

    public static function analytics(int $surveyId): array {
        $questions  = self::questions($surveyId);
        $totalResp  = (int)Database::query(
            "SELECT COUNT(*) FROM responses WHERE survey_id=? AND status='submitted'",
            [$surveyId]
        )->fetchColumn();

        $data = [];
        foreach ($questions as $q) {
            $qid     = $q['id'];
            $answers = Database::query(
                'SELECT ra.answer_text, ra.answer_json
                 FROM response_answers ra
                 JOIN responses r ON r.id = ra.response_id
                 WHERE ra.question_id = ? AND r.status = "submitted"',
                [$qid]
            )->fetchAll();

            $counts = [];
            foreach ($answers as $a) {
                if ($a['answer_json']) {
                    $vals = json_decode($a['answer_json'], true) ?? [];
                    foreach ($vals as $v) $counts[$v] = ($counts[$v] ?? 0) + 1;
                } elseif ($a['answer_text'] !== null) {
                    $counts[$a['answer_text']] = ($counts[$a['answer_text']] ?? 0) + 1;
                }
            }

            $data[] = [
                'question'     => $q,
                'total_answers'=> count($answers),
                'counts'       => $counts,
            ];
        }

        return ['total_responses' => $totalResp, 'questions' => $data];
    }
}
