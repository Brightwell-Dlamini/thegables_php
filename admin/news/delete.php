<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(ADMIN_URL . '/news/index.php', 'Invalid request.', 'error');
}

csrf_verify();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/news/index.php', 'Invalid article ID.', 'error');
}

$stmt = $conn->prepare("SELECT thumbnail, title FROM news WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    redirect(ADMIN_URL . '/news/index.php', 'Article not found.', 'error');
}

delete_news_thumbnail($row['thumbnail']);

$stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect(ADMIN_URL . '/news/index.php', 'Article "' . $row['title'] . '" deleted.', 'success');