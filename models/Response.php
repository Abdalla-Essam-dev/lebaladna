<?php


require_once __DIR__ . '/../config/database.php';

class Response {

    public static function getOrCreate(int $surveyId, int $userId): array {
        $existing = Database::query(
            'SELECT * FROM responses WHERE survey_id = ? AND user_id = ? LIMIT 1',
            [$surveyId, $userId]
        )->fetch();

        if ($existing) return $existing;

        Database::query(
            'INSERT INTO responses (survey_id, user_id, status) VALUES (?, ?, "draft")',
            [$surveyId, $userId]
        );
        return Database::query(
            'SELECT * FROM responses WHERE id = ?',
            [Database::lastInsertId()]
        )->fetch();
    }

    public static function saveAnswers(int $responseId, array $answers): void {
        foreach ($answers as $questionId => $answer) {
            $existing = Database::query(
                'SELECT id FROM response_answers WHERE response_id = ? AND question_id = ?',
                [$responseId, $questionId]
            )->fetch();

            $answerText = null;
            $answerJson = null;

            if (is_array($answer)) {
                $answerJson = json_encode($answer);
            } else {
                $answerText = (string) $answer;
            }

            if ($existing) {
                Database::query(
                    'UPDATE response_answers SET answer_text=?, answer_json=? WHERE id=?',
                    [$answerText, $answerJson, $existing['id']]
                );
            } else {
                Database::query(
                    'INSERT INTO response_answers (response_id, question_id, answer_text, answer_json)
                     VALUES (?,?,?,?)',
                    [$responseId, $questionId, $answerText, $answerJson]
                );
            }
        }
    }

    public static function submit(int $responseId): void {
        Database::query(
            'UPDATE responses SET status="submitted", submitted_at=NOW() WHERE id=?',
            [$responseId]
        );
    }

    public static function answers(int $responseId): array {
        return Database::query(
            'SELECT ra.*, q.question_text, q.type
             FROM response_answers ra
             JOIN questions q ON q.id = ra.question_id
             WHERE ra.response_id = ?
             ORDER BY q.sort_order',
            [$responseId]
        )->fetchAll();
    }

    public static function forExport(int $surveyId): array {
        return Database::query(
            'SELECT r.id, r.submitted_at, u.name, u.email,
                    q.question_text, q.type, ra.answer_text, ra.answer_json
             FROM responses r
             JOIN users u ON u.id = r.user_id
             JOIN response_answers ra ON ra.response_id = r.id
             JOIN questions q ON q.id = ra.question_id
             WHERE r.survey_id = ? AND r.status = "submitted"
             ORDER BY r.id, q.sort_order',
            [$surveyId]
        )->fetchAll();
    }
}
