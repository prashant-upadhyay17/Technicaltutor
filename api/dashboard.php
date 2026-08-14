<?php
/**
 * TechnicalTutor API: Student Dashboard Data
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

$user = getCurrentUser();
$userId = (int) $user['id'];
$pdo = getDB();

// 1. Fetch Bookmarks
$bmStmt = $pdo->prepare(
    'SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time,
            c.name AS category_name, c.slug AS category_slug, b.created_at AS bookmarked_at 
     FROM bookmarks b 
     JOIN tutorials t ON b.tutorial_id = t.id 
     JOIN categories c ON t.category_id = c.id 
     WHERE b.user_id = :uid AND t.is_published = 1 
     ORDER BY b.created_at DESC'
);
$bmStmt->execute([':uid' => $userId]);
$bookmarks = $bmStmt->fetchAll();

// 2. Fetch Completed Tutorials
$compStmt = $pdo->prepare(
    'SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time,
            c.name AS category_name, c.slug AS category_slug, p.completed_at 
     FROM progress p 
     JOIN tutorials t ON p.tutorial_id = t.id 
     JOIN categories c ON t.category_id = c.id 
     WHERE p.user_id = :uid AND p.completed = 1 AND t.is_published = 1 
     ORDER BY p.completed_at DESC'
);
$compStmt->execute([':uid' => $userId]);
$completed = $compStmt->fetchAll();

// 3. Fetch Quiz Results
$quizStmt = $pdo->prepare(
    'SELECT qr.id, qr.score, qr.total_questions, qr.percentage, qr.time_taken_seconds, qr.completed_at,
            q.title AS quiz_title, q.slug AS quiz_slug, c.name AS category_name 
     FROM quiz_results qr 
     JOIN quizzes q ON qr.quiz_id = q.id 
     JOIN categories c ON q.category_id = c.id 
     WHERE qr.user_id = :uid 
     ORDER BY qr.completed_at DESC'
);
$quizStmt->execute([':uid' => $userId]);
$quizResults = $quizStmt->fetchAll();

$avgScore = 0;
if (!empty($quizResults)) {
    $totalPct = array_sum(array_column($quizResults, 'percentage'));
    $avgScore = round($totalPct / count($quizResults));
}

echo json_encode([
    'success'    => true,
    'user'       => $user,
    'metrics'    => [
        'completed_count' => count($completed),
        'bookmarks_count' => count($bookmarks),
        'quizzes_count'   => count($quizResults),
        'average_score'   => $avgScore
    ],
    'bookmarks'  => $bookmarks,
    'completed'  => $completed,
    'quiz_history' => $quizResults
]);
