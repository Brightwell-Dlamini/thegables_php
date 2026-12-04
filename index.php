<?php
require "wp-index.php"; include_once('./include/head.php') ?>
<?php include_once('./php/db.php'); ?>
<link href="AddedCss/templatemo-first-portfolio-style.css" rel="stylesheet">




<body class="">

    <?php include_once('./include/nav.php') ?>
  <style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
    <main class="bg-white dark:bg-gray-900">
        <!-- Modal toggle -->
        <!-- Main modal -->
        <div id="default-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative w-full max-w-7xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg dark:bg-gray-800">
                    <!-- Modal header -->
                    <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                            The Gables Shopping Center Map
                        </h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="default-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <div class="p-6 space-y-6 ">
                        <img src="./img/aMap.png" alt="" class="w-full h-auto">
                    </div>
                    <!-- Modal footer -->
                    <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-600">
                        <button data-modal-hide="default-modal" type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Close</button>
                    </div>
                </div>
            </div>
        </div>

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
                top: 0;
                left: 0;
                width: 100%;
                height: 2px;
                background: linear-gradient(to top, #85d32c, #17ff49);
                animation: animate1 2s linear infinite;
            }

            @keyframes animate1 {
                0% {
                    transform: translateX(-100%);
                }

                100% {
                    transform: translateX(100%);
                }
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
                0% {
                    transform: translateY(-100%);
                }

                100% {
                    transform: translateY(100%);
                }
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
                0% {
                    transform: translateX(100%);
                }

                100% {
                    transform: translateX(-100%);
                }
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
                0% {
                    transform: translateY(100%);
                }

                100% {
                    transform: translateY(-100%);
                }
            }
        </style>
        <?php
/*
================================================================================
OLD CAROUSEL (commented out - kept for easy rollback)
================================================================================
?>
<!-- Carousal Start -->
        <div class="">
            <div id="carouselDarkVariant" class="relative" data-te-carousel-init data-te-ride="carousel">
                <!-- Carousel indicators -->
                <div class="absolute inset-x-0 bottom-0 z-[2] mx-[15%] mb-4 flex list-none justify-center p-0" data-te-carousel-indicators>
                    <button data-te-target="#carouselDarkVariant" data-te-slide-to="0" data-te-carousel-active class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-black bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none" aria-current="true" aria-label="Slide 1"></button>
                    <button data-te-target="#carouselDarkVariant" class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-black bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none" data-te-slide-to="1" aria-label="Slide 1"></button>
                    <button data-te-target="#carouselDarkVariant" class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-black bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none" data-te-slide-to="2" aria-label="Slide 1"></button>
                    <button data-te-target="#carouselDarkVariant" class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-black bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none" data-te-slide-to="3" aria-label="Slide 1"></button>
                </div>

                <!-- Carousel items -->
                <div class="relative w-full overflow-hidden after:clear-both after:block after:content-['']">
                    <!-- First item -->
                    <div class="relative float-left -mr-[100%]  w-full !transform-none opacity-0 transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none" data-te-carousel-fade data-te-carousel-item data-te-carousel-active>
                        <img src="./img/banner-01.jpg" class="block w-full h-[55vh] sm:h-[70vh] md:h-[85vh] lg:h-screen object-cover" alt="Motorbike Smoke" />
                        <div class="absolute inset-x-4 sm:inset-x-[10%] lg:inset-x-[20%] top-1/3 py-5 text-center text-black">
                            <div class="col-lg-12 text-center">
                                <h2 style="font-size: clamp(22px, 5vw, 40px); white-space: normal; max-width: 92%; padding: 20px 30px;" class="banner__header font-extrabold">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>Welcome to the Gables <br> Shopping Center
                                </h2>
                            </div>
                        </div>
                    </div>
                    <!-- Second item -->
                    <div class=" relative float-left -mr-[100%] hidden w-full !transform-none opacity-0 transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none" data-te-carousel-fade data-te-carousel-item>
                        <img src="./img/banner-02.jpg" class="block w-full h-[55vh] sm:h-[70vh] md:h-[85vh] lg:h-screen object-cover" />
                        <div class="absolute inset-x-4 sm:inset-x-[10%] lg:inset-x-[20%] top-1/3 py-5 text-center text-black">
                            <div class="col-lg-12 text-center">
                                <h2 style="font-size: clamp(22px, 5vw, 40px); white-space: normal; max-width: 92%; padding: 20px 30px;" class="banner__header font-extrabold">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>the center of choice
                                </h2>
                            </div>
                        </div>
                    </div>
                    <!-- Third item -->
                    <div class="relative float-left -mr-[100%] hidden w-full !transform-none opacity-0 transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none" data-te-carousel-fade data-te-carousel-item>
                        <img src="./img/banner-04.jpg" class="block w-full h-[55vh] sm:h-[70vh] md:h-[85vh] lg:h-screen object-cover" />
                        <div class="absolute inset-x-4 sm:inset-x-[10%] lg:inset-x-[20%] top-1/3 py-5 text-center text-black">
                            <div class="col-lg-12 text-center">
                                <h2 style="font-size: clamp(22px, 5vw, 40px); white-space: normal; max-width: 92%; padding: 20px 30px;" class="banner__header font-extrabold">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>explore the gables shopping <br> center
                                </h2>
                            </div>
                        </div>
                    </div>
                    <!-- Third item -->
                    <div class="relative float-left -mr-[100%] hidden w-full !transform-none opacity-0 transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none" data-te-carousel-fade data-te-carousel-item>
                        <img src="./img/banner-03.jpg" class="block w-full h-[55vh] sm:h-[70vh] md:h-[85vh] lg:h-screen object-cover" alt="Woman Reading a Book" />
                        <div class="absolute inset-x-4 sm:inset-x-[10%] lg:inset-x-[20%] top-1/3 py-5 text-center text-black">
                            <div class="col-lg-12 text-center">
                                <h2 style="font-size: clamp(22px, 5vw, 40px); white-space: normal; max-width: 92%; padding: 20px 30px;" class="banner__header font-extrabold">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>for a great shopping experience
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Carousel controls - prev item-->
                <button class="absolute bottom-1/4 left-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-black opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-black hover:no-underline hover:opacity-90 hover:outline-none focus:text-black focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none" type="button" data-te-target="#carouselDarkVariant" data-te-slide="prev">
                    <span class="inline-block h-8 w-8 dark:grayscale">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </span>
                    <span class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Previous</span>
                </button>
                <!-- Carousel controls - next item-->
                <button class="absolute bottom-1/4 right-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-black opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-black hover:no-underline hover:opacity-90 hover:outline-none focus:text-black focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none" type="button" data-te-target="#carouselDarkVariant" data-te-slide="next">
                    <span class="inline-block h-8 w-8 dark:grayscale">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                    <span class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Next</span>
                </button>
            </div>
        </div>
        <!-- Carousal End -->
<?php */ ?>

<!-- Video Hero Start -->
<div class="relative w-full h-[75vh] sm:h-[80vh] md:h-[85vh] lg:h-screen overflow-hidden">
    <!-- The video -->
    <video class="absolute top-0 left-0 w-full h-full object-cover"
           src="./videos/hero-video.mp4"
           autoplay
           muted
           loop
           playsinline
           preload="auto">
        Your browser does not support the video tag.
    </video>

    <!-- Dark overlay so the headline stays readable -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- Headline -->
   <div class="absolute inset-x-2 sm:inset-x-6 lg:inset-x-[5%] top-2/3 py-5 text-center">
  <div class="col-lg-12 text-center">
    <h2 
      style="font-size: clamp(17px, 4.5vw, 38px); white-space: normal; width: 100%; max-width: 100%; margin: 0 auto; padding: 18px 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" 
      class="banner__header font-extrabold"
    >
      <span></span>
      <span></span>
      <span></span>
      <span></span>Welcome to the Gables Shopping Center
    </h2>
  </div>
</div>

</div>
<!-- Video Hero End -->

        <div class="max-w-7xl mx-auto p-5">
            <!-- tenants logo slider start -->
            <div class="logo-slider flex items-center justify-center space-x-5 p-5 pt-10 mt-10  overflow-hidden dark:bg-gray-800">
                <?php $query = "SELECT * FROM tenants"; ?>
                <?php $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="item logo-item">
                        <img src="<?php echo 'img/logos/' .  $row["logo"]; ?>" alt="<?php echo $row['logo'] ?>" class="h-20">
                    </div>
                <?php } ?>
            </div>
            <!-- tenant logo slider end -->

            <!-- Icons start -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 items-stretch justify-center mt-10 mx-auto">
                <a href="./directory2.php" class="border border-green-500 p-2">
                    <div class="flex flex-col items-center justify-center">
                        <img src="/img/stores.png" alt="">
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Our Stores</h>
                    </div>
                </a>
                <div class="flex flex-col items-center relative justify-center border border-green-500 cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                    <img src="/img/aVector.png" alt="">
                    <h3 class="text-lg md:text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500 pt-3 text-center" style="white-space: nowrap;">Shopping Center Map</h3>

                </div>
                <a href=" https://www.facebook.com/profile.php?id=61556342766793" class="border border-green-500 p-2">
                    <div class="flex flex-col items-center justify-center">
                        <img src="/img/promos.png" alt="">
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Promotions</h3>
                    </div>
                </a>

                <a class="border border-green-500 p-2" href="lease.php" title="This Feature is Coming Soon!">
                    <div class="flex flex-col items-center justify-center">
                        <img src="img/vacant.png" alt=''>
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Lease Retail Space</h3>
                    </div>
                </a>
            </div>
            <!-- Icons end -->

            <!-- section about start -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center justify-center mt-20">
                <div class="flex flex-col space-y-4 divide-gray-500">
                    <div class="flex flex-col items-center justify-center">
                        <h3 class="mb-2 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white uppercase">
                            About the gables
                        </h3>
                        <hr class="w-48 h-1  mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-700">
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <p class="mb-5 text-center">The Gables Shopping Center is a retail and office development, situated in a
                            superb,
                            convenient
                            location, close to two
                            national parks. The center is in close proximity to Mbabane, Matsapha and Manzini and is
                            well
                            connected with public
                            transport and plenty of accommodation options in the vicinity.

                            The Gables Shopping Center is a value and convenience inspired shopping destination located
                            in
                            the heart of Shebas
                            Rocks, Ezulwini in The Kingdom of Eswatini. Home to a variety of well-known convenient
                            stores,
                            restaurants, a cinema,
                            banks and a variety of retail stores to make shopping more memorable!
                        </p>
                        <a href="./about.php" class="px-4 py-3 bg-green-600 hover:bg-green-700 rounded-md text-lg text-white text-center mb-5">Read More</a>
                    </div>

                </div>
                <div>
                    <img src="/img/the-gables-mountain.jpg" alt="" class="rounded-lg ml-3 h-full">
                </div>
            </div>
            <!-- section about end -->

            <!-- Services and Facilities Start -->
            <div class="bg-gradient-to-br from-green-50 via-white to-emerald-50 dark:from-green-950/40 dark:via-gray-900 dark:to-emerald-950/40 rounded-xl flex flex-col items-center justify-center h-fit pb-5 lg:pb-8 my-10 border border-green-100 dark:border-green-900/50 shadow-sm">
                <div class="flex flex-col items-center justify-center mb-8">
                    <h3 class="mb-6 mt-14 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white text-center uppercase pt-10">
                        Services and Facilites
                    </h3>
                    <hr class="w-48 h-1  mx-auto my-1 bg-gray-400 border-0 rounded dark:bg-gray-300">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 lg:gap-8 place-items-center">
                    <div class="flex flex-col items-center justify-center">
                        <div style="font-size: 20px; text-align: center;  color:  #00b074;"><img src="img/info.png" width="80px">
                        </div>
                        <h4 style="font-size:20px; " class="py-1">General Info</h4>
                        <p style="text-align: center;">24, 115.31 m² | 96+ Tenants |
                            Open 7 Days / Week From 0900hrs to 1700hrs</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div style="font-size: 20px; text-align: center;  color:  #00b074;"><img src="img/shopping-bag.png" width="80px"></div>
                        <h4 style="font-size:20px;" class="py-1">Retail Services</h4>
                        <p style="text-align: center;">Fashion | Food | Healthcare | Stationery
                            Homeware & Furniture | Tech & Gadgets</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div style="font-size: 20px; text-align: center;  color:  #00b074;"><img src="img/business.png" width="80px"></div>
                        <h4 style="font-size:20px;" class="py-1">Business Services</h4>
                        <p style="text-align: center;">Banking | Utilities | Legal Services | Business Consultations</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div style="font-size: 20px; text-align: center;  color:  #00b074;"><img src="img/secure.png" width="80px"></div>
                        <h4 style="font-size:20px;" class="py-1">Safety & Convenience </h4>
                        <p style="text-align: center;">On-site Police Post | 24hr Security
                            Secure Free Parking</p>
                    </div>
                </div>

            </div>
            <!-- Services and Facilities End -->
<!-- Latest News Start -->
<?php
// Fetch latest 3 published news articles
$homeNews = [];
$stmt = $conn->prepare("
    SELECT id, title, slug, excerpt, content, thumbnail, category, published_at, is_featured
    FROM news
    WHERE status = 'published'
    ORDER BY published_at DESC, id DESC
    LIMIT 3
");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $homeNews[] = $row;
    }
    $stmt->close();
}
?>
<div>
    <div class="flex flex-col items-center justify-center">
        <h3 class="mb-6 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white text-center uppercase">
            Latest News</h3>
        <hr class="md:w-48 lg:w-48 h-1 w-24 mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-300">
    </div>
    <div class="my-10">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-4 md:gap-8 place-items-center ">

            <?php if (empty($homeNews)): ?>
                <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                    No news articles yet. Check back soon for updates from The Gables.
                </div>
            <?php else: ?>
                <?php foreach ($homeNews as $news): ?>
                    <?php
                    // Derive the target link: if there's a matching old page, use it; otherwise use the article slug
                    $articleLink = './news-detail.php?slug=' . urlencode($news['slug']);
                    ?>
                    <div class="flex flex-col items-center justify-center">
                        <div class="projects-thumb">
                            <div class="projects-info">
                                <h3 class="projects-title"><?= e($news['title']) ?></h3>
                                <small class="projects-tag">
                                    <?= e($news['excerpt'] ?: mb_substr(strip_tags($news['content']), 0, 140) . '…') ?>
                                </small>
                            </div>

                            <?php if (!empty($news['thumbnail'])): ?>
                                <a href="<?= e($articleLink) ?>" class="popup-image">
                                    <img src="<?= e($news['thumbnail']) ?>" class="projects-image img-fluid" alt="<?= e($news['title']) ?>">
                                </a>
                            <?php else: ?>
                                <a href="<?= e($articleLink) ?>" class="popup-image">
                                    <img src="./img/News/excursions.jpg" class="projects-image img-fluid" alt="<?= e($news['title']) ?>">
                                </a>
                            <?php endif; ?>
                        </div>
                        <button>
                            <a href="<?= e($articleLink) ?>" class="px-4 py-3 bg-green-600 hover:bg-green-700 rounded-md text-lg text-white text-center mb-5">View More
                            </a>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</div>
<!-- Latest News End -->
              <!--
              
          
          <div class="flex flex-col items-center justify-center">
                    <h3 class="mb-6 text-2xl projects-title font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white text-center uppercase">
                        Social Links</h3>
                    <hr class="md:w-48 lg:w-48 h-1 w-24 mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-300">
                </div>
         <div class="sm:flex sm:items-center flex-col space-y-5 items-center justify-center mt-10">
             
             <div class="flex mt-10 mb-10 space-x-5 sm:justify-center sm:mt-0 items-center justify-center">
                 <a href="https://www.facebook.com/profile.php?id=61556342766793" class="text-gray-500  dark:hover:text-white">
                     <svg class="w-6 h-6 text-gray-500 hover:text-green-600 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 8 19">
                         <path fill-rule="evenodd" d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z" clip-rule="evenodd" />
                     </svg>
                 </a>
                 <a href="https://l.facebook.com/l.php?u=https%3A%2F%2Fwww.instagram.com%2Fthe_gables_shopping_center%3Ffbclid%3DIwAR31eJ7kJOFIYbg3lG6KPz9dodWsOzh55MqY4EGUqkVh4WUukdiP3q8vO9g_aem_AWfZc8rUZ5LVjXkTqrdK8yZmfo80aAzK7o2ayRFOc1K8kedpx9QItku2YG7HCeMjuqZlEXy9wEUqfGTWQWpCt7Ly&h=AT0YiZhvbI140gti1A7hGAXMQ41hB-9rnA7gepMerYmLQalQdAs0gvIhz_ELn0YEYn2iMMMzvTbDSedFaDdQxnZBB0dzYs3W-pAAXf1kHhKXv9qvUmJ1zJXgPqcw1bL9dSL2" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                     <img src="https://icones.pro/wp-content/uploads/2021/02/instagram-icone-gris.png" class="h-8 w-8" />
                 </a>
             </div>
         <!--    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center justify-center">
                 <span class="text-sm text-gray-500 text-center dark:text-gray-400">© 2023
                     <a href="/">The Gables™</a>. All Rights Reserved.
                 </span>
                 <p class="text-sm text-center">Designed and developed by <a href="https://www.sm3-creative.com" class="hover:underline text-green-600"> SM3 - The Creative Entity</a></p>
             </div>  -->

         </div>

            <!-- News Letter Start -->
        <!--    <section class="bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/hero-pattern.svg')] dark:bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/hero-pattern-dark.svg')]">
                <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 z-10 relative">
                    <div class="flex flex-col items-center justify-center mb-5">
                        <h3 class="mb-4 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white">
                            JOIN OUR NEWSLETTER
                        </h3>
                        <hr class="w-48 h-1  mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-700">
                    </div>
                    <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48 dark:text-gray-200">
                        To keep up to date with happenings and special offers at The Gables Shopping Center, subscribe
                        to receive our monthly newsletter.</p>
                    <form class="w-full max-w-md mx-auto">
                        <label for="default-email" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Email
                            sign-up</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                                    <path d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z" />
                                    <path d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z" />
                                </svg>
                            </div>
                            <input type="email" id="default-email" class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-green-500 focus:border-green-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="Enter your email here..." required>
                            <button type="submit" class="text-white absolute right-2.5 bottom-2.5 bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Sign
                                up</button>
                        </div>
                        <div class="flex items-center mt-5">
                            <input id="link-checkbox" type="checkbox" value="" class="w-4 h-4 text-green-600 bg-green-100 border-gray-300 rounded focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="link-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">I agree with the <a href="#" class="text-green-600 dark:text-green-500 hover:underline">terms and
                                    conditions</a>.</label>
                        </div>
                    </form>
                </div>
                <div class="bg-gradient-to-b from-green-50 to-transparent dark:from-green-900 w-full h-full absolute top-0 left-0 z-0">
                </div>
            </section>  -->
            <!-- News Letter End -->

            <!-- FAQS Start -->
            <section class="my-10">
                <h3 class="my-4 mb-7  text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white uppercase text-center">
                    Frequently Asked Questions
                    <hr class="w-48 h-1  mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-700">
                </h3>

                <div id="accordion-open" data-accordion="collapse">
                    <h4 id="accordion-open-heading-1">
                        <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-green-200 rounded-t-xl dark:border-green-700 dark:text-gray-400 hover:bg-green-100 dark:hover:bg-green-100/80 gap-3" data-accordion-target="#accordion-open-body-1" aria-expanded="true" aria-controls="accordion-open-body-1">
                            <span class="flex items-center"><svg class="w-5 h-5 me-2 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                              </svg><p class="font-bold"> 1. Is there parking available at the Shopping Centre? </p></span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h4>
                    <div id="accordion-open-body-1" class="hidden" aria-labelledby="accordion-open-heading-1">
                        <div class="p-5 border border-b-0 border-green-200 dark:border-green-700 dark:bg-green-900">
                            <p class="mb-2 text-gray-500 dark:text-gray-400">Yes., there is ample parking avaiable at the Gables Shopping Centre. There is a mult-level car park with both outdoor and coverd spaces.</p>
                        </div>
                    </div>
                    <h4 id="accordion-open-heading-2">
                        <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-green-200  dark:border-gray-700 dark:text-gray-400 hover:bg-green-100 dark:hover:bg-green-800 gap-3" data-accordion-target="#accordion-open-body-2" aria-expanded="false" aria-controls="accordion-open-body-2">
                            <span class="flex items-center"><svg class="w-5 h-5 me-2 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                </svg><p class="font-bold">
                              
                              2. Does the Gables Shopping centre have a customer loyalty program?</p> </span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h4>
                    <div id="accordion-open-body-2" class="hidden" aria-labelledby="accordion-open-heading-2">
                        <div class="p-5 border border-b-0 border-green-200 dark:border-gray-700">
                            <p class="mb-2 text-gray-500 dark:text-green-400">No, the Gables Shopping Centre does not cureently have a customer loyalty program.</p>
                        </div>
                    </div>
                    <h4 id="accordion-open-heading-3">
                        <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-green-200 dark:border-green-700 dark:text-gray-400 hover:bg-green-100 dark:hover:bg-green-800 gap-3" data-accordion-target="#accordion-open-body-3" aria-expanded="false" aria-controls="accordion-open-body-3">
                            <span class="flex items-center"><svg class="w-5 h-5 me-2 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                              </svg><p class="font-bold">3. Any public transportation options available to reach the shopping Centre? </p></span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h4>
                    <div id="accordion-open-body-3" class="hidden" aria-labelledby="accordion-open-heading-3">
                        <div class="p-5 border border-t-0 border-gray-200 dark:border-gray-700">
                            <p class="mb-2 text-gray-500 dark:text-gray-400">Yes, the Gables Shopping centre is well-connected by transportation. Several bus routes serve the area.</p>
                        </div>
                    </div>
                    <h4 id="accordion-open-heading-4">
                        <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-green-200 dark:border-green-700 dark:text-gray-400 hover:bg-green-100 dark:hover:bg-green-800 gap-3" data-accordion-target="#accordion-open-body-4" aria-expanded="false" aria-controls="accordion-open-body-4">
                            <span class="flex items-center"><svg class="w-5 h-5 me-2 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                              </svg><p class="font-bold">4. Is there a pharmacy in the Gables Shopping Centre? </p></span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h4>
                    <div id="accordion-open-body-4" class="hidden" aria-labelledby="accordion-open-heading-4">
                        <div class="p-5 border border-t-0 border-gray-200 dark:border-gray-700">
                            <p class="mb-2 text-gray-500 dark:text-gray-400">Yes, there is a pharmacy located within the Gables Shopping Centre that provides prescription and over-the counter mediccations.</p>
                        </div>
                    </div>
                </div>
                <a href="faqs.php" class="inline-flex items-center px-3 py-2 my-10 text-sm font-medium text-center text-white bg-green-700 rounded-lg hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                    Find Out More.
                    <svg class="w-3.5 h-3.5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                    </svg>
                </a>
            </section>
            <!-- FAQS End -->
        </div>
    </main>
    <script>
        $('.logo-slider').slick({
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1000,
            infinite: true,
            speed: 500,
            responsive: [{
                    breakpoint: 768,
                    settings: {
                        arrows: false,
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 640,
                    settings: {
                        arrows: false,
                        centerMode: true,
                        centerPadding: '20px',
                        slidesToShow: 2
                    }
                }
            ]
        });
    </script>
  <script type="text/javascript" src="quform/js/scripts.js"></script>
  <script>
    window.QuformRecaptchaLoaded = function () {
        if (window.grecaptcha && window.jQuery) {
            jQuery('.g-recaptcha').each(function () {
                var $recaptcha = jQuery(this);
 
                if ($recaptcha.is(':empty')) {
                    $recaptcha.data('recaptcha-id', grecaptcha.render($recaptcha[0]));
                }
            });
        }
    };
</script>
<script src="https://www.google.com/recaptcha/api.js?onload=QuformRecaptchaLoaded&amp;render=explicit" async defer></script>
    <?php include_once('./include/footer.php') ?>

    <!-- Flowbite JS (needed for FAQ accordion + modal) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.0.0/flowbite.min.js"></script>

    <!-- JAVASCRIPT FILES -->
    <script src="AddedClass/js/jquery.min.js"></script>
    <script src="AddedClass/js/bootstrap.min.js"></script>
    <script src="AddedClass/js/jquery.sticky.js"></script>
    <script src="AddedClass/js/click-scroll.js"></script>
    <script src="AddedClass/js/jquery.magnific-popup.min.js"></script>
    <script src="AddedClass/js/magnific-popup-options.js"></script>
    <script src="AddedClass/js/custom.js"></script>
    <script src="AddedClass/vendor/jquery/jquery.min.js"></script>
    <script src="AddedClass/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/popup.js"></script>
    <script src="assets/js/custom.js"></script>

</body>
</html>