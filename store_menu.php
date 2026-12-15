<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • Store Menu</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <?php include 'core/navbar.php'; ?>

    <div class="max-w-screen-xl mx-auto p-4 mt-8">
        <?php
        if (isset($_GET['storeID'])) {
            $storeID = mysqli_real_escape_string($conn, $_GET['storeID']);
            
            // Fetch Store Details
            $storeSql = "SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";
            $storeResult = mysqli_query($conn, $storeSql);
            
            if (mysqli_num_rows($storeResult) > 0) {
                while($store = mysqli_fetch_assoc($storeResult)) {
                    $storeName = $store['storeName'];
                    $aboutStore = $store['aboutStore'];
                    $open_close = $store['open_close'];
                    $time_open = $store['time_open'];
                    $time_close = $store['time_close'];
                }
        ?>
        <section id="store-header" class="mb-6 p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <h1 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?php echo $storeName; ?></h1>
            <p class="mb-3 font-normal text-gray-700 dark:text-gray-400"><?php echo $aboutStore; ?></p>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium">Status: 
                    <?php 
                        if ($open_close == "Open") echo "<span class='text-green-600 font-bold'>Open</span>"; 
                        else echo "<span class='text-red-600 font-bold'>Closed</span>"; 
                    ?> 
                </span>
                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">| Hours: <?php echo $time_open . " - " . $time_close; ?></span>
            </div>
        </section>

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <div class="p-4 bg-white dark:bg-gray-900">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Menu</h3>
            </div>
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Food Name</th>
                        <th scope="col" class="px-6 py-3">Price (RM)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch Food Items
                    $foodSql = "SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID' ORDER BY food";
                    $foodResult = mysqli_query($conn, $foodSql);

                    if (mysqli_num_rows($foodResult) > 0) {
                        while ($row = mysqli_fetch_assoc($foodResult)) {
                            $foodName = $row['food'];
                            $price = $row['price'];
                            $foodDesc = $row['foodDesc'];
                    ?>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            <?php echo $foodName; ?>
                        </td>
                        <td class="px-6 py-4">
                            RM <?php echo number_format($price, 2); ?>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='2' class='px-6 py-4 text-center'>No items found for this store.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-6 flex space-x-3">
            <a href="index.php" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Back to Stores</a>
            <a href="menu.php" class="py-2.5 px-5 mr-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">All Menus</a>
        </div>

        <?php
            } else {
                echo "<div class='p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400' role='alert'>Store not found. <a href='index.php' class='font-bold underline'>Go Home</a></div>";
            }
        } else {
            echo "<div class='p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400' role='alert'>No Store ID provided. <a href='index.php' class='font-bold underline'>Go Home</a></div>";
        }
        ?>
    </div>

    <?php include 'core/footer.php'; ?>
</body>
</html>
