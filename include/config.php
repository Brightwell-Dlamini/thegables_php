<?php
// Define constants
define('DEBUG_MODE', false);

// Database configuration
define('DB_HOST', 'localhost');
// Add other database credentials as needed

// Application paths
define('BASE_PATH', dirname(__DIR__));
define('INCLUDES_PATH', BASE_PATH . '/include');
define('LOGS_PATH', BASE_PATH . '/logs');

// Error reporting settings
error_reporting(E_ALL);
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', LOGS_PATH . '/error_log.txt');

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1);

// Load error handler
require_once(INCLUDES_PATH . '/error_handler.php');
