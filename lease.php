<?php include_once('./include/head.php') ?>
<?php include_once('./php/db.php'); ?>

<body>
    <?php include_once('./include/nav.php') ?>
    <main>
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
        <div class="banner relative">
            <h2 class="banner__header absolute top-1/2">
                <span></span>
                <span></span>
                <span></span>
                <span></span>Lease Space
            </h2>
        </div>
        <div class="max-w-4xl mx-auto p-5">
            <div class="flex flex-col items-center justify-center mb-5 mt-5">
                <h3 class="mb-4 text-2xl font-bold tracking-wide leading-none text-gray-500 md:text-5xl lg:text-4xl dark:text-white">
                    ALL ENQUIRES
                </h3>
                <hr class="w-48 h-1  mx-auto my-2 bg-gray-400 border-0 rounded md:my-2 dark:bg-gray-700">
                <p class="mt-5 font-semibold">If you're interested in leasing space at The Gables or have any general inquiries about park usage, bookable spaces, or in-mall advertising, please complete the form below. Our Leasing Team will promptly get in touch with you.</p>
            </div>
        </div>
        <div>
            <form class="max-w-4xl mx-auto p-5">
                <div class="pb-5">
                    <label for="countries" class="block mb-2 text-sm font-medium text-gray-500 dark:text-white">What is your enquiry about?</label>
                    <select id="countries" class="bg-green-50 border border-green-300 text-gray-500 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-green-700 dark:border-green-600 dark:placeholder-green-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500">
                        <option>General Enquiry</option>
                        <option>In Mall Advertising</option>
                        <!-- <option>Kiosk Enquiry</option> -->
                        <!-- <option>Waterfall City Park Enquiry</option> -->
                        <!-- <option>Exhibition Enquiry</option> -->
                        <!-- <option>SOOK Enquiry</option> -->
                        <option>Retail Space</option>
                    </select>
                </div>

                <div class="grid md:grid-cols-2 md:gap-6">
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" name="floating_first_name" id="floating_first_name" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-green-300 appearance-none dark:text-white dark:border-green-600 dark:focus:border-green-500 focus:outline-none focus:ring-0 focus:border-green-600 peer" placeholder=" " required />
                        <label for="floating_first_name" class="peer-focus:font-medium font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-green-600 peer-focus:dark:text-green-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">First name</label>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" name="floating_last_name" id="floating_last_name" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-green-300 appearance-none dark:text-white dark:border-green-600 dark:focus:border-green-500 focus:outline-none focus:ring-0 focus:border-green-600 peer" placeholder=" " required />
                        <label for="floating_last_name" class="peer-focus:font-medium font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-green-600 peer-focus:dark:text-green-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Last name</label>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 md:gap-6">
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" name="floating_phone" id="floating_phone" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-green-300 appearance-none dark:text-white dark:border-green-600 dark:focus:border-green-500 focus:outline-none focus:ring-0 focus:border-green-600 peer" placeholder=" " required />
                        <label for="floating_phone" class="peer-focus:font-medium font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-green-600 peer-focus:dark:text-green-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Phone number</label>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="email" name="floating_email" id="floating_email" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-green-300 appearance-none dark:text-white dark:border-green-600 dark:focus:border-green-500 focus:outline-none focus:ring-0 focus:border-green-600 peer" placeholder=" " required />
                        <label for="floating_email" class="peer-focus:font-medium font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-green-600 peer-focus:dark:text-green-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email address</label>
                    </div>
                </div>
                <div class="grid md:grid-cols-1 md:gap-6">
                    <div class="relative z-0 w-full mb-5 group">
                        <textarea type="text" name="floating_company" id="floating_company" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-green-300 appearance-none dark:text-white dark:border-green-600 dark:focus:border-green-500 focus:outline-none focus:ring-0 focus:border-green-600 peer" placeholder=" " required></textarea>
                        <label for="floating_company" class="peer-focus:font-medium font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-green-600 peer-focus:dark:text-green-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Briefly explain your enquiry(optional)</label>
                    </div>
                </div>
                <button type="submit" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Submit Enquiry</button>
            </form>

        </div>
    </main>
    <?php include_once('./include/footer.php') ?>

</body>

</html>