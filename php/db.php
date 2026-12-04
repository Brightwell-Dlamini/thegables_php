<?php
$server = "127.0.0.1:3306";
$username = "thegable_root";
$password = "thegable_root";
$dbname = "thegable_gables";

// Create connection
$conn = new mysqli($server, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Load settings helper (safe — lazy-loads values on first setting() call)
require_once __DIR__ . '/settings.php';

// Global output-escape helper — used by nav, footer, and all public pages
if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}