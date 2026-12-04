<?php
require_once __DIR__ . '/php/db.php';

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

include_once('./include/head.php');
?>

<body>
<?php include_once('./include/nav.php'); ?>

<style>
.banner {
    height: 40vh;
    background-image: url('./img/thegables-entrance.jpg');
    width: 100%;
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    position: relative;
}

.banner h2 {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #f5f5f5;
    padding: 20px 40px;
    font-size: 24px;
    text-transform: uppercase;
    box-shadow: 0 10px 30px rgba(0,0,0,.5);
}

select option {
    background-color: #ffffff;
    color: #111827;
}
.dark select option {
    background-color: #1f2937;
    color: #f3f4f6;
}

/* ============================================================
   A–Z FILTER — Minimal Text Strip
   ============================================================ */
.az-strip {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 0;
    font-family: "Roboto", ui-sans-serif, system-ui, sans-serif;
}

.az-strip__item {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.6rem 0.9rem;
    font-size: 1.125rem;
    font-weight: 500;
    letter-spacing: 0.04em;
    color: #6b7280;
    text-decoration: none;
    transition: color 0.2s ease;
    line-height: 1;
}
.az-strip__item:hover {
    color: #15803d;
}
.dark .az-strip__item {
    color: #9ca3af;
}
.dark .az-strip__item:hover {
    color: #4ade80;
}

.az-strip__item:not(:last-child)::after {
    content: "·";
    position: absolute;
    right: -0.3rem;
    top: 50%;
    transform: translateY(-50%);
    color: #d1d5db;
    font-weight: 400;
    font-size: 1.1rem;
    pointer-events: none;
}
.dark .az-strip__item:not(:last-child)::after {
    color: #374151;
}

.az-strip__all {
    padding-right: 1.15rem;
    gap: 0.45rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.az-strip__all svg {
    width: 1rem;
    height: 1rem;
    flex-shrink: 0;
}
.az-strip__all:not(:last-child)::after {
    content: "";
    display: block;
    position: absolute;
    right: 0;
    top: 20%;
    bottom: 20%;
    width: 1px;
    background: #e5e7eb;
    transform: none;
    color: transparent;
}
.dark .az-strip__all:not(:last-child)::after {
    background: #374151;
}

.az-strip__item--active {
    color: #15803d !important;
    font-weight: 700;
    text-decoration: none;
}
.az-strip__item--active::before {
    content: "";
    position: absolute;
    left: 0.9rem;
    right: 0.9rem;
    bottom: 0.2rem;
    height: 2px;
    background: currentColor;
    border-radius: 2px;
    opacity: 0.85;
}
.az-strip__item--active.az-strip__all::before {
    left: 0;
    right: 1rem;
}
.dark .az-strip__item--active {
    color: #4ade80 !important;
}

.az-strip__item--empty {
    opacity: 0.35;
    pointer-events: none;
    color: #9ca3af;
}
.dark .az-strip__item--empty {
    color: #4b5563;
    opacity: 0.4;
}

.az-meta {
    text-align: center;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 1rem;
}
.az-meta__highlight {
    color: #15803d;
}
.dark .az-meta {
    color: #6b7280;
}
.dark .az-meta__highlight {
    color: #4ade80;
}

.az-wrap {
    max-width: 56rem;
    margin: 0 auto;
    padding: 1.25rem 0;
    border-top: 1px solid #e5e7eb;
    border-bottom: 1px solid #e5e7eb;
}
.dark .az-wrap {
    border-color: #1f2937;
}
</style>

<!-- Banner -->
<div class="banner">
    <h2>The Gables Stores</h2>
</div>

<?php
// ---------- Determine active filters ----------
$activeLetter     = isset($_GET['letter']) ? strtolower(trim($_GET['letter'])) : null;
$activeCategoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Validate letter — only allow a–z
if ($activeLetter !== null && !preg_match('/^[a-z]$/', $activeLetter)) {
    $activeLetter = null;
}

// ---------- Fetch all categories ----------
$allCategories = [];
$catResult = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name ASC");
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $allCategories[] = $row;
    }
}

// ---------- Fetch all tenants ----------
$allTenants = [];
$result = $conn->query("SELECT * FROM tenants WHERE tenant_name != '' ORDER BY tenant_name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $allTenants[] = $row;
    }
}

// ---------- Filter tenants ----------
$filtered = $allTenants;

// Filter by letter
if ($activeLetter !== null) {
    $filtered = array_filter($filtered, function($item) use ($activeLetter) {
        return strtolower(substr($item['tenant_name'] ?? '', 0, 1)) === $activeLetter;
    });
}

// Filter by category
if ($activeCategoryId > 0) {
    $filtered = array_filter($filtered, function($item) use ($activeCategoryId) {
        return (int)($item['category'] ?? 0) === $activeCategoryId;
    });
}

// ---------- Count stores per letter (from filtered set) ----------
$letterCounts = [];
foreach ($allTenants as $item) {
    $first = strtolower(substr($item['tenant_name'] ?? '', 0, 1));
    if ($first >= 'a' && $first <= 'z') {
        $letterCounts[$first] = ($letterCounts[$first] ?? 0) + 1;
    }
}

// ---------- Build URL helper for filter links ----------
function filter_url($letter = null, $category = 0) {
    $params = [];
    if ($letter !== null && $letter !== '') $params['letter'] = $letter;
    if ($category > 0) $params['category'] = $category;
    return './directory2.php' . ($params ? '?' . http_build_query($params) : '');
}

// ---------- Get active category name ----------
$activeCategoryName = '';
if ($activeCategoryId > 0) {
    foreach ($allCategories as $cat) {
        if ((int)$cat['id'] === $activeCategoryId) {
            $activeCategoryName = $cat['category_name'];
            break;
        }
    }
}
?>

<main class="max-w-7xl mx-auto p-4">

    <!-- Filters -->
    <div class="flex flex-col items-center justify-center mt-10 gap-6 mb-10">

        <!-- Category filter -->
        <form method="GET" action="./directory2.php" class="w-full max-w-md">
            <!-- Preserve letter if one is active -->
            <?php if ($activeLetter !== null): ?>
                <input type="hidden" name="letter" value="<?= e($activeLetter) ?>">
            <?php endif; ?>

            <div class="flex flex-col sm:flex-row items-center gap-3">
                <label for="category-filter" class="text-gray-900 dark:text-gray-100 font-medium whitespace-nowrap">
                    Filter by category:
                </label>
                <select name="category" id="category-filter"
                        onchange="this.form.submit()"
                        class="w-full rounded-md px-5 py-2
                               bg-white text-gray-900 border border-gray-300
                               dark:bg-gray-800 dark:text-gray-100 dark:border-gray-600
                               focus:ring-2 focus:ring-green-500 focus:border-green-500
                               dark:focus:ring-green-500 dark:focus:border-green-500
                               transition-colors">
                    <option value="0">All categories</option>
                    <?php foreach ($allCategories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $activeCategoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <!-- Active filters indicator -->
        <?php if ($activeLetter !== null || $activeCategoryId > 0): ?>
            <div class="flex flex-wrap items-center justify-center gap-2 text-sm">
                <span class="text-gray-500 dark:text-gray-400">Active filters:</span>
                <?php if ($activeCategoryId > 0): ?>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-50 text-green-700 dark:bg-green-900/40 dark:text-green-400 font-medium">
                        <?= e($activeCategoryName) ?>
                        <a href="<?= e(filter_url($activeLetter, 0)) ?>" class="ml-1 text-green-600 hover:text-green-800 dark:text-green-500 dark:hover:text-green-300" aria-label="Clear category filter">×</a>
                    </span>
                <?php endif; ?>
                <?php if ($activeLetter !== null): ?>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-50 text-green-700 dark:bg-green-900/40 dark:text-green-400 font-medium">
                        Starts with "<?= strtoupper(e($activeLetter)) ?>"
                        <a href="<?= e(filter_url(null, $activeCategoryId)) ?>" class="ml-1 text-green-600 hover:text-green-800 dark:text-green-500 dark:hover:text-green-300" aria-label="Clear letter filter">×</a>
                    </span>
                <?php endif; ?>
                <a href="./directory2.php" class="text-xs text-red-600 dark:text-red-400 hover:underline font-medium">
                    Clear all
                </a>
            </div>
        <?php endif; ?>

        <!-- Alphabet filter -->
        <div class="w-full">

            <p class="az-meta">
                Showing <span class="az-meta__highlight"><?= count($filtered) ?></span>
                of <span class="az-meta__highlight"><?= count($allTenants) ?></span> stores
            </p>

            <div class="az-wrap">
                <nav class="az-strip" aria-label="Filter stores alphabetically">

                    <!-- ALL -->
                    <a href="<?= e(filter_url(null, $activeCategoryId)) ?>"
                       class="az-strip__item az-strip__all <?= $activeLetter === null ? 'az-strip__item--active' : '' ?>"
                       aria-current="<?= $activeLetter === null ? 'page' : 'false' ?>">
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                        </svg>
                        All
                    </a>

                    <!-- A–Z -->
                    <?php for ($i = 97; $i <= 122; $i++): ?>
                        <?php
                        $letter = chr($i);
                        $count = $letterCounts[$letter] ?? 0;
                        $isEmpty = $count === 0;
                        $isActive = $activeLetter === $letter;
                        $classes = 'az-strip__item';
                        if ($isEmpty) $classes .= ' az-strip__item--empty';
                        if ($isActive) $classes .= ' az-strip__item--active';
                        ?>
                        <a href="<?= $isEmpty ? '#' : e(filter_url($letter, $activeCategoryId)) ?>"
                           class="<?= $classes ?>"
                           <?= $isEmpty ? 'aria-disabled="true" tabindex="-1"' : '' ?>
                           aria-current="<?= $isActive ? 'page' : 'false' ?>">
                            <?= strtoupper($letter) ?>
                        </a>
                    <?php endfor; ?>

                </nav>
            </div>
        </div>
    </div>

    <!-- Empty state -->
    <?php if (empty($filtered)): ?>
        <div class="text-center py-20">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">No stores found</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-4">
                No stores match your current filters.
            </p>
            <a href="./directory2.php"
               class="inline-flex items-center gap-2 px-5 py-2 rounded-full
                      bg-green-700 hover:bg-green-800 text-white font-semibold text-sm
                      transition-colors">
                Clear all filters
            </a>
        </div>
    <?php else: ?>

        <!-- Store Grid -->
        <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

            <?php foreach ($filtered as $store): ?>
                <li class="flex flex-col border shadow-lg rounded-md p-4 space-y-3
                           bg-white dark:bg-gray-800 dark:border-gray-700">

                    <span class="uppercase font-bold text-lg text-gray-900 dark:text-gray-100">
                        <?= e($store["tenant_name"]) ?>
                    </span>

                    <img
                        src="<?= e('img/logos/' . $store["logo"]) ?>"
                        alt="Store Logo"
                        class="w-full h-40 object-cover rounded-lg"
                        onerror="this.onerror=null; this.src='img/placeholder.png';"
                    >

                    <div class="flex gap-2">
                        <span class="w-full p-1 shadow rounded font-semibold
                                     bg-white text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            Shop: <?= e($store["store_number"]) ?>
                        </span>
                        <span class="w-full p-1 shadow rounded font-semibold
                                     bg-white text-gray-900
                                     dark:bg-gray-700 dark:text-gray-100">
                            Tel: <?= e($store["contact"]) ?>
                        </span>
                    </div>

                    <span class="p-1 shadow rounded text-sm text-center
                                 bg-white text-gray-900
                                 dark:bg-gray-700 dark:text-gray-100">
                        Email:
                        <a class="text-green-700 dark:text-green-400 italic"
                           href="mailto:<?= e($store["email"]) ?>">
                            <?= e($store["email"]) ?>
                        </a>
                    </span>

                </li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>

</main>

<?php include_once('./include/footer.php'); ?>
</body>
</html>