<?php
/**
 * TechnicalTutor API: Single Tutorial Data
 * Returns rendered Markdown HTML, Table of Contents, tags, and reader status.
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
    echo json_encode(['success' => false, 'message' => 'Tutorial slug is required.']);
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare(
    'SELECT t.*, c.name AS category_name, c.slug AS category_slug, c.color_accent 
     FROM tutorials t 
     JOIN categories c ON t.category_id = c.id 
     WHERE t.slug = :slug AND t.is_published = 1 
     LIMIT 1'
);
$stmt->execute([':slug' => $slug]);
$tutorial = $stmt->fetch();

if (!$tutorial) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Tutorial not found.']);
    exit;
}

// Increment view counter
$pdo->prepare('UPDATE tutorials SET views = views + 1 WHERE id = :id')->execute([':id' => $tutorial['id']]);
$tutorial['views'] = (int) $tutorial['views'] + 1;

// Parse Markdown & Extract TOC
$parsedHtml = markdownToHtml((string) $tutorial['content']);
$toc = extractTableOfContents((string) $tutorial['content']);

// Fetch Tags
$tagStmt = $pdo->prepare(
    'SELECT tg.name, tg.slug 
     FROM tags tg 
     JOIN tutorial_tags tt ON tg.id = tt.tag_id 
     WHERE tt.tutorial_id = :tid'
);
$tagStmt->execute([':tid' => $tutorial['id']]);
$tags = $tagStmt->fetchAll();

// Check User State (Bookmark & Progress)
$isBookmarked = false;
$isCompleted = false;
if (isLoggedIn()) {
    $userId = (int) $_SESSION['user_id'];

    $bmStmt = $pdo->prepare('SELECT id FROM bookmarks WHERE user_id = :uid AND tutorial_id = :tid LIMIT 1');
    $bmStmt->execute([':uid' => $userId, ':tid' => $tutorial['id']]);
    $isBookmarked = (bool) $bmStmt->fetch();

    $progStmt = $pdo->prepare('SELECT completed FROM progress WHERE user_id = :uid AND tutorial_id = :tid LIMIT 1');
    $progStmt->execute([':uid' => $userId, ':tid' => $tutorial['id']]);
    $isCompleted = (bool) $progStmt->fetchColumn();
}

// Fetch Next and Previous Tutorials in same Category
$prevStmt = $pdo->prepare(
    'SELECT title, slug FROM tutorials 
     WHERE category_id = :cid AND id < :id AND is_published = 1 
     ORDER BY id DESC LIMIT 1'
);
$prevStmt->execute([':cid' => $tutorial['category_id'], ':id' => $tutorial['id']]);
$prevTutorial = $prevStmt->fetch();

$nextStmt = $pdo->prepare(
    'SELECT title, slug FROM tutorials 
     WHERE category_id = :cid AND id > :id AND is_published = 1 
     ORDER BY id ASC LIMIT 1'
);
$nextStmt->execute([':cid' => $tutorial['category_id'], ':id' => $tutorial['id']]);
$nextTutorial = $nextStmt->fetch();

// Related Tutorials
$relStmt = $pdo->prepare(
    'SELECT title, slug, reading_time FROM tutorials 
     WHERE category_id = :cid AND id != :id AND is_published = 1 
     ORDER BY views DESC LIMIT 4'
);
$relStmt->execute([':cid' => $tutorial['category_id'], ':id' => $tutorial['id']]);
$relatedTutorials = $relStmt->fetchAll();

echo json_encode([
    'success'       => true,
    'tutorial'      => [
        'id'            => (int) $tutorial['id'],
        'title'         => $tutorial['title'],
        'slug'          => $tutorial['slug'],
        'description'   => $tutorial['description'],
        'html_content'  => $parsedHtml,
        'difficulty'    => $tutorial['difficulty'],
        'reading_time'  => (int) $tutorial['reading_time'],
        'author'        => $tutorial['author'],
        'views'         => (int) $tutorial['views'],
        'created_at'    => $tutorial['created_at'],
        'category_name' => $tutorial['category_name'],
        'category_slug' => $tutorial['category_slug'],
        'color_accent'  => $tutorial['color_accent']
    ],
    'toc'           => $toc,
    'tags'          => $tags,
    'is_bookmarked' => $isBookmarked,
    'is_completed'  => $isCompleted,
    'prev_tutorial' => $prevTutorial ?: null,
    'next_tutorial' => $nextTutorial ?: null,
    'related'       => $relatedTutorials
]);
