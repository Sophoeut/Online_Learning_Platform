<?php
/**
 * Application Configuration
 */

// Load environment variables
$dotenv = parse_ini_file(__DIR__ . '/../.env');

// Application settings
define('APP_NAME', $dotenv['APP_NAME'] ?? 'E-Learning System');
define('APP_URL', $dotenv['APP_URL'] ?? 'http://localhost');
define('APP_ENV', $dotenv['APP_ENV'] ?? 'development');
define('APP_DEBUG', filter_var($dotenv['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN));

// Security settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('CSRF_TOKEN_LIFETIME', 1800); // 30 minutes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Upload settings
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');

// Pagination settings
define('ITEMS_PER_PAGE', 10);

// Email settings (if needed for notifications)
define('MAIL_HOST', $dotenv['MAIL_HOST'] ?? '');
define('MAIL_PORT', $dotenv['MAIL_PORT'] ?? 587);
define('MAIL_USERNAME', $dotenv['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $dotenv['MAIL_PASSWORD'] ?? '');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}