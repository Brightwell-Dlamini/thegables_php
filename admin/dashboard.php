<?php
require_once __DIR__ . '/_bootstrap.php';
admin_require_login();

// -------- Stats ----------
$stats = [
    'events_total'      => 0,
    'events_upcoming'   => 0,
    'events_published'  => 0,
    'tenants_total'     => 0,
    'faqs_total'        => 0,
];

$row = $conn->query("SELECT COUNT(*) AS c FROM events")->fetch_assoc();
$stats['events_total'] = (int)$row['c'];

$row = $conn->query("SELECT COUNT(*) AS c FROM events WHERE start_date >= NOW()")->fetch_assoc();
$stats['events_upcoming'] = (int)$row['c'];

$row = $conn->query("SELECT COUNT(*) AS c FROM events WHERE status = 'published'")->fetch_assoc();
$stats['events_published'] = (int)$row['c'];

$row = $conn->query("SELECT COUNT(*) AS c FROM tenants")->fetch_assoc();
$stats['tenants_total'] = (int)$row['c'];

$row = $conn->query("SELECT COUNT(*) AS c FROM faqs")->fetch_assoc();
$stats['faqs_total'] = (int)$row['c'];

// -------- Recent events ----------
$recentEvents = [];
$result = $conn->query("
    SELECT id, title, start_date, status
    FROM events
    ORDER BY created_at DESC
    LIMIT 5
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recentEvents[] = $row;
    }
}

// -------- Layout ----------
$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require __DIR__ . '/_layout.php';
?>

<!-- Stat cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Events</span>
            <div class="w-9 h-9 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900"><?= $stats['events_total'] ?></p>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Upcoming</span>
            <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900"><?= $stats['events_upcoming'] ?></p>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Tenants</span>
            <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 6H5L3 3zm0 0v18h18V3M9 13a3 3 0 106 0"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900"><?= $stats['tenants_total'] ?></p>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">FAQs</span>
            <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900"><?= $stats['faqs_total'] ?></p>
    </div>
</div>

<!-- Welcome + quick actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Welcome card -->
    <div class="lg:col-span-2 bg-gradient-to-br from-green-700 via-green-600 to-emerald-600 rounded-xl shadow-sm p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">Welcome back, Admin 👋</h2>
        <p class="text-green-100 text-sm mb-6">
            You're signed in to The Gables admin dashboard. From here you can manage events, tenants, news, and more.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="<?= ADMIN_URL ?>/events/create.php"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white text-green-700 hover:bg-green-50
                      rounded-lg text-sm font-semibold transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                New Event
            </a>
            <a href="<?= ADMIN_URL ?>/events/index.php"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white
                      rounded-lg text-sm font-semibold transition border border-white/20">
                Manage Events
            </a>
        </div>
    </div>

    <!-- Quick links -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Quick Actions</h3>
        <ul class="space-y-2">
            <li>
                <a href="<?= ADMIN_URL ?>/events/create.php"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-gray-700
                          hover:bg-gray-50 transition">
                    <span>Add an event</span>
                    <span class="text-gray-400">→</span>
                </a>
            </li>
            <li>
                <a href="<?= ADMIN_URL ?>/tenants/index.php"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-gray-700
                          hover:bg-gray-50 transition">
                    <span>View tenants</span>
                    <span class="text-gray-400">→</span>
                </a>
            </li>
            <li>
                <a href="<?= ADMIN_URL ?>/faqs/index.php"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-gray-700
                          hover:bg-gray-50 transition">
                    <span>Edit FAQs</span>
                    <span class="text-gray-400">→</span>
                </a>
            </li>
            <li>
                <a href="<?= ADMIN_URL ?>/settings/index.php"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-gray-700
                          hover:bg-gray-50 transition">
                    <span>Site settings</span>
                    <span class="text-gray-400">→</span>
                </a>
            </li>
        </ul>
    </div>

</div>

<!-- Recent events -->
<div class="mt-8 bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Recent Events</h3>
        <a href="<?= ADMIN_URL ?>/events/index.php" class="text-xs text-green-600 hover:text-green-700 font-medium">
            View all →
        </a>
    </div>

    <?php if (empty($recentEvents)): ?>
        <div class="px-6 py-12 text-center text-sm text-gray-500">
            No events yet. <a href="<?= ADMIN_URL ?>/events/create.php" class="text-green-600 hover:underline">Create your first event →</a>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($recentEvents as $evt): ?>
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 truncate"><?= e($evt['title']) ?></p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            <?= e(date('M j, Y — g:i A', strtotime($evt['start_date']))) ?>
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                     <?= $evt['status'] === 'published'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-700' ?>">
                            <?= e(ucfirst($evt['status'])) ?>
                        </span>
                        <a href="<?= ADMIN_URL ?>/events/edit.php?id=<?= (int)$evt['id'] ?>"
                           class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/_layout_end.php'; ?>