<?php
require_once __DIR__ . '/_bootstrap.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . '/login.php');
} else {
    header('Location: ' . ADMIN_URL . '/dashboard.php');
}
exit;