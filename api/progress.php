<?php
/**
 * TechnicalTutor API: Tutorial Completion Progress
 */

declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'status' => 'unauthorized', 'message' => 'Please log in to track tutorial progress.']);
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

    $stmt = $pdo->prepare('SELECT id, completed FROM progress WHERE user_id = :uid AND tutorial_id = :tid LIMIT 1');
    $stmt->execute([':uid' => $userId, ':tid' => $tutorialId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $newStatus = ((int) $existing['completed'] === 1) ? 0 : 1;
        $upd = $pdo->prepare('UPDATE progress SET completed = :comp, completed_at = CURRENT_TIMESTAMP WHERE id = :id');
        $upd->execute([':comp' => $newStatus, ':id' => $existing['id']]);
        echo json_encode([
            'success'   => true,
            'completed' => (bool) $newStatus,
            'message'   => $newStatus ? 'Tutorial marked as completed!' : 'Tutorial marked as incomplete.'
        ]);
    } else {
        $ins = $pdo->prepare('INSERT INTO progress (user_id, tutorial_id, completed) VALUES (:uid, :tid, 1)');
        $ins->execute([':uid' => $userId, ':tid' => $tutorialId]);
        echo json_encode([
            'success'   => true,
            'completed' => true,
            'message'   => 'Tutorial marked as completed!'
        ]);
    }
} catch (Exception $e) {
    error_log('Progress API error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating progress.']);
}
