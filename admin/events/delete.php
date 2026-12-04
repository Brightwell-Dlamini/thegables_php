<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(ADMIN_URL . '/events/index.php', 'Invalid request.', 'error');
}

csrf_verify();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/events/index.php', 'Invalid event ID.', 'error');
}

// Fetch to get image
$stmt = $conn->prepare("SELECT image_url, title FROM events WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    redirect(ADMIN_URL . '/events/index.php', 'Event not found.', 'error');
}

delete_event_image($row['image_url']);

$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect(ADMIN_URL . '/events/index.php', 'Event "' . $row['title'] . '" deleted.', 'success');