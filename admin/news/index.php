<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();

// ---------- Delete handler ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);

    $stmt = $conn->prepare("SELECT thumbnail FROM news WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        require_once __DIR__ . '/_helpers.php';
        delete_news_thumbnail($row['thumbnail']);
        $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        redirect(ADMIN_URL . '/news/index.php', 'Article deleted.', 'success');
    } else {
        redirect(ADMIN_URL . '/news/index.php', 'Article not found.', 'error');
    }
}

// ---------- Filters ----------
$search  = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset  = ($page - 1) * $perPage;

$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = "(title LIKE ? OR excerpt LIKE ? OR content LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}

if (in_array($statusFilter, ['draft', 'published', 'archived'])) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ---------- Count ----------
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM news $whereSql");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = (int)$stmt->get_result()->fetch_assoc()['c'];
$stmt->close();

$totalPages = max(1, (int)ceil($total / $perPage));

// ---------- Fetch ----------
$sql = "SELECT * FROM news $whereSql ORDER BY COALESCE(published_at, created_at) DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types . 'ii', ...array_merge($params, [$perPage, $offset]));
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'News';
$activeNav = 'news';
require __DIR__ . '/../_layout.php';
?>

<div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <form method="GET" class="flex flex-1 flex-col sm:flex-row gap-3 max-w-2xl">
        <div class="relative flex-1">
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search articles…"
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        <select name="status"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white
                       focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <option value="">All statuses</option>
            <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
            <option value="draft"     <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
            <option value="archived"  <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Archived</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-lg text-sm font-medium transition">
            Filter
        </button>
        <?php if ($search || $statusFilter): ?>
            <a href="<?= ADMIN_URL ?>/news/index.php"
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition text-center">
                Clear
            </a>
        <?php endif; ?>
    </form>

    <a href="<?= ADMIN_URL ?>/news/create.php"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-700 to-emerald-600
              hover:from-green-800 hover:to-emerald-700 text-white rounded-lg text-sm font-semibold
              shadow-sm hover:shadow-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Article
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <?php if (empty($articles)): ?>
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                <?= ($search || $statusFilter) ? 'No articles match your filters' : 'No news articles yet' ?>
            </h3>
            <p class="text-sm text-gray-500 mb-6">
                <?= ($search || $statusFilter) ? 'Try different search terms or clear the filters.' : 'Publish your first news article to display on the homepage.' ?>
            </p>
            <a href="<?= ADMIN_URL ?>/news/create.php"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 hover:bg-green-800
                      text-white rounded-lg text-sm font-semibold transition">
                + Create Article
            </a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Article</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Published</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($articles as $article): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <?php if (!empty($article['thumbnail'])): ?>
                                        <img src="<?= e($article['thumbnail']) ?>" alt=""
                                             class="w-12 h-12 rounded-lg object-cover flex-shrink-0 bg-gray-100">
                                    <?php else: ?>
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16v12H4V6z"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 truncate max-w-xs">
                                            <?= e($article['title']) ?>
                                            <?php if ($article['is_featured']): ?>
                                                <span class="ml-1 inline-flex items-center text-amber-500" title="Featured">★</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-xs text-gray-500 truncate max-w-xs"><?= e($article['slug']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                    <?= e($article['category'] ?: 'General') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap text-xs">
                                <?= !empty($article['published_at']) ? e(date('M j, Y', strtotime($article['published_at']))) : '—' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusStyles = [
                                    'published' => 'bg-green-100 text-green-800',
                                    'draft'     => 'bg-gray-100 text-gray-700',
                                    'archived'  => 'bg-amber-100 text-amber-800',
                                ];
                                ?>
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium
                                             <?= $statusStyles[$article['status']] ?? $statusStyles['draft'] ?>">
                                    <?= e(ucfirst($article['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="<?= ADMIN_URL ?>/news/edit.php?id=<?= (int)$article['id'] ?>"
                                   class="text-xs text-blue-600 hover:text-blue-800 font-medium mr-3">
                                    Edit
                                </a>
                                <button type="button"
                                        onclick="confirmDelete(<?= (int)$article['id'] ?>, <?= json_encode($article['title']) ?>)"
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
                <p class="text-sm text-gray-500">Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> total</p>
                <div class="flex items-center gap-1">
                    <?php
                    $qsBase = $_GET; unset($qsBase['page']);
                    $qsPrefix = http_build_query($qsBase);
                    $linkPrefix = ADMIN_URL . '/news/index.php?' . ($qsPrefix ? $qsPrefix . '&' : '');
                    ?>
                    <?php if ($page > 1): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page - 1)) ?>"
                           class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">← Prev</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e($linkPrefix . 'page=' . ($page + 1)) ?>"
                           class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">Next →</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<form id="delete-form" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete-id">
</form>

<script>
function confirmDelete(id, title) {
    if (!confirm('Delete "' + title + '"?\n\nThis cannot be undone.')) return;
    document.getElementById('delete-id').value = id;
    document.getElementById('delete-form').submit();
}
</script>

<?php require __DIR__ . '/../_layout_end.php'; ?>