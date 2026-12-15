<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Order Details</title>
    <?php include 'admin_core/admin_head.php';
    include("../database/connect.php");
    include("../admin/validation.php"); ?>

    <?php
    $items = [];
    $totalAmount = 0;
    $orderID = "N/A";
    $storeID = "";
    $orderDate = "";
    
    // Support both storeID+orderID combo (preferred) or just ref (id) fallback if linked from elsewhere
    if(isset($_GET['storeID']) && isset($_GET['orderID'])) {
        $storeID = $_GET['storeID'];
        $orderID = $_GET['orderID'];
        
        $sql = "SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID = '$orderID'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $items[] = $row;
                $totalAmount += $row['total'];
                $orderDate = $row['order_date'];
            }
        }
    } elseif (isset($_GET['ref'])) {
        // Fallback for any legacy links, though we updated tracker
        $id = $_GET['ref'];
        $sql = "SELECT * FROM kahoodtracker_order WHERE id = '$id'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $storeID = $row['storeID'];
            $orderID = $row['orderID'];
            
            // Now fetch all per this orderID
            $sqlAll = "SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID = '$orderID'";
            $resultAll = $conn->query($sqlAll);
            while($r = $resultAll->fetch_assoc()) {
                $items[] = $r;
                $totalAmount += $r['total'];
                $orderDate = $r['order_date'];
            }
        }
    } else {
        header("location:order_tracker.php?message=Invalid_Order");
        exit();
    }

    // Timer Logic
    $showTimer = false;
    // Check if at least one item is active (Ordered or Preparing)
    foreach($items as $item) {
        if($item['status'] == 'Ordered' || $item['status'] == 'Preparing') {
            $showTimer = true;
            break;
        }
    }

    $timeAgo = "";
    if($showTimer && !empty($orderDate)) {
        $orderTimestamp = strtotime($orderDate);
        $diff = time() - $orderTimestamp;
        
        if($diff < 60) {
            $timeAgo = "Just now";
        } elseif($diff < 3600) {
            $mins = floor($diff / 60);
            $timeAgo = $mins . " min" . ($mins > 1 ? "s" : "") . " ago";
        } elseif($diff < 86400) {
            $hours = floor($diff / 3600);
            $timeAgo = $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
        } else {
            $days = floor($diff / 86400);
            $timeAgo = $days . " day" . ($days > 1 ? "s" : "") . " ago";
        }
    }
  ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <div class="mt-8">
         <div class="mb-6 flex items-center justify-between">
            <a href="order_tracker.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 font-medium">
                <i class="fa-solid fa-arrow-left"></i> Back to Tracker
            </a>
            <div class="flex gap-3">
                 <a href="order_success.php?storeID=<?php echo $storeID; ?>&orderID=<?php echo $orderID; ?>" target="_blank" class="bg-white border text-gray-700 hover:bg-gray-50 px-4 py-2 rounded shadow-sm font-medium flex items-center gap-2">
                    <i class="fa-regular fa-file-lines"></i> View Receipt
                 </a>
            </div>
         </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Order Items Management -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                     <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <div>
                             <h2 class="text-xl font-bold text-gray-900">Order #<?php echo $orderID; ?></h2>
                             <span class="text-sm text-gray-500">
                                <i class="fa-regular fa-clock mr-1"></i> <?php echo $orderDate; ?>
                                <?php if($showTimer && !empty($timeAgo)): ?>
                                    <span class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                        <?php echo $timeAgo; ?>
                                    </span>
                                <?php endif; ?>
                             </span>
                        </div>
                    </div>
    
                    <div class="p-6">
                        <div class="space-y-4">
                            <?php foreach($items as $item): 
                                  $status = $item['status'];
                                  $isFinalized = ($status == "Done" || $status == "Cancelled");
                                  $disabledAttr = $isFinalized ? "disabled" : "";
                                  
                                  $selectClass = "bg-white border-gray-300 text-gray-700";
                                  if($status == "Ordered") $selectClass = "bg-yellow-100 text-yellow-800 border-yellow-300";
                                  if($status == "Preparing") $selectClass = "bg-orange-100 text-orange-800 border-orange-300";
                                  if($status == "Done") $selectClass = "bg-green-100 text-green-800 border-green-300";
                                  if($status == "Cancelled") $selectClass = "bg-red-100 text-red-800 border-red-300";
                            ?>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-lg border border-gray-100 bg-white shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded bg-blue-50 text-blue-500 flex items-center justify-center font-bold text-lg">
                                        x<?php echo $item['qty']; ?>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 text-lg"><?php echo $item['food']; ?></h3>
                                        <p class="text-gray-500 text-sm">RM <?php echo number_format($item['price'], 2); ?> per unit</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                     <div class="text-right mr-2 hidden sm:block">
                                        <div class="font-bold text-gray-900">RM <?php echo number_format($item['total'], 2); ?></div>
                                     </div>

                                    <select onchange="updateOrderStatus(<?php echo $item['id']; ?>, this)" <?php echo $disabledAttr; ?> class="<?php echo $selectClass; ?> text-sm font-bold rounded shadow-sm py-2 pl-3 pr-8 border focus:ring-2 focus:ring-opacity-50 appearance-none cursor-pointer min-w-[140px]">
                                          <option value="Ordered" <?php if($status=="Ordered") echo "selected"; ?>>Ordered</option>
                                          <option value="Preparing" <?php if($status=="Preparing") echo "selected"; ?>>Preparing</option>
                                          <option value="Done" <?php if($status=="Done") echo "selected"; ?>>Done</option>
                                          <option value="Cancelled" <?php if($status=="Cancelled") echo "selected"; ?>>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden sticky top-6">
                    <div class="p-6 bg-gray-50 border-b border-gray-100">
                        <h3 class="font-bold text-gray-900">Payment Summary</h3>
                    </div>
                    <div class="p-6 space-y-4">
                         <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>RM <?php echo number_format($totalAmount, 2); ?></span>
                         </div>
                         <div class="flex justify-between text-gray-600">
                            <span>Tax (0%)</span>
                            <span>RM 0.00</span>
                         </div>
                         <div class="border-t pt-4 flex justify-between items-center">
                            <span class="font-bold text-gray-900 text-lg">Total</span>
                            <span class="font-bold text-blue-600 text-2xl">RM <?php echo number_format($totalAmount, 2); ?></span>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
    function updateOrderStatus(id, selectElement) {
        const newStatus = selectElement.value;
        const confirmMsg = "Are you sure you want to change status to " + newStatus + "?\nThis action may be irreversible if set to Done/Cancelled.";
        
        if(!confirm(confirmMsg)) {
            location.reload(); 
            return;
        }

        // Show loading state
        selectElement.disabled = true;
        selectElement.classList.add("opacity-50");

        $.ajax({
            url: 'order_update_status_ajax.php',
            type: 'POST',
            data: {
                id: id,
                status: newStatus
            },
            success: function(response) {
                // Reload to verify global status updates (e.g. if all done)
                location.reload();
            },
            error: function() {
                alert("Network error occurred.");
                location.reload();
            }
        });
    }
    </script>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>