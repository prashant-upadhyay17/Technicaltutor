<?php
/**
 * TechnicalTutor API: Single Quiz Questions
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = trim((string) ($_GET['slug'] ?? ''));

if (empty($slug)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Quiz slug is required.']);
    exit;
}

$pdo = getDB();

$quizStmt = $pdo->prepare(
    'SELECT q.*, c.name AS category_name, c.slug AS category_slug 
     FROM quizzes q 
     JOIN categories c ON q.category_id = c.id 
     WHERE q.slug = :slug 
     LIMIT 1'
);
$quizStmt->execute([':slug' => $slug]);
$quiz = $quizStmt->fetch();

if (!$quiz) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Quiz not found.']);
    exit;
}

// Fetch questions
$qStmt = $pdo->prepare(
    'SELECT id, question_text, code_snippet, explanation 
     FROM questions 
     WHERE quiz_id = :qid 
     ORDER BY id ASC'
);
$qStmt->execute([':qid' => $quiz['id']]);
$questions = $qStmt->fetchAll();

$formattedQuestions = [];
foreach ($questions as $qst) {
    $optStmt = $pdo->prepare('SELECT id, option_text, is_correct FROM quiz_options WHERE question_id = :qid ORDER BY id ASC');
    $optStmt->execute([':qid' => $qst['id']]);
    $options = $optStmt->fetchAll();

    $formattedQuestions[] = [
        'id'            => (int) $qst['id'],
        'question_text' => $qst['question_text'],
        'code_snippet'  => $qst['code_snippet'],
        'explanation'   => $qst['explanation'],
        'options'       => $options
    ];
}

echo json_encode([
    'success'   => true,
    'quiz'      => [
        'id'              => (int) $quiz['id'],
        'title'           => $quiz['title'],
        'slug'            => $quiz['slug'],
        'description'     => $quiz['description'],
        'difficulty'      => $quiz['difficulty'],
        'time_limit_mins' => (int) $quiz['time_limit_mins'],
        'category_name'   => $quiz['category_name'],
        'category_slug'   => $quiz['category_slug']
    ],
    'questions' => $formattedQuestions
]);
