
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Tracker • Dashboard</title>
  <?php include 'admin_core/admin_head.php'; 
  include("../database/connect.php");
  include("../admin/validation.php");?>

<?php // gets store ID from the respective user logged in
    $userName =  $_SESSION['userName']; 
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
      $storeID = $row['storeID'];   
    }}

    $sqlA="SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";   
    $resultA=mysqli_query($conn,$sqlA);
    $storeName = "N/A";
    $open_close = "Closed";
    $time_open = "00:00";
    $time_close = "00:00";
    
    if(mysqli_num_rows($resultA) > 0){
    while($row=mysqli_fetch_assoc($resultA)){
      $storeName = $row['storeName'];
      $open_close = $row['open_close']; 
      $time_open = $row['time_open'];
      $time_close = $row['time_close'];  
    }}
?>
</head>

<body class="bg-gray-50 dark:bg-gray-900 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>

    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Store Dashboard: <span class="text-blue-600"><?php echo $storeName ?></span></h1>
            <p class="text-gray-500 dark:text-gray-400">Overview of your store's performance.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            
            <!-- Store Status Card -->
             <div class="bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-6 flex flex-col justify-center items-center relative overflow-hidden">
                 <h5 class="mb-2 text-lg font-bold tracking-tight text-gray-900 dark:text-white uppercase text-center">Store Status</h5>
                 <?php 
                    $isOpen = (stripos($open_close, 'Open') !== false);
                    $statusBg = $isOpen ? "bg-green-100 text-green-700 border-green-200" : "bg-red-100 text-red-700 border-red-200";
                    $statusIcon = $isOpen ? "fa-door-open" : "fa-door-closed";
                 ?>
                 <div class="flex items-center justify-center <?php echo $statusBg; ?> border px-6 py-2 rounded-full mb-4 transition-transform hover:scale-105">
                    <i class="fa-solid <?php echo $statusIcon; ?> mr-3 text-2xl"></i>
                    <span class="text-2xl font-extrabold tracking-wide"><?php echo $open_close; ?></span>
                 </div>
                 
                 <div class="text-center">
                     <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Operating Hours</p>
                    <p class="font-medium text-gray-700 dark:text-gray-300 text-sm bg-gray-50 px-3 py-1 rounded border border-gray-100 inline-block">
                        <i class="fa-regular fa-clock mr-1 text-gray-400"></i> <?php echo $time_open . ' - ' . $time_close; ?>
                    </p>
                 </div>
             </div>

            <!-- Total Orders Card -->
            <div class="bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-6">
                <?php 
                  $sql3 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID";
                  $result3 = $conn->query($sql3); 
                  $totalOrder = mysqli_num_rows($result3);
                  
                  $sql3_1 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND status = 'Ordered'";
                  $result3_1 = $conn->query($sql3_1);
                  $totalNotDone = mysqli_num_rows($result3_1);

                  $sql3_2 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND status = 'Done'";
                  $result3_2= $conn->query($sql3_2);
                  $totalDone = mysqli_num_rows($result3_2);

                  $sql3_3 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND status = 'Cancelled'";
                  $result3_3= $conn->query($sql3_3);
                  $totalCancelled = mysqli_num_rows($result3_3);
                ?>
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white">Total Orders</h5>
                    <span class="text-3xl font-bold text-blue-600"><?php echo $totalOrder; ?></span>
                </div>
                <hr class="h-px my-4 bg-gray-200 border-0 dark:bg-gray-700">
                <div class="space-y-2">
                     <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-400">Not Done</span>
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300"><?php echo $totalNotDone; ?></span>
                     </div>
                     <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-400">Done</span>
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300"><?php echo $totalDone; ?></span>
                     </div>
                     <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-400">Cancelled</span>
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300"><?php echo $totalCancelled; ?></span>
                     </div>
                </div>
            </div>

            <!-- Food Catalogue Card -->
             <div class="bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-6 flex flex-col justify-center items-center">
                 <?php 
                  $sql2 = "SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID'";
                  $res2 = mysqli_query($conn, $sql2);
                  $count2 = mysqli_num_rows($res2);
                 ?>
                 <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Food Catalogue</h5>
                 <p class="text-5xl font-extrabold text-blue-600 text-center mb-4"><?php echo $count2; ?></p>
                 <p class="font-normal text-gray-700 dark:text-gray-400 text-center">Items Listed</p>
             </div>

             <!-- Overall Revenue Card -->
             <div class="bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-6 flex flex-col justify-center items-center">
                 <?php 
                  $sql4 = "SELECT SUM(total) AS Total FROM kahoodtracker_order WHERE storeID = '$storeID' AND status = 'Done'";
                  $res4 = mysqli_query($conn, $sql4);
                  $row4 = mysqli_fetch_assoc($res4);
                  $total_revenue = $row4['Total'];
                 ?>
                 <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Overall Revenue</h5>
                 <p class="text-4xl font-extrabold text-green-600 text-center mb-4">RM <?php echo number_format((float)$total_revenue, 2); ?></p>
                 <p class="font-normal text-gray-700 dark:text-gray-400 text-center">Generated from completed orders</p>
             </div>

        </div>

        <!-- Ratings Section -->
        <div class="bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 p-6 mb-6">
            <?php 
              // Rating Logic
              $sql0 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND NOT giveStar = '0'";
              $result0 = $conn->query($sql0); $totalRatedOrder = mysqli_num_rows($result0);

              $sql0_5 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND giveStar = '5'";
              $result0_5 = $conn->query($sql0_5); $totalStar_5 = mysqli_num_rows($result0_5);
              
              $sql0_4 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND giveStar = '4'";
              $result0_4  = $conn->query($sql0_4); $totalStar_4 = mysqli_num_rows($result0_4);
              
              $sql0_3 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND giveStar = '3'";
              $result0_3 = $conn->query($sql0_3); $totalStar_3 = mysqli_num_rows($result0_3);
              
              $sql0_2 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND giveStar = '2'";
              $result0_2 = $conn->query($sql0_2); $totalStar_2 = mysqli_num_rows($result0_2);
              
              $sql0_1 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND giveStar = '1'";
              $result0_1 = $conn->query($sql0_1); $totalStar_1 = mysqli_num_rows($result0_1);
              
              // Avg calculation
              $sql1 = "SELECT SUM(giveStar) AS total_stars FROM kahoodtracker_order WHERE storeID = '$storeID'";
              $res1 = mysqli_query($conn, $sql1);
              $avgStar = "0";
              if(mysqli_num_rows($res1) > 0){
                while($row=mysqli_fetch_assoc($res1)){
                  $total_star = $row['total_stars'];
                  if ($total_star != "" && $totalRatedOrder > 0){
                    $avgStar = round(($total_star / $totalRatedOrder), 1);
                  } else {
                    $avgStar = "N/A";
                  }
                }}
                
              $percentage_5 = $totalRatedOrder > 0 ? ($totalStar_5 / $totalRatedOrder)*100 : 0;
              $percentage_4 = $totalRatedOrder > 0 ? ($totalStar_4 / $totalRatedOrder)*100 : 0;
              $percentage_3 = $totalRatedOrder > 0 ? ($totalStar_3 / $totalRatedOrder)*100 : 0;
              $percentage_2 = $totalRatedOrder > 0 ? ($totalStar_2 / $totalRatedOrder)*100 : 0;
              $percentage_1 = $totalRatedOrder > 0 ? ($totalStar_1 / $totalRatedOrder)*100 : 0;
            ?>
            
             <div class="flex items-center mb-5">
                <p class="bg-blue-100 text-blue-800 text-sm font-semibold inline-flex items-center p-1.5 rounded dark:bg-blue-200 dark:text-blue-800"><?php echo $avgStar; ?></p>
                <p class="ml-2 font-medium text-gray-900 dark:text-white">Average User Rating</p>
                <span class="w-1 h-1 mx-2 bg-gray-900 rounded-full dark:bg-gray-500"></span>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo $totalRatedOrder; ?> reviews</p>
            </div>
            
            <div class="gap-8 sm:grid sm:grid-cols-2">
                <div>
                    <!-- 5 Star -->
                    <div class="flex items-center mt-4">
                        <a href="#" class="text-sm font-medium text-blue-600 dark:text-blue-500 hover:underline">5 star</a>
                        <div class="w-2/4 h-5 mx-4 bg-gray-200 rounded dark:bg-gray-700">
                            <div class="h-5 bg-green-500 rounded" style="width: <?php echo $percentage_5; ?>%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo round($percentage_5); ?>%</span>
                    </div>
                     <!-- 4 Star -->
                    <div class="flex items-center mt-4">
                        <a href="#" class="text-sm font-medium text-blue-600 dark:text-blue-500 hover:underline">4 star</a>
                        <div class="w-2/4 h-5 mx-4 bg-gray-200 rounded dark:bg-gray-700">
                            <div class="h-5 bg-blue-500 rounded" style="width: <?php echo $percentage_4; ?>%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo round($percentage_4); ?>%</span>
                    </div>
                     <!-- 3 Star -->
                    <div class="flex items-center mt-4">
                        <a href="#" class="text-sm font-medium text-blue-600 dark:text-blue-500 hover:underline">3 star</a>
                        <div class="w-2/4 h-5 mx-4 bg-gray-200 rounded dark:bg-gray-700">
                            <div class="h-5 bg-cyan-400 rounded" style="width: <?php echo $percentage_3; ?>%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo round($percentage_3); ?>%</span>
                    </div>
                     <!-- 2 Star -->
                    <div class="flex items-center mt-4">
                        <a href="#" class="text-sm font-medium text-blue-600 dark:text-blue-500 hover:underline">2 star</a>
                        <div class="w-2/4 h-5 mx-4 bg-gray-200 rounded dark:bg-gray-700">
                            <div class="h-5 bg-orange-400 rounded" style="width: <?php echo $percentage_2; ?>%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo round($percentage_2); ?>%</span>
                    </div>
                     <!-- 1 Star -->
                    <div class="flex items-center mt-4">
                        <a href="#" class="text-sm font-medium text-blue-600 dark:text-blue-500 hover:underline">1 star</a>
                        <div class="w-2/4 h-5 mx-4 bg-gray-200 rounded dark:bg-gray-700">
                            <div class="h-5 bg-red-500 rounded" style="width: <?php echo $percentage_1; ?>%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo round($percentage_1); ?>%</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>