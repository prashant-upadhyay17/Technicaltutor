<?php
/**
 * TechnicalTutor API: Bookmark Toggle
 */

declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'status' => 'unauthorized', 'message' => 'Please log in to save bookmarks.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$tutorialId = isset($input['tutorial_id']) ? (int) $input['tutorial_id'] : 0;
$userId = getUserId();

if ($tutorialId <= 0 || !$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid tutorial ID.']);
    exit;
}

try {
    $pdo = getDB();

    // Check if already bookmarked
    $stmt = $pdo->prepare('SELECT id FROM bookmarks WHERE user_id = :uid AND tutorial_id = :tid LIMIT 1');
    $stmt->execute([':uid' => $userId, ':tid' => $tutorialId]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Remove bookmark
        $del = $pdo->prepare('DELETE FROM bookmarks WHERE id = :id');
        $del->execute([':id' => $existing['id']]);
        echo json_encode(['success' => true, 'bookmarked' => false, 'message' => 'Tutorial removed from your bookmarks.']);
    } else {
        // Add bookmark
        $ins = $pdo->prepare('INSERT INTO bookmarks (user_id, tutorial_id) VALUES (:uid, :tid)');
        $ins->execute([':uid' => $userId, ':tid' => $tutorialId]);
        echo json_encode(['success' => true, 'bookmarked' => true, 'message' => 'Tutorial saved to your bookmarks!']);
    }
} catch (Exception $e) {
    error_log('Bookmark API error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating bookmark.']);
}
