<?php
include_once("php/db.php");
include_once('./include/head.php');
?>

<body>
    <?php include_once('./include/nav.php'); ?>

    <style>
        .banner {
            height: 900px;
            background-image: url('./img/thegables-entrance.jpg');
            min-width: 100vw;
            max-height: 40vh;
            margin: 0;
            padding: 0;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }
        h2.banner__header {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #f5f5f5;
            padding: 30px 60px;
            font-size: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .5);
            overflow: hidden;
        }
        h2.banner__header:before {
            content: '';
            position: absolute;
            top: 2px; left: 2px; bottom: 2px;
            width: 50%;
            background: rgba(255, 255, 255, 0.05);
        }
        h2.banner__header span:nth-child(1) {
            position: absolute; top: 0; left: 0; width: 100%; height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate1 2s linear infinite;
        }
        @keyframes animate1 { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
        h2.banner__header span:nth-child(2) {
            position: absolute; top: 0; right: 0; width: 2px; height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate2 2s linear infinite; animation-delay: 1s;
        }
        @keyframes animate2 { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }
        h2.banner__header span:nth-child(3) {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate3 2s linear infinite;
        }
        @keyframes animate3 { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        h2.banner__header span:nth-child(4) {
            position: absolute; top: 0; left: 0; width: 2px; height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate4 2s linear infinite; animation-delay: 1s;
        }
        @keyframes animate4 { 0% { transform: translateY(100%); } 100% { transform: translateY(-100%); } }

        .gables-faq-item.is-open {
            border-color: rgb(134 239 172 / 0.6);
            box-shadow: 0 12px 40px -12px rgba(36, 92, 69, 0.15);
        }
        .gables-faq-item.is-open .gables-faq-icon {
            transform: rotate(45deg);
            background: rgb(220 252 231);
            color: rgb(21 128 61);
        }
        .dark .gables-faq-item.is-open .gables-faq-icon {
            background: rgb(20 83 45 / 0.5);
            color: rgb(134 239 172);
        }
    </style>

    <div class="banner relative">
        <h2 class="banner__header absolute top-1/2 whitespace-nowrap text-xl md:text-3xl">
            <span></span><span></span><span></span><span></span>Frequently Asked Questions
        </h2>
    </div>

    <main class="relative py-16 md:py-20">
        <div class="absolute inset-0 bg-gradient-to-b from-white via-green-50/30 to-white dark:from-gray-900 dark:via-gray-900 dark:to-gray-900 pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12">
                <p class="text-xs font-semibold tracking-[0.25em] uppercase text-green-700 dark:text-green-400 mb-3">Support</p>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold tracking-tight text-gray-800 dark:text-white">
                    Frequently asked questions
                </h1>
                <p class="mt-3 text-gray-500 dark:text-gray-400 text-sm md:text-base max-w-md mx-auto">
                    Clear answers to the questions visitors ask most often.
                </p>
                <div class="mt-5 flex items-center justify-center gap-2">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-green-500"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-green-500"></span>
                </div>
            </div>

            <div class="gables-faq-list space-y-3" data-gables-faq>
                <?php
                $counter = 1;
                $query = "SELECT * FROM faqs ORDER BY sort_order ASC, id ASC";
                $result = mysqli_query($conn, $query);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $num = str_pad((string)$counter, 2, '0', STR_PAD_LEFT);
                        $header = htmlspecialchars($row['header'] ?? '', ENT_QUOTES, 'UTF-8');
                        $body = nl2br(htmlspecialchars($row['content'] ?? '', ENT_QUOTES, 'UTF-8'));
                ?>
                <div class="gables-faq-item group rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_-8px_rgba(36,92,69,0.12)] transition-shadow duration-300 overflow-hidden">
                    <button type="button" class="gables-faq-trigger w-full flex items-center gap-4 p-5 md:p-6 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500/40 focus-visible:ring-offset-2 rounded-2xl" aria-expanded="false">
                        <span class="flex-shrink-0 w-9 h-9 rounded-xl bg-green-50 dark:bg-green-900/40 text-green-700 dark:text-green-400 flex items-center justify-center text-sm font-bold"><?php echo $num; ?></span>
                        <span class="flex-1 font-semibold text-gray-800 dark:text-gray-100 text-[15px] md:text-base leading-snug"><?php echo $header; ?></span>
                        <span class="gables-faq-icon flex-shrink-0 w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-700 flex items-center justify-center transition-transform duration-300">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6"/></svg>
                        </span>
                    </button>
                    <div class="gables-faq-panel" style="max-height:0; overflow:hidden; transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1);">
                        <div class="px-5 md:px-6 pb-5 md:pb-6 pt-0">
                            <div class="pl-[52px] text-gray-600 dark:text-gray-300 text-sm md:text-[15px] leading-relaxed border-l-2 border-green-200 dark:border-green-800 ml-4 md:ml-0">
                                <?php echo $body; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                        $counter++;
                    }
                }
                ?>
            </div>

            <div class="mt-14 text-center rounded-2xl bg-gradient-to-br from-green-50 to-white dark:from-green-900/20 dark:to-gray-800 border border-green-100 dark:border-green-800/40 p-8 md:p-10">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Still need help?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5 max-w-sm mx-auto">Our team is happy to assist with any further questions about The Gables.</p>
                <a href="contact.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-green-700 hover:bg-green-800 text-white text-sm font-medium shadow-lg shadow-green-700/20 transition-all hover:-translate-y-0.5">
                    Contact management
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </main>

    <?php include_once('./include/footer.php'); ?>

    <script>
    (function () {
      function initGablesFaq() {
        document.querySelectorAll('[data-gables-faq]').forEach(function (list) {
          list.querySelectorAll('.gables-faq-trigger').forEach(function (btn) {
            if (btn.dataset.bound === '1') return;
            btn.dataset.bound = '1';
            btn.addEventListener('click', function () {
              var item = btn.closest('.gables-faq-item');
              var panel = item.querySelector('.gables-faq-panel');
              var isOpen = item.classList.contains('is-open');
              list.querySelectorAll('.gables-faq-item.is-open').forEach(function (other) {
                if (other === item) return;
                other.classList.remove('is-open');
                other.querySelector('.gables-faq-trigger').setAttribute('aria-expanded', 'false');
                other.querySelector('.gables-faq-panel').style.maxHeight = '0';
              });
              if (isOpen) {
                item.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
                panel.style.maxHeight = '0';
              } else {
                item.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
                panel.style.maxHeight = panel.scrollHeight + 'px';
              }
            });
          });
        });
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGablesFaq);
      } else {
        initGablesFaq();
      }
    })();
    </script>
</body>
</html>
