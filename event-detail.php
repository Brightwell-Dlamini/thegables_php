<?php
require_once __DIR__ . '/php/db.php';

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Get slug from URL
$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: /events.php');
    exit;
}

// Fetch event
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, description, start_date, end_date,
           location, image_url, is_featured
    FROM events
    WHERE slug = ? AND status = 'published'
    LIMIT 1
");
$stmt->bind_param('s', $slug);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Event Not Found — The Gables</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
        <div class="text-center max-w-md">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Event not found</h1>
            <p class="text-gray-500 mb-6">This event may have ended or been removed.</p>
            <a href="/events.php" class="inline-block px-6 py-2.5 bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg transition">
                View all events
            </a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Fetch 3 other recent events (excluding this one) for "You might also like"
$related = [];
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, start_date, image_url
    FROM events
    WHERE status = 'published' AND id != ?
    ORDER BY start_date DESC
    LIMIT 3
");
$stmt->bind_param('i', $event['id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $related[] = $row;
}
$stmt->close();

// Format dates
$startTs = strtotime($event['start_date']);
$endTs   = !empty($event['end_date']) ? strtotime($event['end_date']) : null;
$dateStr = date('F j, Y', $startTs);
$timeStr = date('g:i A', $startTs);
$isPast  = $startTs < time();

// Share URLs
$shareUrl   = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'www.thegables.co.sz') . '/event-detail.php?slug=' . urlencode($event['slug']);
$shareTitle = rawurlencode($event['title']);
$shareDesc  = rawurlencode($event['excerpt'] ?: mb_substr($event['description'], 0, 120));
?>
<?php include_once('./include/head.php'); ?>
<title><?= e($event['title']) ?> — The Gables Shopping Centre</title>
<meta name="description" content="<?= e($event['excerpt'] ?: mb_substr($event['description'], 0, 155)) ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Open Graph (Facebook, WhatsApp) -->
<meta property="og:title" content="<?= e($event['title']) ?>">
<meta property="og:description" content="<?= e($event['excerpt'] ?: mb_substr($event['description'], 0, 155)) ?>">
<meta property="og:type" content="article">
<meta property="og:url" content="<?= e($shareUrl) ?>">
<?php if (!empty($event['image_url'])): ?>
    <meta property="og:image" content="<?= e($event['image_url']) ?>">
<?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($event['title']) ?>">
<meta name="twitter:description" content="<?= e($event['excerpt'] ?: mb_substr($event['description'], 0, 155)) ?>">
<?php if (!empty($event['image_url'])): ?>
    <meta name="twitter:image" content="<?= e($event['image_url']) ?>">
<?php endif; ?>

</head>

<?php include_once('./include/nav.php'); ?>

<style>
    .detail-hero {
        position: relative;
        height: 60vh;
        min-height: 400px;
        max-height: 600px;
        background-image: url('<?= !empty($event['image_url']) ? e($event['image_url']) : './img/thegables-entrance.jpg' ?>');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .detail-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.55) 100%);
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

    .detail-body p {
        margin: 0 0 1.25rem;
    }
    .detail-body p:last-child { margin-bottom: 0; }

    .detail-body strong {
        font-weight: 600;
        color: #18181b;
    }
    .dark .detail-body strong { color: #f1f5f9; }

    .detail-meta-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem 2rem;
        padding: 1.5rem 0;
        border-top: 1px solid #e4e4e7;
        border-bottom: 1px solid #e4e4e7;
        margin-bottom: 2.5rem;
        font-size: 0.9rem;
        color: #71717a;
    }
    .dark .detail-meta-bar {
        border-color: #1e293b;
        color: #94a3b8;
    }
    .detail-meta-bar__item {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .detail-meta-bar__item svg {
        width: 1.1rem;
        height: 1.1rem;
        color: #16a34a;
        flex-shrink: 0;
    }
    .dark .detail-meta-bar__item svg { color: #4ade80; }

    .share-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin: 2.5rem 0;
        padding: 1.5rem;
        background: #f9fafb;
        border-radius: 0.75rem;
    }
    .dark .share-row { background: #1e293b; }
    .share-row__label {
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #71717a;
    }
    .dark .share-row__label { color: #94a3b8; }

    .share-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 9999px;
        background: white;
        color: #52525b;
        transition: all 0.2s;
        border: 1px solid #e5e7eb;
    }
    .share-btn:hover {
        background: #16a34a;
        color: white;
        border-color: #16a34a;
        transform: translateY(-2px);
    }
    .dark .share-btn {
        background: #0f172a;
        color: #cbd5e1;
        border-color: #334155;
    }
    .dark .share-btn:hover {
        background: #22c55e;
        color: white;
        border-color: #22c55e;
    }

    .badge-featured {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: #78350f;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0.35rem 0.8rem;
        border-radius: 9999px;
    }
    .badge-past {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: rgba(255, 255, 255, 0.15);
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0.35rem 0.8rem;
        border-radius: 9999px;
        backdrop-filter: blur(4px);
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    .related-card {
        display: block;
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        text-decoration: none;
        color: inherit;
        transition: all 0.25s;
    }
    .dark .related-card {
        background: #1e293b;
        border-color: #334155;
    }
    .related-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(0,0,0,0.15);
        border-color: #16a34a;
    }
    .related-card__img {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        background: #f4f4f5;
    }
    .related-card__body {
        padding: 1.25rem;
    }
    .related-card__title {
        font-weight: 600;
        color: #18181b;
        margin: 0 0 0.5rem;
        line-height: 1.4;
    }
    .dark .related-card__title { color: #f1f5f9; }
    .related-card__meta {
        font-size: 0.8rem;
        color: #71717a;
    }
    .dark .related-card__meta { color: #94a3b8; }
</style>

<!-- ============================================================
     HERO
     ============================================================ -->
<div class="detail-hero">
    <div class="detail-hero__content">
        <div class="max-w-4xl mx-auto w-full">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <?php if (!empty($event['is_featured'])): ?>
                    <span class="badge-featured">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Featured
                    </span>
                <?php endif; ?>
                <?php if ($isPast): ?>
                    <span class="badge-past">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Past Event
                    </span>
                <?php endif; ?>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight tracking-tight">
                <?= e($event['title']) ?>
            </h1>
            <p class="mt-3 text-sm md:text-base text-white/90">
                <?= e($dateStr) ?> &middot; <?= e($timeStr) ?>
                <?php if (!empty($event['location'])): ?>
                    &middot; <?= e($event['location']) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<!-- ============================================================
     BREADCRUMB
     ============================================================ -->
<div class="max-w-4xl mx-auto px-6 pt-6">
    <nav class="text-sm text-gray-500 dark:text-gray-400">
        <a href="/" class="hover:text-green-700 dark:hover:text-green-400 transition">Home</a>
        <span class="mx-2">/</span>
        <a href="/events.php" class="hover:text-green-700 dark:hover:text-green-400 transition">Events</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 dark:text-gray-200"><?= e($event['title']) ?></span>
    </nav>
</div>

<!-- ============================================================
     BODY
     ============================================================ -->
<div class="max-w-4xl mx-auto px-6">

    <article class="detail-body">

        <!-- Meta bar -->
        <div class="detail-meta-bar">
            <span class="detail-meta-bar__item">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>
                    <strong class="text-gray-900 dark:text-gray-100"><?= e($dateStr) ?></strong>
                    at <?= e($timeStr) ?>
                </span>
            </span>

            <?php if ($endTs): ?>
                <span class="detail-meta-bar__item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                    <span>Until <strong class="text-gray-900 dark:text-gray-100"><?= e(date('F j, Y', $endTs)) ?></strong></span>
                </span>
            <?php endif; ?>

            <?php if (!empty($event['location'])): ?>
                <span class="detail-meta-bar__item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span><?= e($event['location']) ?></span>
                </span>
            <?php endif; ?>
        </div>

        <!-- Excerpt (lead) -->
        <?php if (!empty($event['excerpt'])): ?>
            <p class="text-lg md:text-xl text-gray-700 dark:text-gray-300 font-medium leading-relaxed mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                <?= nl2br(e($event['excerpt'])) ?>
            </p>
        <?php endif; ?>

        <!-- Description -->
        <?php
        // If description contains HTML tags, output raw; else nl2br
        $desc = $event['description'] ?? '';
        $hasHtml = strip_tags($desc) !== $desc;
        if ($hasHtml) {
            echo $desc;
        } else {
            echo '<p>' . nl2br(e($desc)) . '</p>';
        }
        ?>

        <!-- Share bar -->
        <div class="share-row">
            <span class="share-row__label">Share this event</span>

            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e($shareUrl) ?>"
               target="_blank" rel="noopener" class="share-btn" aria-label="Share on Facebook">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
            </a>

            <a href="https://twitter.com/intent/tweet?url=<?= e($shareUrl) ?>&text=<?= $shareTitle ?>"
               target="_blank" rel="noopener" class="share-btn" aria-label="Share on Twitter">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>

            <a href="https://wa.me/?text=<?= $shareTitle ?>%20<?= e($shareUrl) ?>"
               target="_blank" rel="noopener" class="share-btn" aria-label="Share on WhatsApp">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>

            <button onclick="copyLink(this)" class="share-btn" aria-label="Copy link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </button>
        </div>

        <!-- Back link -->
        <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="/events.php" class="inline-flex items-center gap-2 text-sm font-medium text-green-700 dark:text-green-400 hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to all events
            </a>
        </div>
    </article>
</div>

<!-- ============================================================
     RELATED EVENTS
     ============================================================ -->
<?php if (!empty($related)): ?>
<div class="max-w-6xl mx-auto px-6 py-16">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-8 text-center">
        You might also like
    </h2>
    <div class="related-grid">
        <?php foreach ($related as $rel): ?>
            <a href="/event-detail.php?slug=<?= e(urlencode($rel['slug'])) ?>" class="related-card">
                <?php if (!empty($rel['image_url'])): ?>
                    <img src="<?= e($rel['image_url']) ?>" alt="<?= e($rel['title']) ?>" class="related-card__img" loading="lazy">
                <?php else: ?>
                    <div class="related-card__img flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                <?php endif; ?>
                <div class="related-card__body">
                    <h3 class="related-card__title"><?= e($rel['title']) ?></h3>
                    <p class="related-card__meta"><?= e(date('M j, Y', strtotime($rel['start_date']))) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
function copyLink(btn) {
    const url = <?= json_encode($shareUrl) ?>;
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            btn.style.background = '#16a34a';
            btn.style.color = 'white';
            setTimeout(() => {
                btn.innerHTML = original;
                btn.style.background = '';
                btn.style.color = '';
            }, 1500);
        });
    } else {
        prompt('Copy this link:', url);
    }
}
</script>

<?php include 'include/footer.php'; ?>

</html>