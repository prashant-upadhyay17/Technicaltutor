<?php
/**
 * TechnicalTutor API: Tutorials Catalog Query
 * Filter by keyword, category, difficulty, sorting, and pagination.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDB();

$search = trim((string) ($_GET['search'] ?? ''));
$categorySlug = trim((string) ($_GET['category'] ?? 'all'));
$difficulty = trim((string) ($_GET['difficulty'] ?? 'all'));
$sort = trim((string) ($_GET['sort'] ?? 'newest'));
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = max(1, min(50, (int) ($_GET['limit'] ?? 9)));
$offset = ($page - 1) * $limit;

// Base query
$where = ['t.is_published = 1'];
$params = [];

if (!empty($search)) {
    $where[] = '(t.title LIKE :search OR t.description LIKE :search OR t.content LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

if ($categorySlug !== 'all' && !empty($categorySlug)) {
    $where[] = 'c.slug = :category_slug';
    $params[':category_slug'] = $categorySlug;
}

if ($difficulty !== 'all' && in_array($difficulty, ['Beginner', 'Intermediate', 'Advanced'])) {
    $where[] = 't.difficulty = :difficulty';
    $params[':difficulty'] = $difficulty;
}

$whereSql = implode(' AND ', $where);

// Count total matching
$countStmt = $pdo->prepare(
    "SELECT COUNT(t.id) FROM tutorials t JOIN categories c ON t.category_id = c.id WHERE {$whereSql}"
);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $limit));

// Sorting
$orderBy = match ($sort) {
    'popular'      => 't.views DESC',
    'reading_time' => 't.reading_time ASC',
    'oldest'       => 't.created_at ASC',
    default        => 't.created_at DESC'
};

// Fetch items
$dataSql = "
    SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time, t.views, t.created_at,
           c.name AS category_name, c.slug AS category_slug, c.color_accent 
    FROM tutorials t 
    JOIN categories c ON t.category_id = c.id 
    WHERE {$whereSql} 
    ORDER BY {$orderBy} 
    LIMIT :limit OFFSET :offset
";

$dataStmt = $pdo->prepare($dataSql);
foreach ($params as $k => $v) {
    $dataStmt->bindValue($k, $v);
}
$dataStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$dataStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$dataStmt->execute();
$tutorials = $dataStmt->fetchAll();

// Also fetch all categories for the filter UI
$allCategories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY display_order ASC')->fetchAll();

echo json_encode([
    'success'      => true,
    'tutorials'    => $tutorials,
    'total'        => $total,
    'total_pages'  => $totalPages,
    'current_page' => $page,
    'categories'   => $allCategories
]);
