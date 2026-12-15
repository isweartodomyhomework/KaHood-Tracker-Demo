<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Receipt 🧾</title>
    <?php include 'admin_core/admin_head.php'; 
    include("../database/connect.php");
    include("../admin/validation.php");?>

    <?php
    $items = [];
    $totalAmount = 0;
    $orderID = "N/A";
    $status = "Ordered";

    if(isset($_GET['storeID']) && isset($_GET['orderID'])) {
        $storeID = $_GET['storeID'];
        $orderID = $_GET['orderID'];
        
        $sql = "SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID = '$orderID'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $items[] = $row;
                $totalAmount += $row['total'];
                $status = $row['status']; 
            }
        }
    } elseif(isset($_GET['ref'])) {
      $id = $_GET['ref']; 
      $sql = "SELECT * FROM kahoodtracker_order WHERE id = '$id'";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
          $row = $result->fetch_assoc();
          $storeID = $row['storeID'];
          $orderID = $row['orderID'];
          $items[] = $row;
          $totalAmount = $row['total'];
          $status = $row['status'];
      }
    } else {
      header("location:order_new.php?&message=ID not found");
      exit();
    }

    // Get Store Info
    $sql="SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";
    $result=mysqli_query($conn,$sql);
    $storeName = "Unknown Store";
    $image_name = "";
    if(mysqli_num_rows($result) > 0){
        while($row=mysqli_fetch_assoc($result)){
             $storeName =  $row["storeName"];
             $image_name = $row['image_name'];
        }
    }
    ?> 
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 text-center mb-10">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                <i class="fa-solid fa-check text-green-600 text-xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Order Placed Successfully!</h1>
            <p class="mt-2 text-gray-600">Please make your payment to complete the order.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left Column: Receipt + Tracking -->
            <div class="space-y-8">
                <!-- Receipt Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 bg-blue-50 border-b border-blue-100">
                        <h2 class="text-xl font-bold text-blue-900">Order Receipt</h2>
                    </div>
                    <div class="p-6 space-y-4">
                         <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-bold text-gray-900 text-lg">#<?php echo $orderID; ?></span>
                         </div>
                         <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">Store:</span>
                            <span class="font-medium text-gray-900"><?php echo $storeName; ?></span>
                         </div>
                         
                         <div class="border-b border-gray-100 pb-2">
                             <div class="text-xs text-gray-500 uppercase font-bold mb-2">Items Ordered</div>
                             <?php foreach($items as $item): ?>
                             <div class="flex justify-between mb-1">
                                <span class="text-gray-900 text-sm"><?php echo $item['food']; ?> <span class="text-gray-500 text-xs">x<?php echo $item['qty']; ?></span></span>
                                <span class="font-medium text-gray-900 text-sm">RM <?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                             </div>
                             <?php endforeach; ?>
                         </div>

                         <div class="flex justify-between pt-2">
                            <span class="text-gray-800 font-bold text-lg">Total Amount:</span>
                            <span class="text-blue-600 font-bold text-2xl">RM <?php echo number_format($totalAmount, 2); ?></span>
                         </div>
                    </div>
                </div>

                <!-- Customer Tracking QR -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                     <div class="p-6 bg-indigo-50 border-b border-indigo-100">
                        <h2 class="text-xl font-bold text-indigo-900">Customer Tracking</h2>
                    </div>
                    <div class="p-6">
                         <h3 class="font-bold text-gray-900 mb-2">Share with customer</h3>
                         <p class="text-gray-600 text-sm mb-4">
                            Scan this QR code to track order status.
                         </p>
                         
                         <div class="flex flex-col sm:flex-row items-center gap-6">
                            <div class="bg-white p-2 border rounded-lg shadow-sm flex-shrink-0">
                                <?php 
                                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                                    $host = $_SERVER['HTTP_HOST'];
                                    
                                    // Handle subdirectory deployment dynamically
                                    // Logic: Current script is in /admin/order_success.php. 
                                    // We need to go up one level from /admin to root to find tracking.php
                                    $adminDir = dirname($_SERVER['PHP_SELF']); // Returns /path/to/admin
                                    $rootDir = dirname($adminDir); // Returns /path/to
                                    
                                    // Normalize rootDir to prevent double slashes if at server root
                                    $rootDir = ($rootDir == '/' || $rootDir == '\\') ? '' : $rootDir;

                                    $trackURL = $protocol . "://" . $host . $rootDir . "/tracking.php?storeID=" . $storeID . "&orderID=" . $orderID;
                                ?>
                                <img src="https://quickchart.io/qr?text=<?php echo urlencode($trackURL); ?>&size=200" alt="Tracking QR Code" class="w-32 h-32">
                            </div>
                            <div class="w-full">
                                <div class="bg-gray-50 p-3 rounded border text-xs font-mono text-gray-500 break-all">
                                    <?php echo $trackURL; ?>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Payment Methods Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden h-fit">
                <div class="p-6 bg-gray-50 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900">Payment Method</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        <!-- QR Pay Option -->
                        <?php if($image_name != ""): ?>
                        <div class="border border-gray-200 rounded-lg p-4 flex flex-col items-center">
                             <h3 class="font-bold text-gray-900 mb-2">QR Pay</h3>
                             <div class="bg-white p-2 border border-gray-100 rounded-lg shadow-sm mb-3">
                                <img src="images/<?php echo $image_name; ?>" alt="QR Code" class="h-48 w-48 object-cover">
                             </div>
                             <a href="order_success_qr.php" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View Fullscreen QR</a>
                        </div>
                        <div class="relative py-2">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-gray-200"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="px-2 bg-white text-sm text-gray-500">OR</span>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Cash Option -->
                        <div class="flex items-center p-4 bg-green-50 rounded-lg border border-green-100">
                            <div class="flex-shrink-0 h-10 w-10 text-green-600 text-2xl flex items-center justify-center">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-green-900">Cash Payment</h3>
                                <p class="text-sm text-green-700">Pay directly at the counter.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-8 text-center">
             <a href="order_tracker.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fa-solid fa-home mr-2"></i> Return to Order Tracker
            </a>
            <p class="mt-4 text-sm text-gray-500"><i class="fa-solid fa-star text-yellow-400"></i> You can rate this store in the order tracking page!</p>
        </div>

    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>