<?php
/**
 * TechnicalTutor API: Homepage Data
 * Returns dynamic stats, curriculum tracks, featured tutorials, and developer tools.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDB();

// 1. Live Stats
$stats = getPlatformStats();

// 2. Categories with Tutorial Counts
$categoriesStmt = $pdo->query(
    'SELECT c.id, c.name, c.slug, c.description, c.color_accent, c.display_order,
            COUNT(t.id) AS tutorial_count 
     FROM categories c 
     LEFT JOIN tutorials t ON c.id = t.category_id AND t.is_published = 1 
     GROUP BY c.id, c.name, c.slug, c.description, c.color_accent, c.display_order 
     ORDER BY c.display_order ASC'
);
$categories = $categoriesStmt->fetchAll();

// 3. Featured Tutorials
$featuredStmt = $pdo->query(
    'SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time, t.views, t.created_at,
            c.name AS category_name, c.slug AS category_slug, c.color_accent 
     FROM tutorials t 
     JOIN categories c ON t.category_id = c.id 
     WHERE t.is_published = 1 AND t.is_featured = 1 
     ORDER BY t.created_at DESC 
     LIMIT 6'
);
$featuredTutorials = $featuredStmt->fetchAll();

// Fallback if not enough featured tutorials
if (count($featuredTutorials) < 4) {
    $fallbackStmt = $pdo->query(
        'SELECT t.id, t.title, t.slug, t.description, t.difficulty, t.reading_time, t.views, t.created_at,
                c.name AS category_name, c.slug AS category_slug, c.color_accent 
         FROM tutorials t 
         JOIN categories c ON t.category_id = c.id 
         WHERE t.is_published = 1 
         ORDER BY t.views DESC 
         LIMIT 6'
    );
    $featuredTutorials = $fallbackStmt->fetchAll();
}

// 4. Developer Tools List
$tools = [
    [
        'id' => 'json-formatter',
        'title' => 'JSON Formatter & Validator',
        'desc' => 'Beautify, minify, and validate JSON payloads with visual syntax validation.',
        'badge' => 'Formatter'
    ],
    [
        'id' => 'base64-converter',
        'title' => 'Base64 Encoder / Decoder',
        'desc' => 'Encode and decode standard ASCII and UTF-8 strings to Base64 format.',
        'badge' => 'Encoder'
    ],
    [
        'id' => 'color-converter',
        'title' => 'Color Code Converter',
        'desc' => 'Convert colors seamlessly between HEX, RGB, and HSL spaces.',
        'badge' => 'Color'
    ],
    [
        'id' => 'password-generator',
        'title' => 'Password Generator & Scorer',
        'desc' => 'Generate cryptographically strong passwords with live entropy scoring.',
        'badge' => 'Security'
    ],
    [
        'id' => 'html-entity',
        'title' => 'HTML Entity Encoder / Decoder',
        'desc' => 'Convert special characters and reserved HTML symbols into entities.',
        'badge' => 'HTML'
    ],
    [
        'id' => 'url-encoder',
        'title' => 'URL Percent Encoder / Decoder',
        'desc' => 'Encode and decode query strings and special URI characters.',
        'badge' => 'URI'
    ]
];

echo json_encode([
    'success'    => true,
    'stats'      => $stats,
    'categories' => $categories,
    'featured'   => $featuredTutorials,
    'tools'      => $tools
]);
