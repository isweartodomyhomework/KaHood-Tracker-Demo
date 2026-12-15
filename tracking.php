<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • Track Order</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php';?>
  
  <?php
    /* Legacy comments preserved */
  ?>

<?php
  // Logic to determine Order ID based on inputs
  $id = "";
  $error_msg = "";
  $storeName = "N/A"; 
  $items = []; // Array to store multiple items
  $storeID = "";
  $orderID = "";

  // 1. Determine ID/StoreID/OrderID
  if(isset($_GET['ref'])) {
      $id = $_GET['ref'];
      $sql="SELECT storeID, orderID FROM kahoodtracker_order WHERE id = '$id'";   
      $res = mysqli_query($conn,$sql);
      if($row = mysqli_fetch_assoc($res)){
          $storeID = $row['storeID'];
          $orderID = $row['orderID'];
      }
  } elseif(isset($_GET['storeID']) && isset($_GET['orderID'])) {
      $storeID = $_GET['storeID'];
      $orderID = $_GET['orderID'];
      // Verify existence
      $sql="SELECT id FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID = '$orderID' LIMIT 1";   
      $res = mysqli_query($conn,$sql);
      if($row = mysqli_fetch_assoc($res)){
         $id = $row['id']; // Just one ref for now
      }
  } else {
       echo"<script>alert('Please Insert a proper Order ID'); location='index.php'</script>";
       exit();
  }

  // 2. Fetch Store Details
  if(!empty($storeID)) {
      $sqlStore="SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";
      $resultStore=mysqli_query($conn,$sqlStore);
      if($row=mysqli_fetch_assoc($resultStore)){
          $storeName = $row["storeName"];
      }
  }

  // 3. Fetch All Items for this Order Group
  $food = "Data not found"; $qty = "Data not found"; $total = "Data not found"; $status = "Data not found"; $order_date = "N/A"; $foodETA = "N/A"; $giveStar = "N/A";
  
  if (!empty($storeID) && !empty($orderID)) {
    $sql="SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID = '$orderID'";
    $result = mysqli_query($conn, $sql);
    
    $grandTotal = 0;
    
    // Status Logic
    $hasOrdered = false;
    $hasPreparing = false;
    $hasDone = false;
    $allDone = true;
    $allCancelled = true;
    $foundAny = false;
    
    if($result && mysqli_num_rows($result) > 0){
        $foundAny = true;
        while($row=mysqli_fetch_assoc($result)){
            $items[] = $row;
            $grandTotal += $row['total'];
            $giveStar = $row['giveStar']; 
            $order_date = $row['order_date']; 
            
            if($row['status'] == 'Ordered') { $hasOrdered = true; $allDone = false; }
            if($row['status'] == 'Preparing') { $hasPreparing = true; $allDone = false; }
            if($row['status'] == 'Done') { $hasDone = true; } // Track if any is done
            if($row['status'] != 'Done') { $allDone = false; }
            if($row['status'] != 'Cancelled') { $allCancelled = false; }
        }
        $total = number_format($grandTotal, 2);
        
        // Determine Aggregate Status
        if($hasPreparing) $status = "Preparing";
        elseif($hasOrdered) $status = "Ordered";
        elseif($allDone) $status = "Done";
        elseif($allCancelled) $status = "Cancelled";
        else $status = "Ordered"; // Fallback for mixed states if not caught above
        
        // ETA Max
        $maxETA = 0;
        foreach($items as $i) { if($i['foodETA'] > $maxETA) $maxETA = $i['foodETA']; }
        $foodETA = $maxETA;
        
    } else {
       // Not found
       $_SESSION['no-insert-message'] = "Order #$orderID not found for this store.";
       // Fallback to javascript redirect if headers sent (though they shouldn't be yet)
       echo "<script>location.href='insert.php';</script>";
       exit();
    }
  }
?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    
<?php include 'core/navbar.php'; ?>

    <main class="flex-grow max-w-4xl mx-auto py-12 px-4 sm:px-6 w-full"> 
      <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Order Tracking</h1>
        <p class="text-gray-500">Real-time updates for your order.</p>
      </div>

      <div class="bg-white border border-gray-100 rounded-xl shadow-xl overflow-hidden">
          <?php 
              if(isset($_SESSION['tracking']))
              {
                echo '<div class="p-4 text-sm text-white bg-green-600 text-center">' . $_SESSION['tracking'] . '</div>';
                unset($_SESSION['tracking']);
              }
          ?>

          <!-- Header -->
          <div class="bg-gray-50 p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
               <div>
                 <p class="text-sm text-gray-500 uppercase tracking-wide">Order ID</p>
                 <h2 class="text-3xl font-bold text-gray-900">#<?php echo $orderID?></h2>
               </div>
               <div class="text-center md:text-right">
                 <p class="text-sm text-gray-500 uppercase tracking-wide">Store</p>
                 <h3 class="text-xl font-semibold text-gray-800"><?php echo $storeName?></h3>
               </div>
          </div>

          <!-- Status Indicator -->
          <div class="p-8">
              <div class="mb-8">
                 <h3 class="text-lg font-bold text-gray-900 mb-4">Current Status</h3>
                 
                <?php 
                    $badgeClass = "bg-gray-100 text-gray-800";
                    $statusIcon = "fa-spinner";
                    $statusText = "Unknown";
                    
                    if($status == "Ordered") {
                        $badgeClass = "bg-blue-50 border-blue-200 text-blue-800";
                        $statusIcon = "fa-clipboard-check";
                        $statusText = "Order Received";
                    } elseif($status == "Preparing") {
                        $badgeClass = "bg-orange-50 border-orange-200 text-orange-800 animate-pulse";
                        $statusIcon = "fa-fire-burner";
                        $statusText = "Preparing your food";
                    } elseif($status == "Done") {
                        $badgeClass = "bg-green-50 border-green-200 text-green-800";
                        $statusIcon = "fa-check-circle";
                        $statusText = "Ready for Pick-up";
                    } elseif($status == "Cancelled") {
                        $badgeClass = "bg-red-50 border-red-200 text-red-800";
                        $statusIcon = "fa-ban";
                        $statusText = "Order Cancelled";
                    }
                ?>
                
                <div class="flex items-center p-6 rounded-lg border <?php echo $badgeClass; ?>">
                    <div class="p-3 mr-4 rounded-full bg-white bg-opacity-50">
                        <i class="fa-solid <?php echo $statusIcon; ?> text-3xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold"><?php echo $status; ?></h4>
                        <p class="opacity-90"><?php echo $statusText; ?></p>
                        <?php if($status == "Ordered" || $status == "Preparing") { echo "<span class='text-xs mt-1 block font-medium'><i class='fa-regular fa-clock'></i> Est time: $foodETA mins</span>"; } ?>
                    </div>
                </div>

                 <!-- Progress Bar -->
                 <div class="w-full bg-gray-200 rounded-full h-3 mt-6">
                    <?php 
                      $width = "5%";
                      $color = "bg-blue-600";
                      if($status == "Ordered") { $width = "25%"; $color="bg-blue-500"; }
                      if($status == "Preparing") { $width = "60%"; $color="bg-orange-500"; }
                      if($status == "Done") { $width = "100%"; $color="bg-green-500"; }
                      if($status == "Cancelled") { $width = "100%"; $color="bg-red-500"; }
                    ?>
                    <div class="<?php echo $color; ?> h-3 rounded-full transition-all duration-1000 relative" style="width: <?php echo $width; ?>">
                         <div class="absolute right-0 -top-1 w-5 h-5 bg-white border-2 border-gray-300 rounded-full shadow"></div>
                    </div>
                 </div>
              </div>

              <!-- Order Details List -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                  <div>
                      <h3 class="text-lg font-bold text-gray-900 mb-3 border-b pb-2">Order Details</h3>
                      <ul class="space-y-3">
                        <?php if(empty($items)) { ?>
                          <li class="flex justify-between">
                              <span class="text-gray-600">Item</span>
                              <span class="font-medium text-gray-900"><?php echo $food; ?></span>
                          </li>
                          <li class="flex justify-between">
                              <span class="text-gray-600">Quantity</span>
                              <span class="font-medium text-gray-900"><?php echo $qty; ?></span>
                          </li>
                        <?php } else { 
                            foreach($items as $item) { 
                                // Color code status
                                $stColor = "text-gray-500";
                                if($item['status']=="Done") $stColor="text-green-600";
                                if($item['status']=="Cancelled") $stColor="text-red-600";
                                if($item['status']=="Preparing") $stColor="text-orange-600";
                        ?>
                          <li class="flex justify-between items-center border-b border-gray-50 pb-2">
                            <div>
                                <span class="block font-medium text-gray-900"><?php echo $item['food']; ?></span>
                                <span class="text-xs text-gray-500">Qty: <?php echo $item['qty']; ?> &bull; <span class="<?php echo $stColor; ?> font-semibold"><?php echo $item['status']; ?></span></span>
                            </div>
                            <span class="font-medium text-gray-900">RM <?php echo number_format($item['price']*$item['qty'], 2); ?></span>
                          </li>
                        <?php } } ?>
                          <li class="flex justify-between pt-2 border-t mt-2">
                              <span class="text-gray-600 font-bold">Total</span>
                              <span class="font-bold text-blue-600 text-lg">RM <?php echo $total; ?></span>
                          </li>
                      </ul>
                  </div>
                  <div>
                       <h3 class="text-lg font-bold text-gray-900 mb-3 border-b pb-2">Information</h3>
                       <ul class="space-y-3">
                           <li class="flex justify-between">
                               <span class="text-gray-600">Date</span>
                               <span class="font-medium text-gray-900"><?php echo $order_date; ?></span>
                           </li>
                           <li class="flex justify-between">
                               <span class="text-gray-600">Rating</span>
                               <span class="font-medium text-gray-900">
                                   <?php if($giveStar > 0): ?>
                                       <span class="text-yellow-400"><i class="fa-solid fa-star"></i> <?php echo $giveStar; ?>/5</span>
                                   <?php else: ?>
                                       <span class="text-gray-400">Not rated</span>
                                   <?php endif; ?>
                               </span>
                           </li>
                       </ul>
                  </div>
              </div>

               <!-- Rating Action -->
               <?php if ($giveStar == "0" && $status == "Done"): ?>
               <div class="bg-blue-50 rounded-lg p-6 text-center border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-900 mb-2">How was your food?</h3>
                    <p class="text-blue-700 mb-4 text-sm">Please rate your experience with <?php echo $storeName; ?>.</p>
                    
                    <form method="POST" action="tracking_star.php?ref=<?php echo"$id"; ?>" class="inline-block">
                        <div class="rating-stars flex flex-row-reverse justify-center gap-2 mb-4 group">
                             <!-- Star Inputs (Reversed for CSS Logic: 5 to 1 in HTML, displayed 1 to 5) -->
                            <?php for($i=5; $i>=1; $i--): ?>
                                <input type="radio" id="star<?php echo $i; ?>" name="star" value="<?php echo $i; ?>" class="peer sr-only" required>
                                <label for="star<?php echo $i; ?>" class="cursor-pointer text-gray-200 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition-colors duration-200">
                                    <i class="fa-solid fa-star text-4xl transform hover:scale-110 transition-transform"></i>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <button type="submit" name="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-full shadow transition-transform transform hover:scale-105">
                            Submit Rating
                        </button>
                    </form>
               </div>
               <?php endif; ?>

               <!-- Cancel Action -->
               <!-- Cancel Action -->
               <?php if($status == "Ordered" || $status == "Preparing" || ($hasOrdered && $hasDone)): ?>
               <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <?php if($status == "Preparing" || $hasDone): ?>
                    <!-- Disabled State -->
                    <div class="inline-block relative group">
                        <button disabled class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-200 shadow-sm text-sm font-medium rounded-lg text-gray-400 bg-gray-50 cursor-not-allowed opacity-75">
                             <i class="fa-solid fa-ban mr-2"></i> Cancel Order
                        </button>
                        <!-- Tooltip -->
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 text-xs font-medium text-white bg-gray-900 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 w-64 shadow-lg pointer-events-none">
                            Food is being prepared or done, unable to cancel.
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 -mt-1 border-4 border-transparent border-t-gray-900"></div>
                        </div>
                    </div>
                     <p class="text-xs text-gray-400 mt-2">Food is being prepared or completed.</p>

                    <?php else: ?>
                    <!-- Active State -->
                    <p class="text-sm text-gray-500 mb-3">Changed your mind?</p>
                    <a href="tracking_cancel.php?ref=<?php echo $id; ?>" onclick="return confirm('Are you sure you want to cancel this order?\nThis action cannot be undone.')" class="inline-flex items-center justify-center px-5 py-2.5 border border-red-200 shadow-sm text-sm font-medium rounded-lg text-red-600 bg-white hover:bg-red-50 hover:border-red-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                         <i class="fa-solid fa-ban mr-2"></i> Cancel Order
                    </a>
                    <?php endif; ?>
               </div>
               <?php endif; ?>

          </div> <!-- End Card Body -->
      </div>
      
      <div class="mt-8 text-center">
           <a href="index.php" class="text-gray-500 hover:text-gray-900 font-medium inline-flex items-center transition-colors">
               <i class="fa-solid fa-arrow-left mr-2"></i> Return to Home
           </a>
      </div>

    </main>
    
    <?php
        if($status == "Ordered"){
             echo '<meta http-equiv="refresh" content="10">';
        } elseif($status == "Done" && !isset($_SESSION['done_alert_shown'])) {
             // Optional: JS alert or just let the UI show it
             $_SESSION['done_alert_shown'] = true;
        }
    ?>
    
    <?php include 'core/footer.php'; ?>
    <audio id="myAudio"><source src="notification.mp3" type="audio/mpeg"></audio>
</body>
</html>