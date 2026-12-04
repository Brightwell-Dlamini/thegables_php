<?php include_once("php/db.php");
include_once('./include/head.php'); ?>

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
            font-family: sans-serif;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        h2 {
            position: absolute;
            top: 50%;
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
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate1 2s linear infinite;
        }

        @keyframes animate1 {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        h2 span:nth-child(2) {
            position: absolute;
            top: 0;
            right: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate2 2s linear infinite;
            animation-delay: 1s;
        }

        @keyframes animate2 {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        h2 span:nth-child(3) {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate3 2s linear infinite;
        }

        @keyframes animate3 {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        h2 span:nth-child(4) {
            position: absolute;
            top: 0;
            left: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate4 2s linear infinite;
            animation-delay: 1s;
        }

        @keyframes animate4 {
            0% { transform: translateY(100%); }
            100% { transform: translateY(-100%); }
        }
    </style>

    <div class="banner relative">
        <h2 class="banner__header absolute top-1/2 whitespace-nowrap text-xl md:text-3xl">
            <span></span>
            <span></span>
            <span></span>
            <span></span>Frequently Asked Questions
        </h2>
    </div>

    <main class="max-w-5xl mx-auto p-5">

        <h3 class="mb-4 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white uppercase text-center">
            Frequently Asked Questions
            <hr class="w-48 h-1 mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-700">
        </h3>

        <div id="accordion-open" data-accordion="collapse" class="mt-5">
            <?php
            $counter = 1;
           $query = "SELECT * FROM faqs ORDER BY sort_order ASC, id ASC";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <h4 id="accordion-open-heading-<?php echo $counter ?>">
                    <button type="button"
                            class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 rounded-t-xl focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3"
                            data-accordion-target="#accordion-open-body-<?php echo $counter ?>"
                            aria-expanded="false"
                            aria-controls="accordion-open-body-<?php echo $counter ?>">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 me-2 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                            </svg>
                            <?php echo $row['header'] ?>
                        </span>
                        <svg data-accordion-icon class="w-3 h-3 shrink-0 transition-transform duration-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
                        </svg>
                    </button>
                </h4>
                <div id="accordion-open-body-<?php echo $counter ?>" class="hidden" aria-labelledby="accordion-open-heading-<?php echo $counter ?>">
                    <div class="p-5 border border-b-0 border-gray-200 dark:border-gray-700 dark:bg-gray-900">
                        <p class="mb-2 text-gray-500 dark:text-gray-400"><?php echo $row['content'] ?></p>
                    </div>
                </div>
                <?php $counter++; ?>
            <?php } ?>
        </div>
    </main>

    <?php include_once('./include/footer.php') ?>

    <!-- ============================================================
         SELF-CONTAINED FAQ ACCORDION — no Flowbite dependency
         Works regardless of what other JS loads or fails on the page.
         ============================================================ -->
    <script>
        (function () {
            function initAccordions() {
                document.querySelectorAll('[data-accordion="collapse"]').forEach(function (accordion) {
                    accordion.querySelectorAll('[data-accordion-target]').forEach(function (btn) {
                        // avoid double-binding
                        if (btn.dataset.accordionBound === '1') return;
                        btn.dataset.accordionBound = '1';

                        btn.addEventListener('click', function (e) {
                            e.preventDefault();

                            const targetSel = btn.getAttribute('data-accordion-target');
                            const target    = document.querySelector(targetSel);
                            if (!target) return;

                            const isOpen = !target.classList.contains('hidden');

                            // Close all siblings (collapse mode)
                            accordion.querySelectorAll('[data-accordion-target]').forEach(function (other) {
                                const otherSel = other.getAttribute('data-accordion-target');
                                const otherEl  = document.querySelector(otherSel);
                                if (!otherEl || otherEl === target) return;
                                otherEl.classList.add('hidden');
                                other.setAttribute('aria-expanded', 'false');
                                const icon = other.querySelector('[data-accordion-icon]');
                                if (icon) icon.style.transform = '';
                            });

                            // Toggle this one
                            if (isOpen) {
                                target.classList.add('hidden');
                                btn.setAttribute('aria-expanded', 'false');
                                const icon = btn.querySelector('[data-accordion-icon]');
                                if (icon) icon.style.transform = '';
                            } else {
                                target.classList.remove('hidden');
                                btn.setAttribute('aria-expanded', 'true');
                                const icon = btn.querySelector('[data-accordion-icon]');
                                if (icon) icon.style.transform = 'rotate(180deg)';
                            }
                        });
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAccordions);
            } else {
                initAccordions();
            }
        })();
    </script>
</body>
</html>