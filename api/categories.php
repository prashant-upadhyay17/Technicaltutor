<?php
/**
 * TechnicalTutor API: Categories Overview
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDB();

$stmt = $pdo->query(
    'SELECT c.*, 
            COUNT(t.id) AS tutorial_count,
            SUM(CASE WHEN t.difficulty = "Beginner" THEN 1 ELSE 0 END) AS beginner_count,
            SUM(CASE WHEN t.difficulty = "Intermediate" THEN 1 ELSE 0 END) AS intermediate_count,
            SUM(CASE WHEN t.difficulty = "Advanced" THEN 1 ELSE 0 END) AS advanced_count
     FROM categories c
     LEFT JOIN tutorials t ON c.id = t.category_id AND t.is_published = 1
     GROUP BY c.id
     ORDER BY c.display_order ASC'
);
$categories = $stmt->fetchAll();

echo json_encode([
    'success'    => true,
    'categories' => $categories
]);
