<?php
function safe_output($string) {
    // Convert to UTF-8 and encode special HTML characters
    return htmlspecialchars(mb_convert_encoding($string, 'UTF-8', 'auto'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
include_once("php/db.php");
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
        <h2 class="banner__header absolute top-1/2 whitespace-nowrap text-xl md:text-3xl">
            <span></span>
            <span></span>
            <span></span>
            <span></span>The Gables Stores
        </h2>
    </div>
please align the image size to be standard.  Please send me this code back with the corrections    <main class="max-w-7xl mx-auto"> 
        <div class="flex flex-col sm:flex-col lg:flex-row items-center justify-center mt-10 space-x-5 space-y-5 mb-10">
            <form action="post" class="">
                <div class="flex flex-col md:flex-row sm:flex-col  items-center justify-start  space-x-3 space-y-3">
                    <label for="stores" class="">Search category to view stores:</label>
                    <select name="stores" id="store" class="rounded-md px-5 py-2">
                        <option selected disabled>Store Categories</option>
                        <?php $category = $conn->query("SELECT * FROM categories");
                        while ($row = $category->fetch_assoc()) : ?>
                            <option value="<?php echo $row['id']; ?>"> <?php echo $row['category_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </form>
            <ul class="flex flex-wrap items-center justify-center divide-x" id="isotope-1">
                <li class="p-0 "> <a href='<?php echo "./directory2.php" ?>'>
                        <button type="button" class="bg-transparent p-2 theme-text-dark isotope-filter-item squared-filter-item uppercase" data-filter="isofa-A" data-isotope-group="alphabet">
                            ALL
                        </button>
                    </a></li>
                <?php
                // Define an array of stores
                $stores = "SELECT * FROM tenants";
                $result = mysqli_query($conn, $stores);
                // Check if any rows were returned
                if (mysqli_num_rows($result) > 0) {
                    // Initialize an empty array to store the data
                    $data = array();
                    // Loop through the rows and store the data in the array
                    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                        $data[] = $row;
                    }
                } else {
                    echo "No rows found.";
                }
                ?>
                <!-- Loop and create letter from A - Z and  -->
                <?php
                $i = 97;
                while ($i <= 122) {
                    $letter = chr($i);
                ?>
                    <li class="p-0 "> <a href='<?php echo "./directory.php?letter=$letter" ?>'>
                            <button type="button" class="bg-transparent p-2 theme-text-dark isotope-filter-item squared-filter-item uppercase" data-filter="isofa-A" data-isotope-group="alphabet">
                                <?php echo $letter ?>
                            </button>
                        </a></li>
                    <?php $i++; ?>
                <?php } ?>
            </ul>
        </div>
        <div class="p-5 mx-auto">
            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-4 md:gap-8">
                <?php   // Define the number of records to display per page
                $records_per_page = 4;
                // Determine the current page number
                if (isset($_GET['page'])) {
                    $current_page = $_GET['page'];
                } else {
                    $current_page = 1;
                }
                // Calculate the offset for the current page
                $offset = ($current_page - 1) * $records_per_page;
                // Query the database for the total number of records
                $query = "SELECT COUNT(*) FROM tenants";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_row($result);
                $total_records = $row[0];
                // Calculate the total number of pages
                $total_pages = ceil($total_records / $records_per_page);
                ?>
                <?php
                if (isset($_GET['letter'])) {
                    $letter = $_GET['letter'];
                    $letter = strtolower($letter);
                    $stores_with_letter = array();
                    $i = 0;
                    while ($i < count($data)) {
                        if (strtolower(substr($data[$i]['tenant_name'], 0, 1)) == $letter) {
                            array_push($stores_with_letter, $data[$i]);
                        }
                        $i++;
                    }
                    foreach ($stores_with_letter as $store) { ?>
                        <!-- Start -->
                        <?php //$query = "SELECT * FROM tenants LIMIT $offset, $records_per_page"; ?>
                        <li class="flex flex-col items-start justify-start space-y-2 border border-gray-200 shadow-lg rounded-md p-4">
                            <span class="uppercase text-lg font-bold">
                                <?php echo safe_output($store["tenant_name"]) ?>
                            </span>
                            <img src="<?php echo 'img/logos/' .  safe_output($store["logo"]); ?>" alt="The-Gables-Tenant" class="rounded-lg h-[150px] w-full">
                            <div class="flex items-center justify-center space-x-2 w-full">
                                <span class=" w-full p-1 shadow-md shadow-green-600 whitespace-nowrap rounded-sm font-semibold">Shop:
                                    <?php echo safe_output($store["store_number"]) ?>
                                </span>
                                <span class=" w-full p-1 shadow-md shadow-green-600  rounded-sm font-semibold whitespace-nowrap">Tel:
                                    <?php echo safe_output($store["contact"]) ?>
                                </span>
                            </div>
                            <span class=" w-full p-1 shadow-md shadow-green-600 rounded-sm font-semibold text-center text-sm  whitespace-nowrap">Email:
                                <a class="italic text-green-700" href="mailto:<?php echo safe_output($store["email"]) ?>">
                                    <?php echo safe_output($store["email"]) ?>
                                </a>
                            </span>
                        </li>
                <?php
                    }
                } ?>
            </ul>
        </div>
    </main>
    <?php include_once('./include/footer.php') ?>;
</body>