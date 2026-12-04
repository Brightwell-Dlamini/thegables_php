<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

// ---------- Filters ----------
$search         = trim($_GET['search'] ?? '');
$categoryFilter = (int)($_GET['category'] ?? 0);
$page           = max(1, (int)($_GET['page'] ?? 1));
$perPage        = 20;
$offset         = ($page - 1) * $perPage;

$where  = [];
$params = [];
$types  = '';

if ($search !== '') {
    $where[]  = "(tenant_name LIKE ? OR store_number LIKE ? OR email LIKE ?)";
    $like     = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types   .= 'sss';
}

if ($categoryFilter > 0) {
    $where[]  = "category = ?";
    $params[] = (string)$categoryFilter;
    $types   .= 's';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ---------- Count ----------
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM tenants $whereSql");
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total = (int)$stmt->get_result()->fetch_assoc()['c'];
$stmt->close();

$totalPages = max(1, (int)ceil($total / $perPage));

// ---------- Fetch tenants ----------
$sql = "SELECT t.*, c.category_name
        FROM tenants t
        LEFT JOIN categories c ON t.category = c.id
        $whereSql
        ORDER BY t.tenant_name ASC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($params) {
    $paramsWithLimit = array_merge($params, [$perPage, $offset]);
    $typesWithLimit  = $types . 'ii';
    $stmt->bind_param($typesWithLimit, ...$paramsWithLimit);
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$tenants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ---------- Categories for filter ----------
$categories = get_categories($conn);

// ---------- Layout ----------
$pageTitle = 'Tenants';
$activeNav = 'tenants';
require __DIR__ . '/../_layout.php';
?>

<!-- Header with filters + add button -->
<div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

    <form method="GET" class="flex flex-1 flex-col sm:flex-row gap-3 max-w-3xl">
        <div class="relative flex-1">
            <input type="text" name="search" value="<?= e($search) ?>"
                   placeholder="Search by name, store number, or email…"
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>

        <select name="category"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white
                       focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <option value="0">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= $categoryFilter === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"
                class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-lg text-sm font-medium transition">
            Filter
        </button>

        <?php if ($search || $categoryFilter): ?>
            <a href="<?= ADMIN_URL ?>/tenants/index.php"
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition text-center">
                Clear
            </a>
        <?php endif; ?>
    </form>

    <a href="<?= ADMIN_URL ?>/tenants/create.php"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-700 to-emerald-600
              hover:from-green-800 hover:to-emerald-700 text-white rounded-lg text-sm font-semibold
              shadow-sm hover:shadow-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Tenant
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <?php if (empty($tenants)): ?>
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 6H5L3 3zm0 0v18h18V3M9 13a3 3 0 106 0"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                <?= ($search || $categoryFilter) ? 'No tenants match your filters' : 'No tenants yet' ?>
            </h3>
            <p class="text-sm text-gray-500 mb-6">
                <?= ($search || $categoryFilter) ? 'Try different search terms or clear the filters.' : 'Add your first tenant to get started.' ?>
            </p>
            <a href="<?= ADMIN_URL ?>/tenants/create.php"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 hover:bg-green-800
                      text-white rounded-lg text-sm font-semibold transition">
                + Add Tenant
            </a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Store</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Shop</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Contact</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($tenants as $tenant): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <?php
                                    $logo = $tenant['logo'] ?? '';
                                    $hasValidLogo = $logo !== '' && $logo !== 'N/A';
                                    ?>
                                    <?php if ($hasValidLogo): ?>
                                        <img src="/img/logos/<?= e($logo) ?>" alt=""
                                             class="w-12 h-12 rounded-lg object-contain bg-gray-50 p-1 border border-gray-100 flex-shrink-0">
                                    <?php else: ?>
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16v12H4V6z"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 truncate max-w-xs">
                                            <?= e($tenant['tenant_name'] ?: '— unnamed —') ?>
                                        </p>
                                        <?php if (!empty($tenant['email']) && $tenant['email'] !== 'N/A'): ?>
                                            <p class="text-xs text-gray-500 truncate max-w-xs">
                                                <?= e($tenant['email']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                    <?= e($tenant['category_name'] ?: 'Uncategorized') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                                <?= e($tenant['store_number'] ?: '—') ?>
                            </td>
                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                                <?= e($tenant['contact'] ?: '—') ?>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="/directory2.php?search=<?= urlencode($tenant['tenant_name'] ?? '') ?>"
                                   target="_blank"
                                   class="text-xs text-gray-500 hover:text-gray-900 font-medium mr-3">
                                    View
                                </a>
                                <a href="<?= ADMIN_URL ?>/tenants/edit.php?id=<?= (int)$tenant['id'] ?>"
                                   class="text-xs text-blue-600 hover:text-blue-800 font-medium mr-3">
                                    Edit
                                </a>
                                <button type="button"
                                        onclick='confirmDelete(<?= (int)$tenant['id'] ?>, <?= json_encode($tenant['tenant_name'] ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                        class="text-xs text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> total tenants
                </p>
                <div class="flex items-center gap-1">
                    <?php
                    $qsBase = $_GET;
                    unset($qsBase['page']);
                    $qsPrefix = http_build_query($qsBase);
                    $linkPrefix = ADMIN_URL . '/tenants/index.php?' . ($qsPrefix ? $qsPrefix . '&' : '');
                    ?>
                    <?php if ($page > 1): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page - 1)) ?>"
                           class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">
                            ← Prev
                        </a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page + 1)) ?>"
                           class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">
                            Next →
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Hidden delete form -->
<form id="delete-form" method="POST" action="<?= ADMIN_URL ?>/tenants/delete.php" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="delete-id">
</form>

<script>
function confirmDelete(id, name) {
    if (!confirm('Delete "' + (name || 'this tenant') + '"?\n\nThis will also delete the uploaded logo. This cannot be undone.')) {
        return;
    }
    document.getElementById('delete-id').value = id;
    document.getElementById('delete-form').submit();
}
</script>

<?php require __DIR__ . '/../_layout_end.php'; ?>