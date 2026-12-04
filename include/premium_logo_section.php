<?php
// Premium tenant logo marquee
?>
<section class="gables-logo-section relative overflow-hidden py-16 md:py-20 mt-8">
    <div class="absolute inset-0 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800 pointer-events-none"></div>
    <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.06] pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #245C45 1px, transparent 0); background-size: 28px 28px;"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10 md:mb-12">
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-green-700 dark:text-green-400 mb-3">Our Retail Partners</p>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold tracking-tight text-gray-800 dark:text-white">Brands that make The Gables</h2>
            <div class="mt-4 flex items-center justify-center gap-2">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-green-500"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-green-500"></span>
            </div>
        </div>
    </div>

    <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-0 w-16 md:w-28 z-20 bg-gradient-to-r from-gray-50 dark:from-gray-900 to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-16 md:w-28 z-20 bg-gradient-to-l from-gray-50 dark:from-gray-900 to-transparent"></div>

        <div class="gables-marquee-wrap mb-5 overflow-hidden">
            <div class="gables-marquee gables-marquee--left flex items-center gap-5 md:gap-8 w-max">
                <?php
                $logoQuery = "SELECT logo FROM tenants WHERE logo IS NOT NULL AND logo != ''";
                $logoResult = mysqli_query($conn, $logoQuery);
                $logos = [];
                if ($logoResult) {
                    while ($r = mysqli_fetch_assoc($logoResult)) { $logos[] = $r; }
                }
                $logoSets = array_merge($logos, $logos);
                foreach ($logoSets as $row):
                    $logoFile = htmlspecialchars($row['logo'] ?? '', ENT_QUOTES, 'UTF-8');
                ?>
                <div class="gables-logo-card group flex-shrink-0">
                    <div class="flex items-center justify-center h-24 w-36 md:h-28 md:w-44 rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.06)] group-hover:shadow-[0_12px_32px_-8px_rgba(36,92,69,0.18)] group-hover:border-green-200 dark:group-hover:border-green-700 transition-all duration-500 ease-out group-hover:-translate-y-1">
                        <img src="img/logos/<?php echo $logoFile; ?>" alt="Tenant logo" loading="lazy"
                             class="max-h-14 md:max-h-16 max-w-[110px] md:max-w-[130px] object-contain opacity-80 group-hover:opacity-100 transition-opacity duration-300 grayscale-[20%] group-hover:grayscale-0" />
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="gables-marquee-wrap overflow-hidden">
            <div class="gables-marquee gables-marquee--right flex items-center gap-5 md:gap-8 w-max">
                <?php
                $logosRev = array_reverse($logos);
                $logoSets2 = array_merge($logosRev, $logosRev);
                foreach ($logoSets2 as $row):
                    $logoFile = htmlspecialchars($row['logo'] ?? '', ENT_QUOTES, 'UTF-8');
                ?>
                <div class="gables-logo-card group flex-shrink-0">
                    <div class="flex items-center justify-center h-20 w-32 md:h-24 md:w-40 rounded-2xl bg-white/90 dark:bg-gray-800/90 border border-gray-100 dark:border-gray-700 shadow-[0_2px_12px_-2px_rgba(0,0,0,0.05)] group-hover:shadow-[0_10px_28px_-6px_rgba(36,92,69,0.15)] group-hover:border-green-200 dark:group-hover:border-green-700 transition-all duration-500 ease-out group-hover:-translate-y-0.5">
                        <img src="img/logos/<?php echo $logoFile; ?>" alt="Tenant logo" loading="lazy"
                             class="max-h-11 md:max-h-14 max-w-[95px] md:max-w-[115px] object-contain opacity-70 group-hover:opacity-100 transition-opacity duration-300 grayscale-[30%] group-hover:grayscale-0" />
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="relative z-10 text-center mt-10">
        <a href="directory2.php" class="inline-flex items-center gap-2 text-sm font-medium text-green-700 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 transition-colors group">
            View full directory
            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>
