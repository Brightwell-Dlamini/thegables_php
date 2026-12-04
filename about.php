<?php 
require_once __DIR__ . '/php/db.php';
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
            <span></span>About Us
        </h2>
    </div>
    <main class="max-w-7xl mx-auto">
        <!-- Team Section -->
        <section class="py-12">

        </section>
        <div class="mt-5 ">
            <h3 class="bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-gray-500 text-4xl font-semibold py-8 text-center">
                Welcome to The Gables Shopping Center
            </h3>
            <p class="mb-5 text-center max-w-5xl mx-auto">
                The Gables Shopping Center is a retail and office development, situated in a superb, convenient location, close to two national parks. The center is in close proximity to Mbabane, Matsapha and Manzini. and is well connected with public transport and plenty of accommodation options in the vicinity.
                <br><br>
                The Gables Shopping Center is a value and convenience inspired shopping destination located in the heart of Shebas Rocks, Ezulwini in The Kingdom of Eswatini. Home to a variety of well-known convenient stores, restaurants, a cinema, banks and a variety of retail stores to make shopping more memorable!
                <br><br>
                The Gables Shopping Centre offers free and secure parking to shoppers with a total area of 24, 115.31 m² retail space and is home to over 96 stores. In addition to a vast array of local and international brands, the Shopping Centre has uniquely identified court areas that make easy shopping navigation, as well as exceptional access, location, and visibility. The architectural aspects of the Shopping Centre of choice demonstrate the Dutch Style architecture that sets the mood, sectioned with a commendable experience in finding all you need, to provide customers and Clients with a worthy experience.
                <br><br>
                Whether you're visiting for a romantic getaway, or a family vacation, The Gables Shopping Center provides a tranquil setting and top-notch facilities to cater to your every need. Experience the perfect combination of shopping, entertainment, and dining at The Gables Shopping Center.
                <br><br>
                With big brands in our corridors like Clicks, Pick n Pay, Woolworths, and Shoprite, you can be sure that shopping at The Gables is everything you can expect and more. If you want to explore the world of fashion where various shops are available with the latest trending fashion styles from around the globe, our Shopping Centre is the best shopping destination for you.
            </p>
            <hr class="pt-2">
            <div class="flex items-center justify-center flex-col">
                <h3 class="bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-gray-500 text-5xl font-semibold py-4 text-center">
                    Property Management
                </h3>
                <img src="./img/cbre-logo.png" alt="">
                <p class="py-5 text-center">We are the market leader in commercial real estate services and investments. <br> With services, insights and data that span every dimension of the industry, <br>we create solutions for clients of every size, in every sector and across Africa & the Middle East.</p>
            </div>
            <style>
                .bg-green {
                    background-color: #00B074;
                }

                .header-carousel img {

                    width: auto;
                    height: 765px;
                    object-fit: cover;
                }

                @media (max-width:320px) {
                    .header-carousel img {

                        width: auto;
                        height: 265px;
                        object-fit: cover;
                    }
                }

                .our-team {
                    text-align: center;
                    overflow: hidden;
                    position: relative;
                }

                .our-team img {
                    width: 100%;
                    height: auto;
                }

                .our-team .team-content {
                    width: 100%;
                    background: whitesmoke;
                    color: #000;
                    padding: 15px 0 10px 0;
                    position: absolute;
                    bottom: 0;
                    left: 0;
                    z-index: 1;
                    transition: all 0.3s ease 0s;
                }

                .our-team:hover .team-content {
                    padding-bottom: 40px;
                }

                .our-team .team-content:before,
                .our-team .team-content:after {
                    content: "";
                    width: 60%;
                    height: 38px;
                    background: whitesmoke;
                    position: absolute;
                    top: -18px;
                    transform: rotate(15deg);
                    z-index: -1;
                }

                .our-team .team-content:before {
                    left: -3%;
                }

                .our-team .team-content:after {
                    right: -3%;
                    transform: rotate(-15deg);
                }

                .our-team .title {
                    font-size: 20px;
                    font-weight: 600;
                    text-transform: capitalize;
                    margin: 0 0 3px 0;
                    position: relative;
                }

                .our-team .title:before,
                .our-team .title:after {
                    content: "";
                    width: 7px;
                    height: 93px;
                    background: #00b074;
                    position: absolute;
                    top: -70px;
                    z-index: -2;
                    transform: rotate(-74deg);
                }

                .our-team .title:before {
                    left: 32%;
                }

                .our-team .title:after {
                    right: 32%;
                    transform: rotate(74deg);
                }

                .our-team .post {
                    display: block;
                    font-size: 13px;
                    text-transform: capitalize;
                    margin-bottom: 8px;
                }

                .our-team .social-links {
                    list-style: none;
                    padding: 0 0 15px 0;
                    margin: 0;
                    position: absolute;
                    bottom: -40px;
                    right: 0;
                    left: 0;
                    transition: all 0.5s ease 0s;
                }

                .our-team:hover .social-links {
                    bottom: 2px;
                }

                .our-team .social-links li {
                    display: inline-block;
                }

                .our-team .social-links li a {
                    display: block;
                    font-size: 16px;
                    color: #00b074;
                    margin-right: 6px;
                    transition: all 0.5s ease 0s;
                }

                .our-team .social-links li:last-child a {
                    margin-right: 0;
                }

                .our-team .social-links li a:hover {
                    color: #2b9bff;
                }

                @media only screen and (max-width: 990px) {
                    .our-team {
                        margin-bottom: 30px;
                    }

                    .our-team .team-content:before,
                    .our-team .team-content:after {
                        height: 50px;
                        top: -24px;
                    }

                    .our-team .title:before,
                    .our-team .title:after {
                        top: -85px;
                        height: 102px;
                    }

                    .our-team .title:before {
                        left: 35%;
                    }

                    .our-team .title:after {
                        right: 35%;
                    }
                }

                @media only screen and (max-width: 767px) {

                    .our-team .team-content:before,
                    .our-team .team-content:after {
                        height: 75px;
                    }

                    .our-team .team-content:before {
                        transform: rotate(8deg);
                    }

                    .our-team .team-content:after {
                        transform: rotate(-8deg);
                    }

                    .our-team .title:before,
                    .our-team .title:after {
                        width: 10px;
                        top: -78px;
                        height: 102px;
                    }

                    .our-team .title:before {
                        left: 42.5%;
                        transform: rotate(-82deg);
                    }

                    .our-team .title:after {
                        right: 42.5%;
                        transform: rotate(82deg);
                    }
                }

                @media only screen and (max-width: 480px) {

                    .our-team .title:before,
                    .our-team .title:after {
                        top: -83px;
                    }
                }

                .site-heading h3 {
                    display: block;
                    font-weight: 700;
                    margin-bottom: 10px;
                    text-transform: uppercase;
                }

                .site-heading h3 span {
                    color: #00b074;
                }

                .site-heading h4 {
                    display: inline-block;
                    padding-bottom: 20px;
                    position: relative;
                    text-transform: capitalize;
                    z-index: 1;
                }

                .site-heading h4::before {
                    background: #00b074 none repeat scroll 0 0;
                    bottom: 0;
                    content: "";
                    height: 2px;
                    left: 50%;
                    margin-left: -25px;
                    position: absolute;
                    width: 50px;
                }

                .site-heading h3 span {
                    color: #00b074;
                }

                .site-heading {
                    margin-bottom: 60px;
                    overflow: hidden;
                    margin-top: -5px;
                }

                .cont {
                    border: 1px solid gray;
                    border-radius: 5px;
                    margin: 10px;

                }
            </style>
            <div>

                <section class="py-6 dark:bg-gray-800 dark:text-gray-100">
                    <div class="container p-4 mx-auto space-y-16 sm:p-10">
                        <div class="space-y-4">
                            <h4 class="bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-gray-500 text-5xl font-semibold py-4 text-center">
                                Meet Our Amazing Team
                            </h4>
                        </div>
                        <?php
                        // Fetch active team members
                        $teamMembers = [];
                        $teamResult = $conn->query("
                            SELECT name, role, email, phone, photo, bio
                            FROM team_members
                            WHERE is_active = 1
                            ORDER BY sort_order ASC, id ASC
                        ");
                        if ($teamResult) {
                            while ($row = $teamResult->fetch_assoc()) {
                                $teamMembers[] = $row;
                            }
                        }
                        ?>
                        <div class="grid w-full grid-cols-1 gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                            <?php if (empty($teamMembers)): ?>
                                <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                                    Team information coming soon.
                                </div>
                            <?php else: ?>
                                <?php foreach ($teamMembers as $member): ?>
                                    <div class="space-y-4">
                                        <?php if (!empty($member['photo'])): ?>
                                            <img alt="<?= e($member['name']) ?>"
                                                 class="object-cover w-full h-56 mx-auto mb-4 bg-center rounded-lg dark:bg-gray-500"
                                                 src="./img/team/<?= e($member['photo']) ?>">
                                        <?php else: ?>
                                            <div class="w-full h-56 mx-auto mb-4 bg-gradient-to-br from-green-100 to-emerald-50 dark:from-green-900/30 dark:to-emerald-900/30 rounded-lg flex items-center justify-center">
                                                <span class="text-4xl font-bold text-green-700/40 dark:text-green-400/40">
                                                    <?= e(strtoupper(substr($member['name'], 0, 1))) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex flex-col items-center text-center">
                                            <h4 class="text-xl font-semibold"><?= e($member['name']) ?></h4>
                                            <p class="text-sm dark:text-gray-400"><?= e($member['role']) ?></p>

                                            <?php if (!empty($member['email'])): ?>
                                                <a href="mailto:<?= e($member['email']) ?>"
                                                   class="text-xs text-green-400 whitespace-nowrap mt-1 break-all">
                                                    <?= e($member['email']) ?>
                                                </a>
                                            <?php endif; ?>

                                            <?php if (!empty($member['phone'])): ?>
                                                <p class="text-sm dark:text-gray-400 mt-1"><?= e($member['phone']) ?></p>
                                            <?php endif; ?>

                                            <?php if (!empty($member['bio'])): ?>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                                                    <?= e($member['bio']) ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <div class="max-w-7xl mx-auto">
            <img src="./img/cbre-slogan.png" class="w-screen" alt="">
        </div>
    </main>
    <?php include_once('./include/footer.php') ?>;
</body>