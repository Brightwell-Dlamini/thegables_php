<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();

// ---------- Handle status update ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);

    $status = $_POST['status'] ?? 'pending';
    if (!in_array($status, ['pending','approved','rejected','archived'])) $status = 'pending';

    $received_by      = trim($_POST['received_by'] ?? '');
    $date_received    = trim($_POST['date_received'] ?? '') ?: null;
    $approved         = isset($_POST['approved']) ? 1 : 0;
    $stall_number     = trim($_POST['stall_number'] ?? '');
    $gazebo_allocated = isset($_POST['gazebo_allocated']) ? 1 : 0;
    $admin_comments   = trim($_POST['admin_comments'] ?? '');
    $management_sig   = trim($_POST['management_signature'] ?? '');

    $stmt = $conn->prepare("
        UPDATE stall_applications SET
            status = ?, received_by = ?, date_received = ?, approved = ?,
            stall_number = ?, gazebo_allocated = ?, admin_comments = ?, management_signature = ?
        WHERE id = ?
    ");
    $stmt->bind_param('sssissisi', $status, $received_by, $date_received, $approved,
                                   $stall_number, $gazebo_allocated, $admin_comments, $management_sig, $id);
    $stmt->execute();
    $stmt->close();
    redirect(ADMIN_URL . '/stalls/index.php', 'Application updated.', 'success');
}

// ---------- Handle delete ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM stall_applications WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    redirect(ADMIN_URL . '/stalls/index.php', 'Application deleted.', 'success');
}

// ---------- Filters ----------
$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
$types = '';

if (in_array($statusFilter, ['pending','approved','rejected','archived'])) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

if ($search !== '') {
    $where[] = "(business_name LIKE ? OR contact_person LIKE ? OR email LIKE ? OR mobile_number LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'ssss';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM stall_applications $whereSql");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = (int)$stmt->get_result()->fetch_assoc()['c'];
$stmt->close();
$totalPages = max(1, (int)ceil($total / $perPage));

// Fetch
$sql = "SELECT * FROM stall_applications $whereSql ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types . 'ii', ...array_merge($params, [$perPage, $offset]));
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Counts for tab badges
$counts = ['all'=>0,'pending'=>0,'approved'=>0,'rejected'=>0,'archived'=>0];
$cRes = $conn->query("SELECT status, COUNT(*) AS c FROM stall_applications GROUP BY status");
if ($cRes) {
    while ($r = $cRes->fetch_assoc()) { $counts[$r['status']] = (int)$r['c']; $counts['all'] += (int)$r['c']; }
}

$pageTitle = 'Stall Applications';
$activeNav = 'stalls';
require __DIR__ . '/../_layout.php';
?>

<div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <form method="GET" class="flex flex-1 flex-col sm:flex-row gap-3 max-w-2xl">
        <div class="relative flex-1">
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search by name, email, or phone…"
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-lg text-sm font-medium transition">Search</button>
        <?php if ($search || $statusFilter): ?>
            <a href="<?= ADMIN_URL ?>/stalls/index.php" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition text-center">Clear</a>
        <?php endif; ?>
    </form>
</div>

<!-- Status tabs -->
<div class="mb-6 border-b border-gray-200">
    <nav class="flex flex-wrap gap-1 -mb-px">
        <?php
        $tabs = [
            ''           => ['label' => 'All',      'count' => $counts['all']],
            'pending'    => ['label' => 'Pending',  'count' => $counts['pending']],
            'approved'   => ['label' => 'Approved', 'count' => $counts['approved']],
            'rejected'   => ['label' => 'Rejected', 'count' => $counts['rejected']],
            'archived'   => ['label' => 'Archived', 'count' => $counts['archived']],
        ];
        foreach ($tabs as $key => $tab):
            $isActive = ($statusFilter === $key);
            $url = ADMIN_URL . '/stalls/index.php' . ($key ? '?status=' . $key : '');
        ?>
            <a href="<?= e($url) ?>"
               class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors flex items-center gap-2
                      <?= $isActive ? 'border-green-600 text-green-700' : 'border-transparent text-gray-500 hover:text-gray-900 hover:border-gray-300' ?>">
                <?= e($tab['label']) ?>
                <span class="px-1.5 py-0.5 rounded-full text-xs <?= $isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                    <?= (int)$tab['count'] ?>
                </span>
            </a>
        <?php endforeach; ?>
    </nav>
</div>

<!-- Applications list -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <?php if (empty($applications)): ?>
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                <?= ($search || $statusFilter) ? 'No applications match your filters' : 'No applications yet' ?>
            </h3>
            <p class="text-sm text-gray-500">
                <?= ($search || $statusFilter) ? 'Try different search terms or clear the filters.' : 'Applications submitted via /stall.php will appear here.' ?>
            </p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($applications as $app): ?>
                <?php
                $statusStyles = [
                    'pending'  => 'bg-amber-100 text-amber-800',
                    'approved' => 'bg-green-100 text-green-800',
                    'rejected' => 'bg-red-100 text-red-800',
                    'archived' => 'bg-gray-100 text-gray-700',
                ];
                ?>
                <div class="p-5 hover:bg-gray-50 transition">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 flex-wrap">
                                <h3 class="text-base font-semibold text-gray-900"><?= e($app['business_name']) ?></h3>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?= $statusStyles[$app['status']] ?? $statusStyles['pending'] ?>">
                                    <?= ucfirst($app['status']) ?>
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                <?= e($app['contact_person']) ?> &middot;
                                <a href="mailto:<?= e($app['email']) ?>" class="text-green-700 hover:underline"><?= e($app['email']) ?></a> &middot;
                                <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$app['mobile_number'])) ?>" class="text-gray-700"><?= e($app['mobile_number']) ?></a>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Applied <?= e(date('M j, Y g:i A', strtotime($app['created_at']))) ?>
                                &middot; Trading: <?= e(date('M j, Y', strtotime($app['date_from']))) ?> → <?= e(date('M j, Y', strtotime($app['date_to']))) ?>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="<?= ADMIN_URL ?>/stalls/view.php?id=<?= (int)$app['id'] ?>"
                               class="px-3 py-1.5 text-xs bg-gray-900 text-white hover:bg-gray-800 rounded font-medium transition">
                                View Details
                            </a>
                            <button type="button"
                                    onclick="confirmDelete(<?= (int)$app['id'] ?>, <?= htmlspecialchars(json_encode($app['business_name']), ENT_QUOTES) ?>)"
                                    class="px-3 py-1.5 text-xs text-red-600 hover:text-red-800 hover:bg-red-50 rounded font-medium transition">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> total</p>
                <div class="flex items-center gap-1">
                    <?php
                    $qsBase = $_GET; unset($qsBase['page']);
                    $qsPrefix = http_build_query($qsBase);
                    $linkPrefix = ADMIN_URL . '/stalls/index.php?' . ($qsPrefix ? $qsPrefix . '&' : '');
                    ?>
                    <?php if ($page > 1): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page - 1)) ?>" class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">← Prev</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page + 1)) ?>" class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">Next →</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" id="global-csrf">

<script>
async function confirmDelete(id, name) {
    if (!confirm('Delete application for "' + name + '"? This cannot be undone.')) return;

    var token = document.getElementById('global-csrf').value;
    var body = 'action=delete&id=' + encodeURIComponent(id) + '&csrf_token=' + encodeURIComponent(token);

    try {
        await fetch(window.location.pathname, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            credentials: 'same-origin',
            body: body
        });
        window.location.reload();
    } catch (err) {
        console.error(err);
        alert('Delete failed. Please try again.');
    }
}
</script>

<?php require __DIR__ . '/../_layout_end.php'; ?>