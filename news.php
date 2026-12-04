<?php
require_once __DIR__ . '/php/db.php';

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Count
$total = (int)$conn->query("SELECT COUNT(*) AS c FROM news WHERE status = 'published'")->fetch_assoc()['c'];
$totalPages = max(1, (int)ceil($total / $perPage));

// Fetch
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, content, thumbnail, category, published_at, is_featured
    FROM news
    WHERE status = 'published'
    ORDER BY published_at DESC, id DESC
    LIMIT ? OFFSET ?
");
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<?php include_once('./include/head.php'); ?>
<title>News — The Gables Shopping Centre</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="" name="keywords">
<meta content="" name="description">
</head>

<?php include_once('./include/nav.php'); ?>

<style>
    .banner {
        position: relative;
        height: 900px;
        background-image: url('./img/thegables-entrance.jpg');
        min-width: 100vw;
        max-height: 40vh;
        margin: 0;
        padding: 0;
        font-family: sans-serif;
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
    }
    h2 {
        position: absolute;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #f5f5f5;
        padding: 30px 60px;
        font-size: 30px;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .5);
        overflow: hidden;
    }
    h2:before {
        content: '';
        position: absolute;
        top: 2px; left: 2px; bottom: 2px;
        width: 50%;
        background: rgba(255, 255, 255, 0.05);
    }
</style>

<div class="banner relative">
    <h2 class="banner__header absolute top-1/2">
        <span></span><span></span><span></span><span></span>News
    </h2>
</div>

<main class="max-w-7xl mx-auto px-4 py-16">

    <div class="text-center mb-12">
        <span class="inline-block text-xs font-bold tracking-[0.25em] text-green-700 dark:text-green-400 uppercase mb-3">
            Stay Updated
        </span>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
            News from The Gables
        </h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Announcements, updates, community stories, and everything happening at the centre.
        </p>
    </div>

    <?php if (empty($articles)): ?>
        <div class="text-center py-20">
            <p class="text-gray-500 dark:text-gray-400">No news articles published yet. Check back soon.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <?php foreach ($articles as $article): ?>
                <?php
                $publishedTs = !empty($article['published_at']) ? strtotime($article['published_at']) : time();
                $dateStr = date('M j, Y', $publishedTs);
                $excerpt = $article['excerpt'] ?: mb_substr(strip_tags($article['content']), 0, 140) . '…';
                ?>
                <article class="group flex flex-col bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <?php if (!empty($article['thumbnail'])): ?>
                        <a href="news-detail.php?slug=<?= e(urlencode($article['slug'])) ?>" class="block overflow-hidden aspect-[16/10] bg-gray-100 dark:bg-gray-700">
                            <img src="<?= e($article['thumbnail']) ?>" alt="<?= e($article['title']) ?>"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </a>
                    <?php else: ?>
                        <div class="aspect-[16/10] bg-gradient-to-br from-green-100 via-green-50 to-emerald-50 dark:from-green-900/30 dark:via-gray-800 dark:to-emerald-900/30 flex items-center justify-center">
                            <svg class="w-12 h-12 text-green-600/40 dark:text-green-400/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                    <div class="flex flex-col flex-1 p-6">
                        <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400 mb-3">
                            <?php if (!empty($article['category'])): ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full bg-green-50 text-green-700 dark:bg-green-900/40 dark:text-green-400 font-semibold uppercase tracking-wider text-[10px]">
                                    <?= e($article['category']) ?>
                                </span>
                            <?php endif; ?>
                            <span><?= e($dateStr) ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white leading-snug mb-2 line-clamp-2">
                            <a href="news-detail.php?slug=<?= e(urlencode($article['slug'])) ?>" class="hover:text-green-700 dark:hover:text-green-400 transition-colors">
                                <?= e($article['title']) ?>
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-4 line-clamp-3 flex-1">
                            <?= e($excerpt) ?>
                        </p>
                        <a href="news-detail.php?slug=<?= e(urlencode($article['slug'])) ?>"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold text-green-700 dark:text-green-400 hover:gap-2.5 transition-all">
                            Read more
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="flex items-center justify-center gap-2 mt-12">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>" class="px-4 py-2 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">← Prev</a>
                <?php endif; ?>
                <span class="px-4 py-2 text-sm text-gray-500">Page <?= $page ?> of <?= $totalPages ?></span>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>" class="px-4 py-2 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">Next →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</main>

<?php include 'include/footer.php'; ?>
</html>