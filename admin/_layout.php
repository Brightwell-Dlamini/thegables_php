<?php
/**
 * Admin layout — shared header, sidebar, footer.
 *
 * Usage in any admin page:
 *   $pageTitle = 'Page Name';
 *   $activeNav = 'dashboard'; // key from $navItems
 *   require __DIR__ . '/_layout.php'; // outputs header + opens <main>
 *
 *   ... page content ...
 *
 *   require __DIR__ . '/_layout_end.php'; // closes <main>, footer, </html>
 */
if (!defined('GABLES_ADMIN_LAYOUT')) {
    define('GABLES_ADMIN_LAYOUT', true);

    $pageTitle  = $pageTitle ?? 'Admin';
    $activeNav  = $activeNav ?? '';
    $currentAdm = current_admin();

    $navItems = [
        'dashboard' => ['label' => 'Dashboard', 'icon' => 'home',       'url' => ADMIN_URL . '/dashboard.php'],
        'events'    => ['label' => 'Events',    'icon' => 'calendar',   'url' => ADMIN_URL . '/events/index.php'],
        'news'      => ['label' => 'News',      'icon' => 'newspaper',  'url' => ADMIN_URL . '/news/index.php'],
        'tenants'   => ['label' => 'Tenants',   'icon' => 'store',      'url' => ADMIN_URL . '/tenants/index.php'],
        'faqs'      => ['label' => 'FAQs',      'icon' => 'help',       'url' => ADMIN_URL . '/faqs/index.php'],
        'gallery'   => ['label' => 'Gallery',   'icon' => 'image',      'url' => ADMIN_URL . '/gallery/index.php'],
        'team'      => ['label' => 'Team',      'icon' => 'users',      'url' => ADMIN_URL . '/team/index.php'],
      'stalls'    => ['label' => 'Stall Applications', 'icon' => 'clipboard', 'url' => ADMIN_URL . '/stalls/index.php'],
        'settings'  => ['label' => 'Settings',  'icon' => 'cog',        'url' => ADMIN_URL . '/settings/index.php'],
    ];

    function icon_svg($name, $class = 'w-5 h-5') {
        $icons = [
            'home'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
            'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
            'newspaper'=> '<path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>',
            'store'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 6H5L3 3zm0 0v18h18V3M9 13a3 3 0 106 0"/>',
            'help'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'image'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16v12H4V6z"/>',
            'users'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
            'cog'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
'clipboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',        ];
        return '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">'
             . ($icons[$name] ?? $icons['home'])
             . '</svg>';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — The Gables Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Roboto', ui-sans-serif, system-ui, sans-serif; }
        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }
    </style>
</head>
<body class="h-full bg-gray-50">

<div class="flex h-full">

    <!-- ============ SIDEBAR ============ -->
    <aside class="hidden md:flex md:flex-col w-64 bg-gray-900 text-gray-100 flex-shrink-0">
        <!-- Brand -->
        <div class="flex items-center gap-3 px-6 h-16 border-b border-gray-800">
            <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-gradient-to-br from-green-600 to-emerald-500">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold leading-tight">The Gables</p>
                <p class="text-[10px] text-gray-400 leading-tight uppercase tracking-wider">Admin</p>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll py-4">
            <ul class="space-y-1 px-3">
                <?php foreach ($navItems as $key => $item): ?>
                    <?php $isActive = ($key === $activeNav); ?>
                    <li>
                        <a href="<?= e($item['url']) ?>"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                                  <?= $isActive
                                        ? 'bg-green-600/15 text-green-300'
                                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?>">
                            <?= icon_svg($item['icon'], 'w-5 h-5') ?>
                            <span><?= e($item['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- User footer -->
        <div class="border-t border-gray-800 p-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex items-center justify-center w-9 h-9 rounded-full bg-green-600 text-white font-semibold text-sm">
                    <?= e(strtoupper(substr($currentAdm['name'] ?? 'A', 0, 1))) ?>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium truncate"><?= e($currentAdm['name'] ?? 'Admin') ?></p>
                    <p class="text-[11px] text-gray-400 truncate"><?= e($currentAdm['role'] ?? '') ?></p>
                </div>
            </div>
            <a href="<?= ADMIN_URL ?>/logout.php"
               class="flex items-center justify-center gap-2 w-full px-3 py-2 text-xs font-medium
                      text-red-300 bg-red-500/10 hover:bg-red-500/20 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Sign out
            </a>
        </div>
    </aside>

    <!-- ============ MAIN ============ -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top bar -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center px-6 justify-between flex-shrink-0">
            <div>
                <h1 class="text-lg font-semibold text-gray-900"><?= e($pageTitle) ?></h1>
            </div>
            <div class="flex items-center gap-4">
                <a href="/" target="_blank" class="text-sm text-gray-500 hover:text-gray-900 transition">
                    View site ↗
                </a>
                <div class="h-6 w-px bg-gray-200"></div>
                <span class="text-sm text-gray-600"><?= e($currentAdm['name'] ?? 'Admin') ?></span>
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto p-6">
            <?= render_flash() ?>