<?php
/**
 * Bootstrap — loaded by every admin page
 * - Loads config
 * - Starts session
 * - Connects to DB
 * - Sets timezone
 * - Provides helper functions
 */

// Show errors in development only
error_reporting(E_ALL);
ini_set('display_errors', '0');     // set to '1' temporarily if debugging

// Load config
$dbConfig  = require __DIR__ . '/database.php';
$appConfig = require __DIR__ . '/app.php';

// Timezone
date_default_timezone_set($appConfig['timezone']);

// Session hardening
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS'])) {
    ini_set('session.cookie_secure', '1');
}
session_name($appConfig['session_name']);
session_start();

// Database connection (MySQLi, prepared-statement friendly)
$conn = new mysqli(
    $dbConfig['host'],
    $dbConfig['username'],
    $dbConfig['password'],
    $dbConfig['database'],
    $dbConfig['port']
);

if ($conn->connect_error) {
    error_log('DB connection failed: ' . $conn->connect_error);
    http_response_code(500);
    die('A system error occurred. Please try again later.');
}
$conn->set_charset($dbConfig['charset']);

// Helper: escape output (same as your existing safe_output)
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Helper: check if logged in
function admin_require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/login.php');
        exit;
    }

    // Idle timeout
    global $appConfig;
    if (isset($_SESSION['last_activity']) &&
        (time() - $_SESSION['last_activity'] > $appConfig['session_lifetime'])) {
        session_destroy();
        header('Location: /admin/login.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// Helper: CSRF token
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify($token) {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token ?? '')) {
        http_response_code(403);
        die('CSRF verification failed.');
    }
}

// Helper: flash messages
function flash_set($key, $message, $type = 'info') {
    $_SESSION['flash'][$key] = ['message' => $message, 'type' => $type];
}

function flash_get($key) {
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}