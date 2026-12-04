<?php include_once("php/db.php");
include_once('./include/head.php'); ?>
<link rel="stylesheet" href="filter/css/style.css">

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

        /* --- Carousel slides must be positioned absolutely so each image
               fills the frame — Flowbite toggles .hidden on the wrapper --- */
        [data-carousel-item] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        [data-carousel-item] img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }
    </style>

    <div class="banner relative">
        <h2 class="banner__header absolute top-1/2">
            <span></span>
            <span></span>
            <span></span>
            <span></span>Gallery
        </h2>
    </div>

    <main class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">

            <!-- ==============================
                 CAROUSEL 1 — The Gables
                 ============================== -->
            <div class="relative w-full" data-carousel="slide" data-carousel-interval="3500" id="carousel-gables">
                <h4 class="text-center py-1 font-bold text-2xl uppercase pb-10">The Gables</h4>
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96 bg-gray-100 dark:bg-gray-800">
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/g3.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/g2.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/1.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="./img/gallery/2.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/3.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/4.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/5.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/g1.jpg" alt="The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/gallery/g4.jpg" alt="The Gables">
                    </div>
                </div>
                <button type="button" class="absolute top-10 left-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-10 right-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>

            <!-- ==============================
                 CAROUSEL 2 — Christmas Event Gallery
                 ============================== -->
            <div class="relative w-full" data-carousel="slide" data-carousel-interval="3500" id="carousel-christmas">
                <h4 class="text-center py-1 font-bold text-2xl uppercase pb-10">Christmas Event Gallery</h4>
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96 bg-gray-100 dark:bg-gray-800">
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/chris5.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/chris2.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/chris1.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/28.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="./img/christmas/29.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/30.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/31.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/32.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/chris6.jpg" alt="Christmas event">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/christmas/chris4.jpg" alt="Christmas event">
                    </div>
                </div>
                <button type="button" class="absolute top-10 left-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-10 right-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>

            <!-- ==============================
                 CAROUSEL 3 — IShowSpeed
                 ============================== -->
            <div class="relative w-full" data-carousel="slide" data-carousel-interval="3500" id="carousel-ishowspeed">
                <h4 class="text-center py-1 font-bold text-2xl uppercase pb-10">Ishowspeed</h4>
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96 bg-gray-100 dark:bg-gray-800">
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/Ishowspeed/Ishowspeedatgables.jpg" alt="IShowSpeed at The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="./img/Ishowspeed/Ishowspeedatgables1.jpg" alt="IShowSpeed at The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/Ishowspeed/Ishowspeedatgables2.jpg" alt="IShowSpeed at The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/Ishowspeed/Ishowspeedatgables3.jpg" alt="IShowSpeed at The Gables">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/Ishowspeed/Ishowspeedatgables4.jpg" alt="IShowSpeed at The Gables">
                    </div>
                </div>
                <button type="button" class="absolute top-10 left-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-10 right-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>

            <!-- ==============================
                 CAROUSEL 4 — Valentines Day 2024
                 ============================== -->
            <div class="relative w-full" data-carousel="slide" data-carousel-interval="3500" id="carousel-valentines">
                <h4 class="text-center py-1 font-bold text-2xl uppercase pb-10">Valentines Day 2024</h4>
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96 bg-gray-100 dark:bg-gray-800">
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/valentines/54.jpg" alt="Valentines Day">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="./img/valentines/55.jpg" alt="Valentines Day">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/valentines/56.jpg" alt="Valentines Day">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/valentines/57.jpg" alt="Valentines Day">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./img/valentines/54.jpg" alt="Valentines Day">
                    </div>
                </div>
                <button type="button" class="absolute top-10 left-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-10 right-0 z-30 flex items-center justify-center h-[calc(100%-2.5rem)] px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/70 dark:bg-gray-800/70 group-hover:bg-white dark:group-hover:bg-gray-800 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 shadow-md transition">
                        <svg class="w-4 h-4 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>

        </div>
    </main>

    <br><br>

    <!-- ==============================
         FILTER GRID — View ALL Pictures
         ============================== -->
    <main class="max-w-7xl mx-auto our-portfolio-section ptb-100 px-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="text-center pb-2">
                        <hr>
                        <h4 class="text-center py-1 font-bold text-2xl uppercase pb-10">
                            View ALL Pictures
                            <hr>
                        </h4>
                    </div>

                    <div class="text-center pb-2">
                        <button type="button" class="filter-btn" data-mixitup-control data-filter=".furniture"><h5>The Gables</h5></button>
                        <button type="button" class="filter-btn" data-mixitup-control data-filter=".stores"><h5>Christmas Event Gallery</h5></button>
                        <button type="button" class="filter-btn" data-mixitup-control data-filter=".food"><h5>Valentines Day</h5></button>
                        <button type="button" class="filter-btn" data-mixitup-control data-filter=".banks"><h5>Winners</h5></button>
                        <button type="button" class="filter-btn" data-mixitup-control data-filter=".corporate"><h5>Corporate social responsibility</h5></button>
                    </div>

                    <br>

                    <div class="portfolio-container justify-content-center" id="MixItUp">

                        <!-- ===== Corporate social responsibility ===== -->
                        <div class="mix portfolio-item corporate" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/g1.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/g1.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item corporate" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/g2.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/g2.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item corporate" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/g3.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/g3.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item corporate" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/g4.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/g4.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>

                        <!-- ===== The Gables ===== -->
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/1.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/1.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/2.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/2.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/3.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/3.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/4.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/4.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/5.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/5.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/gallery/6.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/gallery/6.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>

                        <!-- ===== Christmas Event Gallery ===== -->
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris8.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris8.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris6.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris6.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris5.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris5.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris4.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris4.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris3.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris3.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris2.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris2.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/chris1.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/chris1.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/28.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/28.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/29.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/29.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/30.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/30.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item stores" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/christmas/31.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/christmas/31.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>

                        <!-- ===== Valentines Day ===== -->
                        <div class="mix portfolio-item food" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/valentines/54.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/valentines/54.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item food" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/valentines/55.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/valentines/55.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item food" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/valentines/56.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/valentines/56.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item food" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/valentines/57.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/valentines/57.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>

                        <!-- ===== Winners ===== -->
                        <div class="mix portfolio-item banks" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/winners/1.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/winners/1.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item banks" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/winners/2.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/winners/2.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item banks" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/winners/3.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/winners/3.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item banks" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/winners/4.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/winners/4.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>
                        <div class="mix portfolio-item banks" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                <a href="./img/winners/5.jpg" target="_blank">
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="./img/winners/5.jpg" alt="portfolio" />
                                    <div class="content-details fadeIn-bottom text-white"><h5 class="text-white mb-1"></h5><p></p></div>
                                </a>
                            </div>
                        </div>

                        <div class="gap"></div>
                        <div class="gap"></div>
                        <div class="gap"></div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- ==============================
         SCRIPTS
         - Flowbite (carousels + interactive components)
         - MixItUp (filter buttons)
         - Custom carousel init (guaranteed to run)
         ============================== -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.0.0/flowbite.min.js"></script>
    <script src="filter/js/mixitup.min.js"></script>

    <script>
        /* ============================================================
           CAROUSEL INIT — guaranteed, independent of Flowbite auto-init
           ============================================================ */
        (function () {
            function initCarousels() {
                // Flowbite 2.x exposes `Carousel` on window when loaded via UMD
                if (typeof window.Carousel === 'undefined' && typeof window.Flowbite === 'undefined') {
                    // Fallback: manual tiny carousel implementation
                    manualCarousels();
                    return;
                }

                // Try Flowbite's Carousel API
                try {
                    const FlowbiteCarousel = (window.Flowbite && window.Flowbite.Carousel) || window.Carousel;
                    if (FlowbiteCarousel) {
                        document.querySelectorAll('[data-carousel]').forEach(function (el) {
                            // Flowbite marks instances on the element; avoid double-init
                            if (el._carousel) return;
                            const instance = new FlowbiteCarousel(el, {
                                interval: parseInt(el.getAttribute('data-carousel-interval') || '3000', 10),
                                indicators: false
                            });
                            el._carousel = instance;
                        });
                        return;
                    }
                } catch (e) {
                    console.warn('Flowbite carousel init failed, using fallback', e);
                }

                manualCarousels();
            }

            /* Fallback: simple auto-rotate + prev/next for each [data-carousel] */
            function manualCarousels() {
                document.querySelectorAll('[data-carousel]').forEach(function (root) {
                    if (root._manualCarouselStarted) return;
                    root._manualCarouselStarted = true;

                    const items    = Array.from(root.querySelectorAll('[data-carousel-item]'));
                    if (!items.length) return;

                    const interval = parseInt(root.getAttribute('data-carousel-interval') || '3500', 10);
                    let index      = items.findIndex(el => el.getAttribute('data-carousel-item') === 'active');
                    if (index < 0) index = 0;

                    function show(i) {
                        items.forEach((el, idx) => {
                            if (idx === i) {
                                el.classList.remove('hidden');
                                el.setAttribute('data-carousel-item', 'active');
                            } else {
                                el.classList.add('hidden');
                                el.removeAttribute('data-carousel-item');
                                el.setAttribute('data-carousel-item', '');
                            }
                        });
                        index = i;
                    }

                    show(index);

                    const prevBtn = root.querySelector('[data-carousel-prev]');
                    const nextBtn = root.querySelector('[data-carousel-next]');

                    if (prevBtn) {
                        prevBtn.addEventListener('click', function () {
                            show((index - 1 + items.length) % items.length);
                        });
                    }
                    if (nextBtn) {
                        nextBtn.addEventListener('click', function () {
                            show((index + 1) % items.length);
                        });
                    }

                    let timer = setInterval(function () {
                        show((index + 1) % items.length);
                    }, interval);

                    // Pause on hover
                    root.addEventListener('mouseenter', () => clearInterval(timer));
                    root.addEventListener('mouseleave', function () {
                        clearInterval(timer);
                        timer = setInterval(function () {
                            show((index + 1) % items.length);
                        }, interval);
                    });
                });
            }

            // Run on DOMContentLoaded (or immediately if already loaded)
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCarousels);
            } else {
                initCarousels();
            }

            // Also retry on window load, in case Flowbite's UMD registers late
            window.addEventListener('load', function () {
                if (typeof window.Flowbite !== 'undefined' || typeof window.Carousel !== 'undefined') {
                    // Re-scan and swap fallback for real Flowbite if available
                    document.querySelectorAll('[data-carousel]').forEach(el => {
                        if (!el._carousel && (window.Flowbite && window.Flowbite.Carousel)) {
                            try {
                                el._carousel = new window.Flowbite.Carousel(el, {
                                    interval: parseInt(el.getAttribute('data-carousel-interval') || '3000', 10),
                                    indicators: false
                                });
                            } catch (e) { /* keep fallback */ }
                        }
                    });
                }
            });
        })();

        /* ============================================================
           MIXITUP — filter buttons
           ============================================================ */
        (function () {
            function startMix() {
                if (typeof mixitup === 'undefined') return;
                const container = document.getElementById('MixItUp');
                if (!container) return;
                mixitup(container, {
                    selectors: { target: '.mix' },
                    animation: { duration: 300 }
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', startMix);
            } else {
                startMix();
            }
        })();
    </script>

    <?php include_once('./include/footer.php'); ?>
</body>
</html>