<?php
require_once __DIR__ . '/php/db.php';

// Define escape helper — must be available before any HTML output
if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Fetch published events
$events = [];
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, description, start_date, end_date,
           location, image_url, is_featured
    FROM events
    WHERE status = 'published'
    ORDER BY
        CASE WHEN start_date >= NOW() THEN 0 ELSE 1 END,
        start_date ASC
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}
$stmt->close();

// Helper: category color bucket based on title keywords
function category_class($title) {
    $t = strtolower($title);
    if (strpos($t, 'grand') !== false || strpos($t, 'open') !== false) return 'milestone';
    if (strpos($t, 'christmas') !== false || strpos($t, 'spring') !== false ||
        strpos($t, 'love') !== false || strpos($t, 'valentine') !== false) return 'seasonal';
    if (strpos($t, 'market') !== false || strpos($t, 'flea') !== false) return 'market';
    if (strpos($t, 'community') !== false || strpos($t, 'winter') !== false ||
        strpos($t, 'school') !== false) return 'community';
    return 'milestone';
}

// Helper: short category label from title
function category_label($title) {
    return mb_strimwidth($title, 0, 40, '…');
}
?>
<?php include_once('./include/head.php'); ?>
<title>The Gables Shopping Centre — Events</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="" name="keywords">
<meta content="" name="description">

</head>

<?php include_once('./include/nav.php'); ?>

<!-- ============================================================
     BANNER — unchanged
     ============================================================ -->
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
        top: 2px;
        left: 2px;
        bottom: 2px;
        width: 50%;
        background: rgba(255, 255, 255, 0.05);
    }

    h2 span:nth-child(1) {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 2px;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate1 2s linear infinite;
    }
    @keyframes animate1 { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

    h2 span:nth-child(2) {
        position: absolute;
        top: 0; right: 0;
        width: 2px; height: 100%;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate2 2s linear infinite;
        animation-delay: 1s;
    }
    @keyframes animate2 { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }

    h2 span:nth-child(3) {
        position: absolute;
        bottom: 0; left: 0;
        width: 100%; height: 2px;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate3 2s linear infinite;
    }
    @keyframes animate3 { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

    h2 span:nth-child(4) {
        position: absolute;
        top: 0; left: 0;
        width: 2px; height: 100%;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate4 2s linear infinite;
        animation-delay: 1s;
    }
    @keyframes animate4 { 0% { transform: translateY(100%); } 100% { transform: translateY(-100%); } }

    /* ---------- Journal Styles ---------- */
    .journal-page {
        background: #fafafa;
        color: #3f3f46;
    }
    .dark .journal-page {
        background: #0f172a;
        color: #cbd5e1;
    }

    .journal-intro {
        max-width: 42rem;
        margin: 0 auto;
        padding: 5rem 1.5rem 3.5rem;
        text-align: center;
    }
    .journal-intro__label {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: #15803d;
        margin-bottom: 1.25rem;
    }
    .dark .journal-intro__label { color: #4ade80; }
    .journal-intro__heading {
        font-size: clamp(1.75rem, 3.5vw, 2.5rem);
        font-weight: 700;
        line-height: 1.3;
        letter-spacing: -0.02em;
        color: #18181b;
        margin: 0 0 1rem;
    }
    .dark .journal-intro__heading { color: #f1f5f9; }
    .journal-intro__text {
        font-size: 1rem;
        line-height: 1.75;
        color: #71717a;
    }
    .dark .journal-intro__text { color: #94a3b8; }

    .journal {
        max-width: 56rem;
        margin: 0 auto;
        padding: 0 1.5rem 6rem;
    }

    .journal-entry {
        position: relative;
        display: grid;
        grid-template-columns: 11rem 1fr;
        gap: 2.5rem;
        padding: 3rem 0;
        border-top: 1px solid #e4e4e7;
    }
    .journal-entry:last-child {
        border-bottom: 1px solid #e4e4e7;
    }
    .dark .journal-entry {
        border-color: #1e293b;
    }

    .journal-entry__marker {
        padding-top: 0.35rem;
    }
    .journal-entry__category {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #15803d;
        white-space: nowrap;
    }
    .journal-entry__category::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background: currentColor;
        flex-shrink: 0;
    }
    .journal-entry--community .journal-entry__category { color: #b45309; }
    .journal-entry--milestone .journal-entry__category { color: #1d4ed8; }
    .journal-entry--seasonal  .journal-entry__category { color: #be185d; }
    .journal-entry--market    .journal-entry__category { color: #6d28d9; }

    .dark .journal-entry__category { color: #4ade80; }
    .dark .journal-entry--community .journal-entry__category { color: #fbbf24; }
    .dark .journal-entry--milestone .journal-entry__category { color: #60a5fa; }
    .dark .journal-entry--seasonal  .journal-entry__category { color: #f472b6; }
    .dark .journal-entry--market    .journal-entry__category { color: #a78bfa; }

    .journal-entry__body {
        font-size: 1.0625rem;
        line-height: 1.85;
        color: #3f3f46;
        margin: 0;
    }
    .dark .journal-entry__body { color: #cbd5e1; }

    .journal-entry__body p {
        margin: 0 0 1.15rem;
    }
    .journal-entry__body p:last-child {
        margin-bottom: 0;
    }
    .journal-entry__body strong {
        font-weight: 600;
        color: #18181b;
    }
    .dark .journal-entry__body strong { color: #f1f5f9; }

    .event-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1.25rem;
        font-size: 0.8rem;
        color: #71717a;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px dashed #e4e4e7;
    }
    .dark .event-meta {
        color: #94a3b8;
        border-color: #1e293b;
    }
    .event-meta__item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .event-meta__item svg {
        width: 0.9rem;
        height: 0.9rem;
        flex-shrink: 0;
    }

    .event-featured {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: #78350f;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0.25rem 0.6rem;
        border-radius: 9999px;
        margin-left: 0.5rem;
    }

    .event-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        border-radius: 0.75rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 12px rgba(17, 24, 39, 0.08);
    }

    .journal-entry__link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.9rem;
        font-weight: 500;
        color: #15803d;
        text-decoration: none;
        border-bottom: 1px solid rgba(21, 128, 61, 0.3);
        padding-bottom: 1px;
        transition: border-color 0.2s ease, color 0.2s ease;
    }
    .journal-entry__link:hover {
        border-color: #15803d;
    }
    .dark .journal-entry__link {
        color: #4ade80;
        border-color: rgba(74, 222, 128, 0.3);
    }
    .dark .journal-entry__link:hover {
        border-color: #4ade80;
    }

    .events-empty {
        max-width: 32rem;
        margin: 4rem auto;
        text-align: center;
        padding: 3rem 1.5rem;
    }
    .events-empty__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 4rem;
        height: 4rem;
        border-radius: 9999px;
        background: #f4f4f5;
        color: #a1a1aa;
        margin-bottom: 1.25rem;
    }
    .dark .events-empty__icon {
        background: #1e293b;
        color: #64748b;
    }
    .events-empty__title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #18181b;
        margin: 0 0 0.5rem;
    }
    .dark .events-empty__title { color: #f1f5f9; }
    .events-empty__text {
        font-size: 0.95rem;
        color: #71717a;
        margin: 0;
    }
    .dark .events-empty__text { color: #94a3b8; }

    @media (max-width: 767px) {
        .journal-entry {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 2.5rem 0;
        }
        .journal-entry__marker {
            padding-top: 0;
        }
        .journal-entry__body {
            font-size: 1rem;
            line-height: 1.75;
        }
    }
</style>

<div class="banner relative">
    <h2 class="banner__header absolute top-1/2">
        <span></span>
        <span></span>
        <span></span>
        <span></span>Events
    </h2>
</div>

<div class="journal-page">

    <!-- Intro -->
    <div class="journal-intro">
        <span class="journal-intro__label">Events Journal</span>
        <h1 class="journal-intro__heading">
            Stories, moments, and happenings at The Gables.
        </h1>
        <p class="journal-intro__text">
            A running journal of the events that shape our community — from grand openings
            to quiet acts of kindness. Scroll through and see what we've been up to.
        </p>
    </div>

    <!-- Events -->
    <div class="journal">

        <?php if (empty($events)): ?>

            <div class="events-empty">
                <div class="events-empty__icon">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="events-empty__title">No events yet</h2>
                <p class="events-empty__text">
                    Check back soon — we're always cooking up something new for the community.
                </p>
            </div>

        <?php else: ?>

            <?php foreach ($events as $event): ?>
                <?php
                $catClass = category_class($event['title']);
                $startTs  = strtotime($event['start_date']);
                $dateStr  = date('F j, Y', $startTs);
                $timeStr  = date('g:i A', $startTs);
                ?>

                <article class="journal-entry journal-entry--<?= e($catClass) ?>">

                    <div class="journal-entry__marker">
                        <span class="journal-entry__category">
                            <?= e(category_label($event['title'])) ?>
                        </span>
                        <p class="mt-2 text-xs text-gray-400 dark:text-gray-500">
                            <?= e($dateStr) ?>
                        </p>
                    </div>

                    <div class="journal-entry__content">

                        <?php if (!empty($event['image_url'])): ?>
                            <img src="<?= e($event['image_url']) ?>"
                                 alt="<?= e($event['title']) ?>"
                                 class="event-image"
                                 loading="lazy">
                        <?php endif; ?>

                        <div class="event-meta">
                            <span class="event-meta__item">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?= e($dateStr) ?> &middot; <?= e($timeStr) ?>
                            </span>
                            <?php if (!empty($event['end_date']) && strtotime($event['end_date']) !== $startTs): ?>
                                <span class="event-meta__item">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                    Until <?= e(date('F j, Y', strtotime($event['end_date']))) ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($event['location'])): ?>
                                <span class="event-meta__item">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <?= e($event['location']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="journal-entry__body">
                            <p>
                                <strong><?= e($event['title']) ?></strong>
                                <?php if (!empty($event['is_featured'])): ?>
                                    <span class="event-featured">
                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        Featured
                                    </span>
                                <?php endif; ?>
                            </p>

                            <?php if (!empty($event['excerpt'])): ?>
                                <p><?= nl2br(e($event['excerpt'])) ?></p>
                            <?php endif; ?>

                            <?php
                            $desc = $event['description'] ?? '';
                            $isLong = mb_strlen($desc) > 400;
                            $displayDesc = $isLong ? mb_substr($desc, 0, 400) . '…' : $desc;
                            ?>
                            <p><?= nl2br(e($displayDesc)) ?></p>

                            <?php if ($isLong): ?>
                                <p>
                                    <a href="./event-detail.php?slug=<?= e(urlencode($event['slug'])) ?>"
                                       class="journal-entry__link">
                                        Read the full story
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>

<?php include 'include/footer.php'; ?>

</html>