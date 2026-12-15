<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • Global Menu</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <?php include 'core/navbar.php'; ?>

    <div class="max-w-screen-xl mx-auto p-4 mt-8">
        <section id="menu" class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Global Menu</h1>
            <p class="text-gray-500 dark:text-gray-400">List of all available food from all stores.</p>
        </section>

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Food Name</th>
                        <th scope="col" class="px-6 py-3">Price (RM)</th>
                        <th scope="col" class="px-6 py-3">Store</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT f.food, f.price, s.storeName, s.storeID 
                            FROM kahoodtracker_food f 
                            JOIN kahoodtracker_store s ON f.storeID = s.storeID
                            ORDER BY s.storeName, f.food";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $foodName = $row['food'];
                            $price = $row['price'];
                            $storeName = $row['storeName'];
                            $storeID = $row['storeID'];
                    ?>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            <?php echo $foodName; ?>
                        </td>
                        <td class="px-6 py-4">
                            RM <?php echo number_format($price, 2); ?>
                        </td>
                        <td class="px-6 py-4">
                            <a href="store_menu.php?storeID=<?php echo $storeID; ?>" class="font-medium text-blue-600 dark:text-blue-500 hover:underline"><?php echo $storeName; ?></a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='3' class='px-6 py-4 text-center'>No items found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include 'core/footer.php'; ?>
</body>
</html>
