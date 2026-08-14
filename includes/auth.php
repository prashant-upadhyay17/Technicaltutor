<?php
/**
 * TechnicalTutor Authentication and Session Handler
 * Secure authentication routines, password hashing, session hardening, and CSRF protection.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/db.php';

/**
 * Initialize a secure session with hardened cookie parameters.
 */
function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        // Configure secure cookie parameters
        $isSecure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

// Automatically initialize session on include
initSession();

/**
 * Generate a cryptographically secure CSRF token.
 */
function generateCsrfToken(): string {
    if (empty($_SESSION[CSRF_TOKEN_KEY])) {
        $_SESSION[CSRF_TOKEN_KEY] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_KEY];
}

/**
 * Generate an HTML hidden input containing the CSRF token.
 */
function getCsrfField(): string {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Validate a submitted CSRF token against the session token.
 */
function validateCsrfToken(?string $token): bool {
    if (empty($_SESSION[CSRF_TOKEN_KEY]) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION[CSRF_TOKEN_KEY], $token);
}

/**
 * Check if a user is currently logged in.
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Get the current logged-in user's ID.
 */
function getUserId(): ?int {
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/**
 * Check if the currently logged-in user is an administrator.
 */
function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current user data array.
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }

    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT id, name, email, role, avatar, bio, github_username, created_at FROM users WHERE id = :id AND is_active = 1 LIMIT 1');
        $stmt->execute([':id' => getUserId()]);
        $user = $stmt->fetch();
        return $user ?: null;
    } catch (Exception $e) {
        error_log('Error retrieving current user: ' . $e->getMessage());
        return null;
    }
}

/**
 * Enforce login requirement for protected pages.
 */
function requireLogin(string $redirectUrl = ''): void {
    if (!isLoggedIn()) {
        $target = $redirectUrl ?: $_SERVER['REQUEST_URI'] ?? '/login.php';
        header('Location: /login.php?redirect=' . urlencode($target));
        exit;
    }
}

/**
 * Enforce admin role requirement.
 */
function requireAdmin(): void {
    if (!isLoggedIn()) {
        header('Location: /admin/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/admin/dashboard.php'));
        exit;
    }

    if (!isAdmin()) {
        http_response_code(403);
        require_once __DIR__ . '/../403.php';
        exit;
    }
}

/**
 * Authenticate user credentials and establish session.
 *
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'user' => ?array]
 */
function loginUser(string $email, string $password): array {
    $email = trim($email);

    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Please provide both email and password.', 'user' => null];
    }

    try {
        $pdo = getDB();
        
        // 1. Direct email lookup
        $stmt = $pdo->prepare('SELECT id, name, email, password, role, is_active FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // 2. Flexible domain / username fallback if not found directly
        if (!$user) {
            $prefix = explode('@', $email)[0];
            $stmtFallback = $pdo->prepare(
                'SELECT id, name, email, password, role, is_active FROM users 
                 WHERE email LIKE :prefix_wild 
                    OR email = :com_email 
                    OR email = :loc_email 
                    OR github_username = :uname 
                 LIMIT 1'
            );
            $stmtFallback->execute([
                ':prefix_wild' => $prefix . '@%',
                ':com_email'   => $prefix . '@technicaltutor.com',
                ':loc_email'   => $prefix . '@technicaltutor.local',
                ':uname'       => $prefix
            ]);
            $user = $stmtFallback->fetch();
        }

        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email address or password.', 'user' => null];
        }

        if ((int)$user['is_active'] !== 1) {
            return ['success' => false, 'message' => 'This account has been deactivated. Please contact support.', 'user' => null];
        }

        // Prevent session fixation
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return ['success' => true, 'message' => 'Logged in successfully.', 'user' => $user];
    } catch (Exception $e) {
        error_log('Login Error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'An error occurred during authentication.', 'user' => null];
    }
}

/**
 * Register a new student account.
 *
 * @param string $name
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'user_id' => ?int]
 */
function registerUser(string $name, string $email, string $password): array {
    $name = trim($name);
    $email = trim(filter_var($email, FILTER_SANITIZE_EMAIL));

    if (strlen($name) < 2 || strlen($name) > 100) {
        return ['success' => false, 'message' => 'Name must be between 2 and 100 characters.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Please provide a valid email address.'];
    }

    if (strlen($password) < 8) {
        return ['success' => false, 'message' => 'Password must be at least 8 characters long.'];
    }

    try {
        $pdo = getDB();

        // Check if email already exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'An account with this email address already exists.'];
        }

        // Hash password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role, is_active) VALUES (:name, :email, :password, "student", 1)'
        );
        $insertStmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hashedPassword
        ]);

        $newUserId = (int) $pdo->lastInsertId();

        // Auto-login registered user
        session_regenerate_id(true);
        $_SESSION['user_id'] = $newUserId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'student';

        return ['success' => true, 'message' => 'Account created successfully! Welcome to TechnicalTutor.', 'user_id' => $newUserId];
    } catch (Exception $e) {
        error_log('Registration Error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create account. Please try again.'];
    }
}

/**
 * Destroy user session and log out.
 */
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}
