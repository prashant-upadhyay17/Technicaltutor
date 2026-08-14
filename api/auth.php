<?php
/**
 * TechnicalTutor API: Authentication Service
 * REST API for user session management, login, registration, and profile checking.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Parse raw input if sent
$rawBody = file_get_contents('php://input');
$jsonInput = [];
if (!empty($rawBody)) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $jsonInput = $decoded;
    } else {
        // Fallback regex extractor if JSON was malformed or stripped by shell
        if (preg_match('/action["\':\s]+([a-zA-Z0-9_-]+)/i', $rawBody, $m)) {
            $jsonInput['action'] = $m[1];
        }
        if (preg_match('/email["\':\s]+([^"\'\s,}]+)/i', $rawBody, $m)) {
            $jsonInput['email'] = $m[1];
        }
        if (preg_match('/password["\':\s]+([^"\'\s,}]+)/i', $rawBody, $m)) {
            $jsonInput['password'] = $m[1];
        }
        if (preg_match('/name["\':\s]+([^"\'\s,}]+)/i', $rawBody, $m)) {
            $jsonInput['name'] = $m[1];
        }
    }
}

// Extract action from all possible sources
$action = (string) ($_GET['action'] ?? ($_POST['action'] ?? ($jsonInput['action'] ?? '')));
$action = strtolower(trim($action));

// Fallback detection if action is not explicitly stated
if (empty($action)) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($jsonInput['name']) || !empty($_POST['name'])) {
            $action = 'register';
        } else {
            $action = 'login';
        }
    } else {
        $action = 'me';
    }
}

switch ($action) {
    case 'me':
    case 'status':
    case 'check':
        $user = getCurrentUser();
        echo json_encode([
            'logged_in'   => isLoggedIn(),
            'is_admin'    => isAdmin(),
            'user'        => $user,
            'csrf_token'  => generateCsrfToken()
        ]);
        break;

    case 'login':
    case 'signin':
    case 'authenticate':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST for login.']);
            exit;
        }

        $email = trim((string) ($jsonInput['email'] ?? ($_POST['email'] ?? '')));
        $password = (string) ($jsonInput['password'] ?? ($_POST['password'] ?? ''));

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please provide both email and password.']);
            exit;
        }

        $authResult = loginUser($email, $password);
        if ($authResult['success']) {
            echo json_encode([
                'success'    => true,
                'message'    => 'Login successful.',
                'is_admin'   => isAdmin(),
                'user'       => getCurrentUser(),
                'csrf_token' => generateCsrfToken()
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => $authResult['message']
            ]);
        }
        break;

    case 'register':
    case 'signup':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST for registration.']);
            exit;
        }

        $name = trim((string) ($jsonInput['name'] ?? ($_POST['name'] ?? '')));
        $email = trim((string) ($jsonInput['email'] ?? ($_POST['email'] ?? '')));
        $password = (string) ($jsonInput['password'] ?? ($_POST['password'] ?? ''));

        if (empty($name) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please fill in all required registration fields.']);
            exit;
        }

        $regResult = registerUser($name, $email, $password);
        if ($regResult['success']) {
            echo json_encode([
                'success'    => true,
                'message'    => 'Registration successful.',
                'is_admin'   => isAdmin(),
                'user'       => getCurrentUser(),
                'csrf_token' => generateCsrfToken()
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $regResult['message']
            ]);
        }
        break;

    case 'logout':
    case 'signout':
        logoutUser();
        echo json_encode([
            'success' => true,
            'message' => 'Logged out successfully.'
        ]);
        break;

    case 'csrf':
        echo json_encode([
            'csrf_token' => generateCsrfToken()
        ]);
        break;

    default:
        // If POST has credentials, default to login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($jsonInput['email'] ?? ($_POST['email'] ?? '')));
            $password = (string) ($jsonInput['password'] ?? ($_POST['password'] ?? ''));
            if (!empty($email) && !empty($password)) {
                $authResult = loginUser($email, $password);
                if ($authResult['success']) {
                    echo json_encode([
                        'success'    => true,
                        'message'    => 'Login successful.',
                        'is_admin'   => isAdmin(),
                        'user'       => getCurrentUser(),
                        'csrf_token' => generateCsrfToken()
                    ]);
                    exit;
                } else {
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => $authResult['message']]);
                    exit;
                }
            }
        }

        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid or missing action parameter.'
        ]);
        break;
}
