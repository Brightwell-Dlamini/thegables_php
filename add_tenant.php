<?php
include_once("php/db.php");
include_once('include/head.php'); ?>

<title>The Gables Shopping Centre</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="" name="keywords">
<meta content="" name="description">

</head>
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
</style>
<style>
    .banner {
        height: 900px;
        background-image: url("./img/<?php echo 'the-gables-01.png'; ?>");
        min-width: 100vw;
        max-height: 40vh;
        margin: 0;
        padding: 0;
        font-family: sans-serif;
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
    }

    .carousel-inner img {
        max-height: 450px;
        background-size: cover;
    }
</style>

<body>
    <div class="grid grid-cols-1 items-center justify-center">
        <!-- Spinner Start -->
        <!-- <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div> -->
        <!-- Spinner End -->
        <!-- Navbar Start -->
        <?php
        include_once("./include/nav.php");
        // include_once("notifications.php");? 
        ?>

        <div class="banner ">
            <h2 class="banner__header">
                <span></span>
                <span></span>
                <span></span>
                <span></span>Admin Page
            </h2>
        </div>
        <div class="text-center pb-5">
            <!-- Modal -->
            <div>
                <div>
                    <div>
                        <div class="pt-5 pb-2">
                            <h4 class="font-bold text-2xl uppercase text-green-600">Add New Tenant</h4>
                            <button type="button"></button>
                        </div>
                        <div>
                            <form method="post" action="./include/query.php?f=add_tenant" enctype="multipart/form-data">
                                <div class="flex items-center justify-center space-x-3">
                                    <div>
                                        <input type="text" name="tenant_name" placeholder="Enter Tenant Name" aria-label="Enter Tenant Name">
                                    </div>
                                    <div>
                                        <input type="text" name="store_number" placeholder="Enter Store Number" aria-label="Enter Store Number">
                                    </div>
                                    <div>
                                        <select name="category" required>
                                            <option selected disabled> Select Category</option>
                                            <?php $category = $conn->query("SELECT * FROM categories");
                                            while ($row = $category->fetch_assoc()) : ?>
                                                <option value="<?php echo $row['id']; ?>"> <?php echo $row['category_name']; ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="flex items-center justify-center space-x-3">
                                        <div>
                                            <div>
                                                <input type="text" name="contact" placeholder="Enter Contact Number" aria-label="Enter Tenant Phone">
                                            </div>
                                        </div>
                                        <div>
                                            <div>
                                                <input type="text" name="email" placeholder="Enter Email Address" aria-label="Enter Tenant Email">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center space-x 5 space-y-5">
                                    <div>
                                        <label for="logo">Insert Tenant Logo</label>
                                        <br>
                                        <input type="file" name="logo" class="py-5">
                                    </div>
                                    <div>
                                        <button type="submit" class="px-4 py-3 bg-green-500 text-white rounded-md">Save Tenant</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tabs navs -->
            <div>
                <div>
                    <div>
                        <div>
                            <!-- <ul>
                            <?php $query = "SELECT * FROM categories";
                            $result = mysqli_query($conn, $query);
                            while ($row = mysqli_fetch_assoc($result)) :;
                            ?>
                                <li><a data-toggle="tab" href="#tab-eg115-<?php echo $row['id']; ?>" class="nav-link <?php if ($row['id'] == 1) :;
                                                                                                                            echo 'active';
                                                                                                                        endif; ?>"><?php echo $row['category_name']; ?></a></li>
                            <?php endwhile; ?>
                        </ul> -->
                        </div>

                    </div>
                    <!-- Tabs content -->
                </div>
            </div>
            <!-- Tabs content -->
            <!-- Footer Start -->
            <?php include_once("include/footer.php"); ?>

            </html>