<?php
/**
 * Admin bootstrap — every admin page requires this.
 * Loads DB connection, session, helpers.
 * Does NOT touch public site files.
 */

// --- Error handling (dev-friendly, but no output) ---
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../php_errors.log');

// --- Load the existing DB connection ---
require_once __DIR__ . '/../php/db.php';

// --- Session hardening ---
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
if (session_status() === PHP_SESSION_NONE) {
    session_name('gables_admin');
    session_start();
}

// --- Timezone ---
date_default_timezone_set('Africa/Mbabane');

// --- Constants ---
define('ADMIN_URL', '/admin');
define('SESSION_LIFETIME', 3600);       // 1 hour
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('UPLOAD_URL', '/uploads');

// --- Helper: escape output (guarded — db.php may already have defined it) ---
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// --- Helper: enforce login ---
function admin_require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
    if (isset($_SESSION['last_activity']) &&
        (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_destroy();
        header('Location: ' . ADMIN_URL . '/login.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// --- Helper: CSRF ---
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify($token = null) {
    $token = $token ?? ($_POST['csrf_token'] ?? '');
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('CSRF verification failed.');
    }
}

// --- Helper: flash messages ---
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

// --- Helper: redirect with flash ---
function redirect($url, $flash = null, $type = 'info') {
    if ($flash) {
        flash_set('main', $flash, $type);
    }
    header('Location: ' . $url);
    exit;
}

// --- Helper: render flash as HTML banner ---
function render_flash() {
    $flash = flash_get('main');
    if (!$flash) return '';

    $colors = [
        'success' => 'bg-green-50 text-green-800 border-green-200',
        'error'   => 'bg-red-50 text-red-800 border-red-200',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
        'info'    => 'bg-blue-50 text-blue-800 border-blue-200',
    ];
    $cls = $colors[$flash['type']] ?? $colors['info'];

    return '<div class="mb-6 px-4 py-3 rounded-lg border ' . $cls . '">'
         . e($flash['message'])
         . '</div>';
}

// --- Helper: current admin user ---
function current_admin() {
    if (empty($_SESSION['admin_id'])) return null;
    return [
        'id'       => $_SESSION['admin_id'],
        'username' => $_SESSION['admin_username'] ?? '',
        'name'     => $_SESSION['admin_name'] ?? '',
        'role'     => $_SESSION['admin_role'] ?? 'editor',
    ];
}