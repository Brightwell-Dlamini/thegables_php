<?php
require_once __DIR__ . '/php/db.php';

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: /news.php');
    exit;
}

$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, content, thumbnail, category, published_at, is_featured
    FROM news
    WHERE slug = ? AND status = 'published'
    LIMIT 1
");
$stmt->bind_param('s', $slug);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$article) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Article Not Found — The Gables</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
        <div class="text-center max-w-md">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Article not found</h1>
            <p class="text-gray-500 mb-6">This article may have been removed.</p>
            <a href="/news.php" class="inline-block px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg">View all news</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Related articles
$related = [];
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, thumbnail, published_at
    FROM news
    WHERE status = 'published' AND id != ?
    ORDER BY published_at DESC
    LIMIT 3
");
$stmt->bind_param('i', $article['id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $related[] = $row;
}
$stmt->close();

$publishedTs = !empty($article['published_at']) ? strtotime($article['published_at']) : time();
$dateStr = date('F j, Y', $publishedTs);

$shareUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'www.thegables.co.sz') . '/news-detail.php?slug=' . urlencode($article['slug']);
$shareTitle = rawurlencode($article['title']);
?>
<?php include_once('./include/head.php'); ?>
<title><?= e($article['title']) ?> — The Gables</title>
<meta name="description" content="<?= e($article['excerpt'] ?: mb_substr($article['content'], 0, 155)) ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta property="og:title" content="<?= e($article['title']) ?>">
<meta property="og:description" content="<?= e($article['excerpt'] ?: mb_substr($article['content'], 0, 155)) ?>">
<meta property="og:type" content="article">
<meta property="og:url" content="<?= e($shareUrl) ?>">
<?php if (!empty($article['thumbnail'])): ?>
<meta property="og:image" content="<?= e($article['thumbnail']) ?>">
<?php endif; ?>
</head>

<?php include_once('./include/nav.php'); ?>

<style>
    .detail-hero {
        position: relative;
        height: 60vh;
        min-height: 400px;
        max-height: 600px;
        background-image: url('<?= !empty($article['thumbnail']) ? e($article['thumbnail']) : './img/thegables-entrance.jpg' ?>');
        background-size: cover;
        background-position: center;
    }
    .detail-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.65) 100%);
    }
    .detail-hero__content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        align-items: flex-end;
        padding: 3rem 1.5rem;
        color: white;
    }
    .detail-body {
        max-width: 48rem;
        margin: 0 auto;
        padding: 3rem 1.5rem;
        font-size: 1.0625rem;
        line-height: 1.85;
        color: #3f3f46;
    }
    .dark .detail-body { color: #cbd5e1; }
    .detail-body p { margin: 0 0 1.25rem; }
    .detail-body strong { font-weight: 600; color: #18181b; }
    .dark .detail-body strong { color: #f1f5f9; }
</style>

<!-- Hero -->
<div class="detail-hero">
    <div class="detail-hero__content">
        <div class="max-w-4xl mx-auto w-full">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <?php if (!empty($article['category'])): ?>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur text-white font-semibold uppercase tracking-wider text-[10px]">
                        <?= e($article['category']) ?>
                    </span>
                <?php endif; ?>
                <?php if ($article['is_featured']): ?>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-amber-400 to-amber-500 text-amber-900 font-semibold uppercase tracking-wider text-[10px]">
                        ★ Featured
                    </span>
                <?php endif; ?>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight tracking-tight">
                <?= e($article['title']) ?>
            </h1>
            <p class="mt-3 text-sm md:text-base text-white/90"><?= e($dateStr) ?></p>
        </div>
    </div>
</div>

<!-- Breadcrumb -->
<div class="max-w-4xl mx-auto px-6 pt-6">
    <nav class="text-sm text-gray-500 dark:text-gray-400">
        <a href="/" class="hover:text-green-700 dark:hover:text-green-400 transition">Home</a>
        <span class="mx-2">/</span>
        <a href="/news.php" class="hover:text-green-700 dark:hover:text-green-400 transition">News</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 dark:text-gray-200"><?= e($article['title']) ?></span>
    </nav>
</div>

<!-- Body -->
<div class="max-w-4xl mx-auto px-6">
    <article class="detail-body">

        <?php if (!empty($article['excerpt'])): ?>
            <p class="text-lg md:text-xl text-gray-700 dark:text-gray-300 font-medium leading-relaxed mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                <?= nl2br(e($article['excerpt'])) ?>
            </p>
        <?php endif; ?>

        <?php
        $content = $article['content'] ?? '';
        $hasHtml = strip_tags($content) !== $content;
        if ($hasHtml) {
            echo $content;
        } else {
            echo '<p>' . nl2br(e($content)) . '</p>';
        }
        ?>

        <!-- Share -->
        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center gap-4">
            <span class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Share</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e($shareUrl) ?>" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-green-600 hover:text-white transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?= e($shareUrl) ?>&text=<?= $shareTitle ?>" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-green-600 hover:text-white transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="https://wa.me/?text=<?= $shareTitle ?>%20<?= e($shareUrl) ?>" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-green-600 hover:text-white transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>
        </div>

        <!-- Back -->
        <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="/news.php" class="inline-flex items-center gap-2 text-sm font-medium text-green-700 dark:text-green-400 hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to all news
            </a>
        </div>
    </article>
</div>

<?php if (!empty($related)): ?>
<div class="max-w-6xl mx-auto px-6 py-16">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 text-center">Related articles</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($related as $rel): ?>
            <a href="/news-detail.php?slug=<?= e(urlencode($rel['slug'])) ?>"
               class="block bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-lg transition hover:-translate-y-1">
                <?php if (!empty($rel['thumbnail'])): ?>
                    <img src="<?= e($rel['thumbnail']) ?>" alt="<?= e($rel['title']) ?>" class="w-full aspect-[16/10] object-cover" loading="lazy">
                <?php else: ?>
                    <div class="aspect-[16/10] bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>
                <?php endif; ?>
                <div class="p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">
                        <?= !empty($rel['published_at']) ? e(date('M j, Y', strtotime($rel['published_at']))) : '' ?>
                    </p>
                    <h3 class="font-semibold text-gray-900 dark:text-white leading-snug"><?= e($rel['title']) ?></h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php include 'include/footer.php'; ?>
</html>