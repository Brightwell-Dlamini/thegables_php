<!-- ============================================================
     HEADER — The Gables (Redesign v2)
     ============================================================ -->
<header class="z-40 sticky top-0 left-0 w-full">

  <!-- ===================== UTILITY BAR ===================== -->
  <div class="relative w-full overflow-hidden bg-green-950 text-white/90 border-b border-green-900">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
      <div class="absolute -top-10 left-1/4 w-32 h-32 rounded-full bg-emerald-400/10 blur-3xl"></div>
      <div class="absolute -bottom-10 right-1/4 w-32 h-32 rounded-full bg-green-300/10 blur-3xl"></div>
    </div>

    <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between gap-3 py-1.5 text-[11px] sm:text-xs">

        <!-- Left: status + hours -->
        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
          <span id="utility-status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 border border-white/10 font-semibold text-[10px] tracking-wider uppercase whitespace-nowrap">
            <span id="utility-status-dot" class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_rgba(110,231,183,0.8)]"></span>
            <span id="utility-status-text">Open Now</span>
          </span>
          <span class="hidden sm:flex items-center gap-1.5 whitespace-nowrap text-emerald-100/70">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?= e(setting('hours_weekday', 'Mon to Sat: 9am to 5pm')) ?>
          </span>
          <span class="hidden md:inline text-emerald-100/50">|</span>
          <span class="hidden md:inline whitespace-nowrap text-emerald-100/70"><?= e(setting('hours_sunday', 'Sundays & Holidays: 9am to 3pm')) ?></span>
        </div>

        <!-- Right: search + theme toggle -->
        <div class="flex items-center gap-2">
          <form action="search.php" method="GET" role="search" class="relative">
            <label for="utility-search" class="sr-only">Search store</label>
            <input id="utility-search" type="text" name="search" required
                   class="block w-36 sm:w-44 lg:w-56 py-1.5 pl-8 pr-3 text-xs text-white placeholder-white/40 bg-white/10 border border-white/10 focus:border-white/30 rounded-full focus:outline-none focus:ring-2 focus:ring-white/10 transition-all"
                   placeholder="Search stores...">
            <svg class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-white/40" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
          </form>

          <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                  class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 border border-white/10 transition-colors">
            <svg class="theme-icon-dark hidden w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
            <svg class="theme-icon-light hidden w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ===================== MAIN NAV ===================== -->
  <nav class="relative w-full bg-white/95 dark:bg-gray-900/95 backdrop-blur border-b border-gray-200 dark:border-gray-700 shadow-sm">
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

      <!-- Mobile row -->
      <div class="relative flex items-center justify-between py-2 md:hidden">
        <button id="mobile-menu-btn" data-collapse-toggle="mobile-menu" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Open main menu">
          <span class="sr-only">Open main menu</span>
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
          </svg>
        </button>
        <a href="./" class="absolute left-1/2 -translate-x-1/2 flex items-center" aria-label="The Gables — Home">
          <img src="./img/the-gables-logo.png" class="h-12 w-auto object-contain" alt="The Gables logo">
        </a>
        <span class="w-10"></span><!-- spacer to balance hamburger -->
      </div>

      <!-- Desktop: grid for perfect logo centering -->
      <div class="hidden md:grid md:grid-cols-[1fr_auto_1fr] md:items-center md:py-2">
        <ul class="nav flex items-center justify-end gap-6 lg:gap-8 font-semibold text-[13px] uppercase tracking-widest">
          <li><a href="./" class="nav-link">Home</a></li>
          <li><a href="./about.php" class="nav-link">About</a></li>
          <li><a href="./directory2.php" class="nav-link">Directory</a></li>
        </ul>

        <a href="./" class="flex items-center px-6 lg:px-10" aria-label="The Gables — Home">
          <img src="./img/the-gables-logo.png" class="h-16 w-auto object-contain drop-shadow-sm" alt="The Gables logo">
        </a>

        <ul class="nav flex items-center justify-start gap-6 lg:gap-8 font-semibold text-[13px] uppercase tracking-widest">
          <li><a href="./events.php" class="nav-link">Events</a></li>
          <li><a href="./gallery.php" class="nav-link">Gallery</a></li>
          <li><a href="./contact.php" class="nav-link">Contact</a></li>
        </ul>
      </div>

      <!-- Mobile drawer -->
      <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 dark:border-gray-700">
        <ul class="nav flex flex-col p-4 font-medium space-y-1 bg-white dark:bg-gray-900">
          <li><a href="./" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Home</a></li>
          <li><a href="./about.php" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">About</a></li>
          <li><a href="./directory2.php" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Directory</a></li>
          <li><a href="./events.php" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Events</a></li>
          <li><a href="./gallery.php" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Gallery</a></li>
          <li><a href="./contact.php" class="block py-2 px-3 rounded text-gray-900 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Contact</a></li>
        </ul>
      </div>

    </div>
  </nav>

  <!-- Link styling -->
  <style>
    .nav-link {
      position: relative;
      display: inline-block;
      padding: 6px 2px;
      color: #374151;
      letter-spacing: .12em;
      transition: color .2s ease;
    }
    .dark .nav-link { color: #d1d5db; }
    .nav-link::after {
      content: '';
      position: absolute;
      left: 0; right: 0; bottom: 0;
      height: 2px;
      border-radius: 2px;
      background: linear-gradient(to right, #16a34a, #4ade80);
      transform: scaleX(0);
      transform-origin: center;
      transition: transform .25s ease;
    }
    .nav-link:hover { color: #15803d; }
    .dark .nav-link:hover { color: #4ade80; }
    .nav-link:hover::after { transform: scaleX(1); }
    .nav a.active { color: #15803d; }
    .dark .nav a.active { color: #4ade80; }
    .nav a.active::after { transform: scaleX(1); }
  </style>

  <!-- ===================== SCRIPTS ===================== -->
  <script>
    /* ---------- Active nav link ---------- */
    (function () {
      const path = window.location.pathname.replace(/\/$/, '') || '/';
      document.querySelectorAll('.nav a').forEach(link => {
        const href = link.getAttribute('href') || '';
        if (!href || href === '#') return;
        const clean = href.replace(/^\.\//, '').replace(/^\//, '');
        const isHome = (href === './' || href === '/') && (path === '/' || path === '');
        if (isHome || (clean && path.endsWith(clean))) {
          link.classList.add('active');
          link.setAttribute('aria-current', 'page');
        }
      });
    })();

    /* ---------- Mobile menu toggle ---------- */
    (function () {
      const btn  = document.getElementById('mobile-menu-btn');
      const menu = document.getElementById('mobile-menu');
      if (!btn || !menu) return;
      btn.addEventListener('click', function () {
        const isOpen = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!isOpen));
      });
    })();

    /* ---------- Dark mode toggle ---------- */
    (function () {
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const stored = localStorage.getItem('color-theme');

      function paintIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('.theme-icon-dark').forEach(el => el.classList.toggle('hidden', isDark));
        document.querySelectorAll('.theme-icon-light').forEach(el => el.classList.toggle('hidden', !isDark));
      }

      if (stored === 'dark' || (!stored && prefersDark)) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
      paintIcons();

      function toggleTheme() {
        if (document.documentElement.classList.contains('dark')) {
          document.documentElement.classList.remove('dark');
          localStorage.setItem('color-theme', 'light');
        } else {
          document.documentElement.classList.add('dark');
          localStorage.setItem('color-theme', 'dark');
        }
        paintIcons();
      }

      document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
    })();

    /* ---------- Live Open/Closed status ---------- */
    (function () {
      const dot  = document.getElementById('utility-status-dot');
      const text = document.getElementById('utility-status-text');
      if (!dot || !text) return;

      function updateStatus() {
        const now = new Date();
        const day = now.getDay();
        const hour = now.getHours() + now.getMinutes() / 60;

        let open = false;
        if (day === 0) {
          open = hour >= 9 && hour < 15;
        } else {
          open = hour >= 9 && hour < 17;
        }

        if (open) {
          dot.className = 'inline-block w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_rgba(110,231,183,0.8)]';
          text.textContent = 'Open Now';
        } else {
          dot.className = 'inline-block w-1.5 h-1.5 rounded-full bg-red-400 shadow-[0_0_8px_rgba(248,113,113,0.8)]';
          text.textContent = 'Closed';
        }
      }

      updateStatus();
      setInterval(updateStatus, 60 * 1000);
    })();
  </script>
</header>