<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(ADMIN_URL . '/tenants/index.php', 'Invalid request.', 'error');
}

csrf_verify();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/tenants/index.php', 'Invalid tenant ID.', 'error');
}

$stmt = $conn->prepare("SELECT logo, tenant_name FROM tenants WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    redirect(ADMIN_URL . '/tenants/index.php', 'Tenant not found.', 'error');
}

delete_tenant_logo($row['logo']);

$stmt = $conn->prepare("DELETE FROM tenants WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

redirect(ADMIN_URL . '/tenants/index.php', 'Tenant "' . $row['tenant_name'] . '" deleted.', 'success');