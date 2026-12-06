<?php
/** Run from the repository root against a disposable database after importing the SQL export. */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../includes/config.php';
$pdo = db();
if (!$pdo || !str_ends_with((string) env_value('DB_NAME'), '_test')) {
    fwrite(STDERR, "Set DB_HOST, DB_PORT, DB_USER, DB_PASS and a DB_NAME ending in _test.\n");
    exit(1);
}

function check(bool $ok, string $description): void
{
    if (!$ok) {
        throw new RuntimeException($description);
    }
    echo "PASS  $description\n";
}

function rejects(callable $write, array $driverCodes, string $description): void
{
    try {
        $write();
    } catch (PDOException $e) {
        if (!in_array((int) $e->errorInfo[1], $driverCodes, true)) {
            throw $e;
        }
        check(true, $description);
        return;
    }
    throw new RuntimeException($description);
}

check(get_topics() === sample_topics(), 'Topics match the six original cards');
check(get_library_resources() === sample_library_resources(), 'All 13 resources retain IDs, text and source URLs');
check(get_checklists() === sample_checklists(), 'All 29 steps retain their original checklist and index');
check(get_quizzes() === sample_quizzes(), 'All 15 questions, 60 choices, explanations and answer keys match');

$tag = bin2hex(random_bytes(8));
$emailA = "student-a-$tag@example.test";
$emailB = "student-b-$tag@example.test";
$password = bin2hex(random_bytes(18));
$hash = password_hash($password, PASSWORD_DEFAULT);
$userIds = [];
try {
    $userIds[] = $a = create_user($pdo, "Student O'Neil", $emailA, $hash);
    $userIds[] = $b = create_user($pdo, 'Student B', $emailB, $hash);
    $row = find_user_by_email($pdo, strtoupper($emailA));
    check($row && $row['name'] === "Student O'Neil" && (int) $row['user_id'] === $a, 'Email lookup and apostrophe round trip');
    check($row['password_hash'] !== $password && password_verify($password, $row['password_hash'])
        && !password_verify('different', $row['password_hash']), 'Password hash round trip and wrong-password rejection');
    rejects(fn() => create_user($pdo, 'Other', strtoupper($emailA), $hash), [1062], 'Duplicate email rejected');

    save_resource($pdo, $a, 1);
    save_resource($pdo, $a, 1);
    save_resource($pdo, $b, 1);
    remove_saved_resource($pdo, $a, 1);
    check(saved_resource_ids($pdo, $a) === [] && saved_resource_ids($pdo, $b) === [1],
        'Repeated save and per-user removal leave the second user’s bookmark intact');
    rejects(fn() => save_resource($pdo, $a, 0), [1452], 'Foreign key rejects missing resource');

    save_checklist_progress($pdo, $a, 'phishing', [2, 0, 2]);
    save_checklist_progress($pdo, $b, 'phishing', [3]);
    check(checklist_progress($pdo, $a) === ['phishing' => [0, 2]], 'Checklist indices round trip once in order');
    try {
        save_checklist_progress($pdo, $a, 'phishing', [1, 99]);
        throw new RuntimeException('Invalid checklist index accepted');
    } catch (InvalidArgumentException $expected) {
        check(checklist_progress($pdo, $a) === ['phishing' => [0, 2]], 'Invalid checklist update preserves previous ticks');
    }
    save_checklist_progress($pdo, $a, 'phishing', []);
    check(checklist_progress($pdo, $a) === [] && checklist_progress($pdo, $b) === ['phishing' => [3]],
        'Reset clears only one user’s checklist');

    record_quiz_result($pdo, $a, 'phishing-basics', 4, 5);
    record_quiz_result($pdo, $a, 'phishing-basics', 2, 5);
    $summary = quiz_result_summary($pdo, $a)['phishing-basics'];
    check($summary['best'] === 4 && $summary['last'] === 2 && $summary['total'] === 5
        && strtotime($summary['takenAt']) !== false && quiz_result_summary($pdo, $b) === [],
        'Dashboard query returns best score, latest attempt and date for the correct user');
    rejects(fn() => record_quiz_result($pdo, $a, 'phishing-basics', 6, 5), [3819, 4025], 'Impossible score rejected');

    store_contact_message($pdo, "Student O'Neil", $emailA, '', 'A question about backups.');
    $message = $pdo->prepare('SELECT subject, message FROM contact_messages WHERE email = ?');
    $message->execute([$emailA]);
    check($message->fetch() === ['subject' => '', 'message' => 'A question about backups.'], 'Contact text and optional subject round trip');

    $remove = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
    $remove->execute([$a]);
    $remove->execute([$b]);
    check(saved_resource_ids($pdo, $b) === [] && checklist_progress($pdo, $b) === [] && quiz_result_summary($pdo, $a) === [],
        'Deleting the test accounts cascades to bookmarks, progress and quiz attempts');
} finally {
    $remove = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
    foreach ($userIds as $id) {
        $remove->execute([$id]);
    }
    $remove = $pdo->prepare('DELETE FROM contact_messages WHERE email = ?');
    $remove->execute([$emailA]);
}
