<?php
/**
 * TechnicalTutor Configuration File
 * Application constants, database credentials, and global runtime settings.
 */

declare(strict_types=1);

// Application Metadata
define('APP_NAME', 'TechnicalTutor');
define('APP_TAGLINE', 'Learn Technology. Build Skills. Create the Future.');
define('APP_DESCRIPTION', 'TechnicalTutor is an educational technology tutorial platform providing high-quality, practical tutorials, interactive tools, learning roadmaps, and quizzes.');
define('APP_URL', 'http://localhost:8000');
define('APP_VERSION', '2.0.0');

// Environment & Debugging ('development' or 'production')
define('APP_ENV', 'development');

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(0);
}

// Database Credentials (XAMPP Default)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'techforge');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Session Settings
define('SESSION_LIFETIME', 86400 * 7); // 7 days
define('CSRF_TOKEN_KEY', 'technicaltutor_csrf_token');

// Timezone
date_default_timezone_set('UTC');

// Handle Cross-Origin Resource Sharing (CORS) across all API endpoints
if (!headers_sent()) {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (!empty($origin) && $origin !== 'null') {
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Credentials: true');
    } else {
        header('Access-Control-Allow-Origin: *');
    }
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-CSRF-Token');

    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}
