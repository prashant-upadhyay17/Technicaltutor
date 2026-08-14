<?php
/**
 * TechnicalTutor API: Global Search Query
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$query = trim((string) ($_GET['q'] ?? ''));

if (empty($query)) {
    echo json_encode([
        'success'   => true,
        'query'     => '',
        'tutorials' => [],
        'categories'=> [],
        'tools'     => []
    ]);
    exit;
}

$pdo = getDB();
$searchTerm = '%' . $query . '%';

// 1. Search Tutorials
$tutStmt = $pdo->prepare(
    'SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time,
            c.name AS category_name, c.slug AS category_slug, c.color_accent 
     FROM tutorials t 
     JOIN categories c ON t.category_id = c.id 
     WHERE t.is_published = 1 AND (t.title LIKE :q1 OR t.description LIKE :q2 OR t.content LIKE :q3) 
     ORDER BY t.views DESC 
     LIMIT 20'
);
$tutStmt->execute([':q1' => $searchTerm, ':q2' => $searchTerm, ':q3' => $searchTerm]);
$tutorials = $tutStmt->fetchAll();

// 2. Search Categories
$catStmt = $pdo->prepare(
    'SELECT id, name, slug, description, color_accent 
     FROM categories 
     WHERE name LIKE :q1 OR description LIKE :q2 
     LIMIT 5'
);
$catStmt->execute([':q1' => $searchTerm, ':q2' => $searchTerm]);
$categories = $catStmt->fetchAll();

echo json_encode([
    'success'    => true,
    'query'      => $query,
    'tutorials'  => $tutorials,
    'categories' => $categories
]);
