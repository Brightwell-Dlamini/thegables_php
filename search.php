<?php require_once __DIR__ . '/php/db.php';
include_once('./include/head.php') 
?>

<body>
  <?php include_once('./include/nav.php') ?>
  <main class="p-10">
    <?php include_once('./php/db.php');
    $query = $_GET['search'];
    $query = trim($query);
    $query = strip_tags($query);
    $query = mysqli_real_escape_string($conn, $query);
    $sql = "SELECT * FROM tenants WHERE tenant_name LIKE '%$query%'";
    $result = $conn->query($sql);
    ?>
    <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-4 md:gap-8">

      <?php if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { ?>
          <li class="flex flex-col items-start justify-start space-y-2 border border-gray-200 shadow-lg rounded-md p-4">
            <span class="uppercase text-lg font-bold">
              <?php echo $row["tenant_name"] ?>
            </span>
            <img src="<?php echo 'img/logos/' .  $row["logo"]; ?>" alt="The-Gables-Tenant" class="rounded-lg h-[150px] w-full">
            <div class="flex items-center justify-center space-x-2 w-full">
              <span class=" w-full p-1 shadow-md shadow-green-600 whitespace-nowrap rounded-sm font-semibold">Shop:
                <?php echo $row["store_number"] ?>
              </span>
              <span class=" w-full p-1 shadow-md shadow-green-600  rounded-sm font-semibold whitespace-nowrap">Tel:
                <?php echo $row["contact"] ?>
              </span>
            </div>
            <span class=" w-full p-1 shadow-md shadow-green-600 rounded-sm font-semibold text-center text-sm  whitespace-nowrap">Email:
              <a class="italic text-green-700" href="mailto:<?php echo $row["email"]   ?>">
                <?php echo $row["email"] ?> </a>
            </span>
          </li>
      <?php  }
      } else {
        echo "No results found";
      } ?>
    </ul>
    <div class="flex items-center justify-center mt-10">
      <button class="py-2 px-4 text-center uppercase text-lg font-bold bg-green-400 text-gray-100 rounded-md">
        <a href="./directory2.php">Go Back to full store list</a>
      </button>
    </div>