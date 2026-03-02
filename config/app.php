<?php
/**
 * CEEL MACAAN - Application Configuration
 */

defined('CEEL_MACAAN') or die('Direct access not permitted');

// Base paths (app.php is in config/)
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/ceel_macaan');

// Session
define('SESSION_NAME', 'CEEL_MACAAN_SESSION');
define('SESSION_LIFETIME', 1800); // 30 minutes
define('SESSION_PATH', '/');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 10);
