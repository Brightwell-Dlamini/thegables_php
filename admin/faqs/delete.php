<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(ADMIN_URL . '/faqs/index.php', 'Invalid request.', 'error');
}

csrf_verify();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/faqs/index.php', 'Invalid FAQ ID.', 'error');
}

$stmt = $conn->prepare("DELETE FROM faqs WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect(ADMIN_URL . '/faqs/index.php', 'FAQ deleted.', 'success');