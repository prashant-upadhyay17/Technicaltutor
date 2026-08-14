<?php
/**
 * TechnicalTutor API: Profile Management
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required.']);
    exit;
}

$user = getCurrentUser();
$userId = (int) $user['id'];
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$token = $input['csrf_token'] ?? '';
if (!validateCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token validation failed.']);
    exit;
}

$action = $input['action'] ?? 'update_info';

if ($action === 'update_info') {
    $name = trim((string) ($input['name'] ?? ''));
    $bio = trim((string) ($input['bio'] ?? ''));
    $github = trim((string) ($input['github_username'] ?? ''));

    if (empty($name) || strlen($name) < 2) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Name must be at least 2 characters.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare('UPDATE users SET name = :name, bio = :bio, github_username = :gh WHERE id = :id');
        $stmt->execute([
            ':name' => $name,
            ':bio'  => $bio,
            ':gh'   => $github,
            ':id'   => $userId
        ]);
        $_SESSION['user_name'] = $name;

        echo json_encode([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'user'    => getCurrentUser()
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update profile.']);
    }
} elseif ($action === 'change_password') {
    $currentPassword = (string) ($input['current_password'] ?? '');
    $newPassword = (string) ($input['new_password'] ?? '');

    $pwdStmt = $pdo->prepare('SELECT password FROM users WHERE id = :id LIMIT 1');
    $pwdStmt->execute([':id' => $userId]);
    $hash = $pwdStmt->fetchColumn();

    if (!password_verify($currentPassword, (string) $hash)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Your current password was incorrect.']);
        exit;
    }

    if (strlen($newPassword) < 8) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters long.']);
        exit;
    }

    try {
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $upd = $pdo->prepare('UPDATE users SET password = :pwd WHERE id = :id');
        $upd->execute([':pwd' => $newHash, ':id' => $userId]);

        echo json_encode([
            'success' => true,
            'message' => 'Password changed successfully!'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to change password.']);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
