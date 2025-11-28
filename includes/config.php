<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'book_review_cms');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application configuration
define('SITE_NAME', 'Book Review CMS');
define('SITE_URL', 'http://localhost/book-review-cms');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 6);

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set timezone
date_default_timezone_set('UTC');
?>

