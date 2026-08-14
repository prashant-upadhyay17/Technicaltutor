<?php
/**
 * TechnicalTutor API: Quizzes Catalog
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDB();

$stmt = $pdo->query(
    'SELECT q.id, q.title, q.slug, q.description, q.difficulty, q.time_limit_mins,
            c.name AS category_name, c.slug AS category_slug, c.color_accent,
            COUNT(qst.id) AS question_count 
     FROM quizzes q 
     JOIN categories c ON q.category_id = c.id 
     LEFT JOIN questions qst ON q.id = qst.quiz_id 
     GROUP BY q.id 
     ORDER BY q.id ASC'
);
$quizzes = $stmt->fetchAll();

echo json_encode([
    'success' => true,
    'quizzes' => $quizzes
]);
