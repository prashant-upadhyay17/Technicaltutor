<?php
/**
 * TechnicalTutor API: Single Category Track & Curriculum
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
    echo json_encode(['success' => false, 'message' => 'Category slug is required.']);
    exit;
}

$pdo = getDB();

$catStmt = $pdo->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
$catStmt->execute([':slug' => $slug]);
$category = $catStmt->fetch();

if (!$category) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Category track not found.']);
    exit;
}

// Fetch tutorials
$tutStmt = $pdo->prepare(
    'SELECT id, title, slug, description, difficulty, reading_time, views, created_at 
     FROM tutorials 
     WHERE category_id = :cid AND is_published = 1 
     ORDER BY created_at ASC'
);
$tutStmt->execute([':cid' => $category['id']]);
$tutorials = $tutStmt->fetchAll();

// Fetch category quiz
$quizStmt = $pdo->prepare(
    'SELECT q.id, q.title, q.slug, q.description, q.difficulty, q.time_limit_mins,
            COUNT(qst.id) AS question_count
     FROM quizzes q
     LEFT JOIN questions qst ON q.id = qst.quiz_id
     WHERE q.category_id = :cid
     GROUP BY q.id
     LIMIT 1'
);
$quizStmt->execute([':cid' => $category['id']]);
$quiz = $quizStmt->fetch();

echo json_encode([
    'success'   => true,
    'category'  => $category,
    'tutorials' => $tutorials,
    'quiz'      => $quiz ?: null
]);
