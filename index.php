<?php
include_once('./include/head.php') ?>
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
        <div id="default-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative w-full max-w-7xl max-h-full">
                <div class="relative bg-white rounded-lg dark:bg-gray-800">
                    <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">The Gables Shopping Center Map</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="default-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-6 space-y-6 "><img src="./img/aMap.png" alt="" class="w-full h-auto"></div>
                    <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-600">
                        <button data-modal-hide="default-modal" type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Close</button>
                    </div>
                </div>
            </div>
        </div>

<!-- Video Hero Start -->
<div class="relative w-full h-[75vh] sm:h-[80vh] md:h-[85vh] lg:h-screen overflow-hidden">
    <video class="absolute top-0 left-0 w-full h-full object-cover"
           src="./videos/hero-video.mp4"
           autoplay muted loop playsinline preload="auto">
        Your browser does not support the video tag.
    </video>
    <div class="absolute inset-0 bg-black/40"></div>
   <div class="absolute inset-x-2 sm:inset-x-6 lg:inset-x-[5%] top-2/3 py-5 text-center">
  <div class="col-lg-12 text-center">
    <h2 style="font-size: clamp(17px, 4.5vw, 38px); white-space: normal; width: 100%; max-width: 100%; margin: 0 auto; padding: 18px 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" class="banner__header font-extrabold">
      <span></span><span></span><span></span><span></span>Welcome to the Gables Shopping Center
    </h2>
  </div>
</div>
</div>
<!-- Video Hero End -->

        <div class="max-w-7xl mx-auto p-5">
            <?php include_once('./include/premium_logo_section.php'); ?>

            <!-- Icons start -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 items-stretch justify-center mt-10 mx-auto">
                <a href="./directory2.php" class="border border-green-500 p-2">
                    <div class="flex flex-col items-center justify-center">
                        <img src="/img/stores.png" alt="">
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Our Stores</h3>
                    </div>
                </a>
                <div class="flex flex-col items-center relative justify-center border border-green-500 cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                    <img src="/img/aVector.png" alt="">
                    <h3 class="text-lg md:text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500 pt-3 text-center" style="white-space: nowrap;">Shopping Center Map</h3>
                </div>
                <a href="https://www.facebook.com/profile.php?id=61556342766793" class="border border-green-500 p-2">
                    <div class="flex flex-col items-center justify-center">
                        <img src="/img/promos.png" alt="">
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Promotions</h3>
                    </div>
                </a>
                <a href="./events.php" class="border border-green-500 p-2">
                    <div class="flex flex-col items-center justify-center">
                        <img src="/img/events.png" alt="">
                        <h3 class="text-2xl font-semibold text-gray-500 dark:text-white hover:text-green-500">Events</h3>
                    </div>
                </a>
            </div>
            <!-- Icons end -->

            <?php include_once('./include/premium_faq_section.php'); ?>
        </div>
    </main>

    <?php include_once('./include/footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.0.0/flowbite.min.js"></script>
    <script src="AddedClass/vendor/jquery/jquery.min.js"></script>
    <script src="AddedClass/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/popup.js"></script>
    <script src="assets/js/custom.js"></script>

    <?php include_once('./include/premium_sections_assets.php'); ?>
</body>
</html>
