<?php
/**
 * TechnicalTutor API: Tutorial Helpfulness Feedback
 */

declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$input = json_decode(file_get_contents('php://input'), true);
$tutorialId = isset($input['tutorial_id']) ? (int) $input['tutorial_id'] : 0;
$isHelpful = isset($input['is_helpful']) ? (int) $input['is_helpful'] : 1;
$comment = isset($input['comment']) ? trim((string) $input['comment']) : null;
$userId = getUserId();
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($tutorialId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid tutorial ID.']);
    exit;
}

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('INSERT INTO feedback (tutorial_id, is_helpful, user_id, ip_address, comment) VALUES (:tid, :helpful, :uid, :ip, :comment)');
    $stmt->execute([
        ':tid'     => $tutorialId,
        ':helpful' => $isHelpful ? 1 : 0,
        ':uid'     => $userId,
        ':ip'      => $ip,
        ':comment' => $comment
    ]);

    echo json_encode(['success' => true, 'message' => 'Thank you for your feedback!']);
} catch (Exception $e) {
    error_log('Feedback API error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while recording feedback.']);
}
