<?php
/**
 * TechnicalTutor API: Quiz Score Submission
 */

declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$input = json_decode(file_get_contents('php://input'), true);

$quizId = isset($input['quiz_id']) ? (int) $input['quiz_id'] : 0;
$score = isset($input['score']) ? (int) $input['score'] : 0;
$total = isset($input['total_questions']) ? (int) $input['total_questions'] : 0;
$percentage = isset($input['percentage']) ? (float) $input['percentage'] : 0.0;
$timeTaken = isset($input['time_taken_seconds']) ? (int) $input['time_taken_seconds'] : 0;
$userId = getUserId();

if ($quizId <= 0 || $total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quiz payload.']);
    exit;
}

try {
    $pdo = getDB();

    $stmt = $pdo->prepare(
        'INSERT INTO quiz_results (user_id, quiz_id, score, total_questions, percentage, time_taken_seconds) 
         VALUES (:uid, :qid, :score, :total, :pct, :time_taken)'
    );
    $stmt->execute([
        ':uid'        => $userId, // null if guest
        ':qid'        => $quizId,
        ':score'      => $score,
        ':total'      => $total,
        ':pct'        => $percentage,
        ':time_taken' => $timeTaken
    ]);

    echo json_encode(['success' => true, 'message' => 'Quiz result recorded successfully.']);
} catch (Exception $e) {
    error_log('Quiz submit error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to save quiz result.']);
}
