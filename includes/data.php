<?php
/** Catalog reads used by the pages and by the JSON routes. */
declare(strict_types=1);

require_once __DIR__ . '/sample_data.php';

function get_topics(): array
{
    static $topics;
    if ($topics === null) {
        $pdo = db();
        if ($pdo === null) {
            $topics = sample_topics();
        } else {
            $stmt = $pdo->prepare('SELECT slug, name, code, summary FROM topics ORDER BY code');
            $stmt->execute();
            $topics = $stmt->fetchAll();
        }
    }
    return $topics;
}

function topic_by_slug(string $slug): ?array
{
    foreach (get_topics() as $topic) {
        if ($topic['slug'] === $slug) {
            return $topic;
        }
    }
    return null;
}

function get_library_resources(): array
{
    $pdo = db();
    if ($pdo === null) {
        return sample_library_resources();
    }
    $stmt = $pdo->prepare('SELECT id, topic, title, summary, body, url, source, keywords, date_added
                           FROM resources ORDER BY id');
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_checklists(): array
{
    $pdo = db();
    if ($pdo === null) {
        return sample_checklists();
    }
    $stmt = $pdo->prepare('SELECT c.id, c.topic, c.title, i.item_index, i.item_text
                           FROM checklists c LEFT JOIN checklist_items i ON i.checklist_id = c.id
                           ORDER BY c.display_order, i.item_index');
    $stmt->execute();
    $lists = [];
    foreach ($stmt as $row) {
        $id = $row['id'];
        $lists[$id] ??= ['id' => $id, 'topic' => $row['topic'], 'title' => $row['title'], 'items' => []];
        if ($row['item_index'] !== null) {
            $lists[$id]['items'][(int) $row['item_index']] = $row['item_text'];
        }
    }
    return array_values($lists);
}

function get_quizzes(): array
{
    $pdo = db();
    if ($pdo === null) {
        return sample_quizzes();
    }
    $stmt = $pdo->prepare('SELECT z.id, z.title, z.topic, q.question_index, q.question_text,
                                  q.answer_index, q.explanation, c.choice_index, c.choice_text
                           FROM quizzes z LEFT JOIN quiz_questions q ON q.quiz_id = z.id
                           LEFT JOIN quiz_choices c ON c.quiz_id = q.quiz_id AND c.question_index = q.question_index
                           ORDER BY z.display_order, q.question_index, c.choice_index');
    $stmt->execute();
    $quizzes = [];
    foreach ($stmt as $row) {
        $id = $row['id'];
        $quizzes[$id] ??= ['id' => $id, 'topic' => $row['topic'], 'title' => $row['title'], 'questions' => []];
        if ($row['question_index'] === null) {
            continue;
        }
        $i = (int) $row['question_index'];
        $quizzes[$id]['questions'][$i] ??= [
            'q' => $row['question_text'], 'choices' => [],
            'answer' => (int) $row['answer_index'], 'explain' => $row['explanation'],
        ];
        if ($row['choice_index'] !== null) {
            $quizzes[$id]['questions'][$i]['choices'][(int) $row['choice_index']] = $row['choice_text'];
        }
    }
    return array_values($quizzes);
}
