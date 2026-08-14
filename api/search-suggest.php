<?php
/**
 * TechnicalTutor API: Live Search Suggestions
 */

declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$query = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $pdo = getDB();
    $results = [];
    $likeQuery = '%' . $query . '%';

    // 1. Search Tutorials
    $stmtTut = $pdo->prepare(
        'SELECT t.id, t.title, t.slug, t.difficulty, c.name AS category_name, c.slug AS category_slug 
         FROM tutorials t
         JOIN categories c ON t.category_id = c.id
         WHERE t.is_published = 1 AND (t.title LIKE :q1 OR t.description LIKE :q2)
         ORDER BY t.views DESC
         LIMIT 5'
    );
    $stmtTut->execute([':q1' => $likeQuery, ':q2' => $likeQuery]);
    while ($row = $stmtTut->fetch()) {
        $results[] = [
            'title'      => $row['title'],
            'url'        => '/tutorial.html?slug=' . urlencode($row['slug']),
            'type'       => 'tutorial',
            'category'   => $row['category_name'],
            'difficulty' => $row['difficulty']
        ];
    }

    // 2. Search Categories
    $stmtCat = $pdo->prepare('SELECT name, slug, description FROM categories WHERE name LIKE :q LIMIT 3');
    $stmtCat->execute([':q' => $likeQuery]);
    while ($row = $stmtCat->fetch()) {
        $results[] = [
            'title'      => $row['name'] . ' Track',
            'url'        => '/category.html?slug=' . urlencode($row['slug']),
            'type'       => 'category',
            'category'   => 'Curriculum Track',
            'difficulty' => ''
        ];
    }

    // 3. Search Quizzes
    $stmtQuiz = $pdo->prepare('SELECT title, slug, difficulty FROM quizzes WHERE title LIKE :q LIMIT 2');
    $stmtQuiz->execute([':q' => $likeQuery]);
    while ($row = $stmtQuiz->fetch()) {
        $results[] = [
            'title'      => $row['title'],
            'url'        => '/quiz.html?slug=' . urlencode($row['slug']),
            'type'       => 'quiz',
            'category'   => 'Skill Assessment',
            'difficulty' => $row['difficulty']
        ];
    }

    echo json_encode($results);
} catch (Exception $e) {
    error_log('Search Suggest Error: ' . $e->getMessage());
    echo json_encode([]);
}
