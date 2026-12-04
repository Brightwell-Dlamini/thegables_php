<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(ADMIN_URL . '/team/index.php', 'Invalid request.', 'error');
}

csrf_verify();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/team/index.php', 'Invalid member ID.', 'error');
}

$stmt = $conn->prepare("SELECT photo, name FROM team_members WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    redirect(ADMIN_URL . '/team/index.php', 'Member not found.', 'error');
}

delete_team_photo($row['photo']);

$stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect(ADMIN_URL . '/team/index.php', 'Member "' . $row['name'] . '" deleted.', 'success');