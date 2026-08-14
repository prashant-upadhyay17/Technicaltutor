<?php
/**
 * TechnicalTutor Configuration Template
 * Copy this file to config.php and enter your local database credentials.
 */

declare(strict_types=1);

define('APP_NAME', 'TechnicalTutor');
define('APP_TAGLINE', 'Learn Technology. Build Skills. Create the Future.');
define('APP_DESCRIPTION', 'Educational technology tutorial and developer resources platform.');
define('APP_URL', 'http://localhost/technicaltutor');
define('APP_VERSION', '1.0.0');

define('APP_ENV', 'development'); // 'development' or 'production'

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'technicaltutor');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

define('SESSION_LIFETIME', 86400 * 7);
define('CSRF_TOKEN_KEY', 'technicaltutor_csrf_token');

date_default_timezone_set('UTC');
