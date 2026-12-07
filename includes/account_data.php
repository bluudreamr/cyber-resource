<?php
/** Persistence operations for the account and progress routes in docs/ROUTES.md.
 * Callers pass the authenticated session's user ID for all per-user operations.
 */
declare(strict_types=1);

function create_user(PDO $pdo, string $name, string $email, string $passwordHash): int
{
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $passwordHash]);
    return (int) $pdo->lastInsertId();
}

function find_user_by_email(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare('SELECT user_id, name, email, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    return $stmt->fetch() ?: null;
}

function saved_resource_ids(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare('SELECT resource_id FROM saved_resources WHERE user_id = ? ORDER BY resource_id');
    $stmt->execute([$userId]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function save_resource(PDO $pdo, int $userId, int $resourceId): void
{
    $stmt = $pdo->prepare('INSERT INTO saved_resources (user_id, resource_id) VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE saved_at = saved_at');
    $stmt->execute([$userId, $resourceId]);
}

function remove_saved_resource(PDO $pdo, int $userId, int $resourceId): void
{
    $stmt = $pdo->prepare('DELETE FROM saved_resources WHERE user_id = ? AND resource_id = ?');
    $stmt->execute([$userId, $resourceId]);
}

function checklist_progress(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare('SELECT checklist_id, item_index FROM checklist_progress
                           WHERE user_id = ? ORDER BY checklist_id, item_index');
    $stmt->execute([$userId]);
    $progress = [];
    foreach ($stmt as $row) {
        $progress[$row['checklist_id']][] = (int) $row['item_index'];
    }
    return $progress;
}

/** Replace one signed-in user's set of checked items as a unit. */
function save_checklist_progress(PDO $pdo, int $userId, string $checklistId, array $indices): void
{
    $pdo->beginTransaction();
    try {
        // Serialize even competing writes to an initially empty checklist.
        $lock = $pdo->prepare('SELECT user_id FROM users WHERE user_id = ? FOR UPDATE');
        $lock->execute([$userId]);
        if ($lock->fetchColumn() === false) {
            throw new InvalidArgumentException('Unknown user.');
        }
        $items = $pdo->prepare('SELECT item_index FROM checklist_items WHERE checklist_id = ?');
        $items->execute([$checklistId]);
        $validIndices = array_map('intval', $items->fetchAll(PDO::FETCH_COLUMN));
        if (!$validIndices) {
            throw new InvalidArgumentException('Unknown or empty checklist.');
        }
        foreach ($indices as $index) {
            if (!in_array($index, $validIndices, true)) {
                throw new InvalidArgumentException('Unknown checklist item.');
            }
        }
        $clear = $pdo->prepare('DELETE FROM checklist_progress WHERE user_id = ? AND checklist_id = ?');
        $clear->execute([$userId, $checklistId]);
        $insert = $pdo->prepare('INSERT INTO checklist_progress (user_id, checklist_id, item_index) VALUES (?, ?, ?)');
        foreach (array_unique($indices) as $index) {
            $insert->execute([$userId, $checklistId, $index]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/** Store a server-graded attempt after the route has checked the submitted answers. */
function record_quiz_result(PDO $pdo, int $userId, string $quizId, int $score, int $total): void
{
    $stmt = $pdo->prepare('INSERT INTO quiz_results (user_id, quiz_id, score, total) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $quizId, $score, $total]);
}

function quiz_result_summary(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare('SELECT r.quiz_id, s.best, r.score, r.total, UNIX_TIMESTAMP(r.taken_at) AS taken
                           FROM quiz_results r
                           JOIN (SELECT quiz_id, MAX(score) AS best, MAX(result_id) AS latest
                                 FROM quiz_results WHERE user_id = ? GROUP BY quiz_id) s
                           ON r.result_id = s.latest ORDER BY r.quiz_id');
    $stmt->execute([$userId]);
    $results = [];
    foreach ($stmt as $row) {
        $results[$row['quiz_id']] = [
            'best' => (int) $row['best'], 'last' => (int) $row['score'], 'total' => (int) $row['total'],
            'takenAt' => gmdate(DATE_ATOM, (int) $row['taken']),
        ];
    }
    return $results;
}

function store_contact_message(PDO $pdo, string $name, string $email, string $subject, string $message): void
{
    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $subject, $message]);
}
