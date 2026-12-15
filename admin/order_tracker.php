<!DOCTYPE html>
<html lang="en">

<head>
  <title>Admin Tracker • Order Tracker</title>
  <?php include 'admin_core/admin_head.php';
  include("../database/connect.php");
  include("../admin/validation.php"); ?>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <?php // gets store ID from the respective user logged in

  $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
  $sql = "SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";
  $result = mysqli_query($conn, $sql);
  $count = 0;
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $storeID = $row['storeID'];
    }
  } ?>

</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Header removed, using navbar and page title -->

        <div class="mt-8">

            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md border hover:border-blue-500 transition-colors">
                     <?php 
                      $sql3_1 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND status = 'Ordered'";
                      $result3_1 = $conn->query($sql3_1);   
                      $totalNotDone = mysqli_num_rows($result3_1);    
                      ?>
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                            <i class="fa-regular fa-clock text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Pending Orders</p>
                            <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalNotDone; ?></h3>
                        </div>
                    </div>
                </div>

                 <!-- Stat Card 2 -->
                 <div class="bg-white p-6 rounded-lg shadow-md border hover:border-green-500 transition-colors">
                      <?php
                      $sql3_2 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND status = 'Done'";
                      $result3_2 = $conn->query($sql3_2);   
                      $totalDone = mysqli_num_rows($result3_2);     
                      ?>
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <i class="fa-regular fa-circle-check text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Completed Orders</p>
                            <h3 class="text-2xl font-bold text-gray-800"><?php echo $totalDone; ?></h3>
                        </div>
                    </div>
                </div>

                 <!-- Action Card -->
                 <div class="bg-white p-6 rounded-lg shadow-md border flex items-center justify-center">
                      <form action="order_new.php" class="w-full">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition-colors flex items-center justify-center gap-2">
                             <i class="fa-solid fa-plus"></i> New Order
                        </button>
                      </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Order Tracker List</h2>
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                             <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                            </div>
                            <input type="number" id="myInput" onkeyup="searchFunction()" class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm py-2 border" placeholder="Search for Order ID">
                        </div>
                         <div class="flex items-center justify-center">
                            <span class="text-gray-500 font-medium">OR</span>
                        </div>
                        <div class="flex-1">
                             <select id="statusInput" onchange="searchFunctionByStatus()" class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm py-2 border">
                                <option value="">Filter Status by None</option>
                                <option value="Ordered">🟡 Ordered</option>
                                <option value="Preparing">🟠 Preparing</option>
                                <option value="Done">🟢 Done</option>
                                <option value="Cancelled">🔴 Cancelled</option>
                              </select>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500" id="myTable">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th scope="col" class="px-6 py-3">Order ID</th>
                                <th scope="col" class="px-6 py-3">Food Details</th>
                                <th scope="col" class="px-6 py-3">Qty</th>
                                <th scope="col" class="px-6 py-3">Total (RM)</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php
                            $sql = "SELECT * FROM kahoodtracker_order WHERE storeID =  $storeID ORDER BY status DESC, orderID ASC";
                            $result = mysqli_query($conn, $sql);
                            
                            $orders = [];
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $orders[$row['orderID']][] = $row;
                                }
                                
                                foreach($orders as $orderID => $items) {
                                    // Determine styling based on aggregate status
                                    $allDone = true;
                                    $hasPreparing = false;
                                    $hasOrdered = false;
                                    $orderTotal = 0;
                                    $orderQty = 0;
                                    $overallStatus = "Done"; // Default if all done
                                    
                                    foreach($items as $item) {
                                        $orderTotal += $item['total'];
                                        $orderQty += $item['qty'];
                                        if($item['status'] == 'Ordered') { $hasOrdered = true; $allDone = false; }
                                        if($item['status'] == 'Preparing') { $hasPreparing = true; $allDone = false; }
                                        if($item['status'] != 'Done' && $item['status'] != 'Cancelled') { $allDone = false; }
                                    }

                                    if ($hasOrdered) $overallStatus = "Ordered";
                                    elseif ($hasPreparing) $overallStatus = "Preparing";
                                    elseif ($allDone) {
                                        // check if all cancelled or mix
                                        $allCancelled = true;
                                        foreach($items as $item) {
                                             if($item['status'] != 'Cancelled') $allCancelled = false;
                                        }
                                        $overallStatus = $allCancelled ? "Cancelled" : "Done";
                                    }
                                    
                                    $rowClass = 'hover:bg-gray-50 border-l-4 border-transparent';
                                    if($hasOrdered) $rowClass = 'bg-yellow-50/40 border-l-4 border-yellow-400';
                                    elseif($hasPreparing) $rowClass = 'bg-orange-50/40 border-l-4 border-orange-400';
                                    elseif($overallStatus == 'Done') $rowClass = 'border-l-4 border-green-400';
                                    elseif($overallStatus == 'Cancelled') $rowClass = 'border-l-4 border-red-400';
                             ?>
                            <tr class="<?php echo $rowClass; ?> transition-all duration-200" data-status="<?php echo $overallStatus; ?>">
                                <td class="px-6 py-4 font-medium text-gray-900 align-top">
                                    #<?php echo $orderID; ?>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 align-top">
                                    <div class="space-y-3">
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
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-2 rounded border border-gray-100 bg-white/60">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-gray-800 w-32 truncate"><?php echo $item['food']; ?></span>
                                                <span class="text-xs text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded">x<?php echo $item['qty']; ?></span>
                                            </div>
                                            
                                            <select onchange="updateOrderStatus(<?php echo $item['id']; ?>, this)" <?php echo $disabledAttr; ?> class="<?php echo $selectClass; ?> text-[10px] font-bold rounded shadow-sm py-1 pl-2 pr-6 border focus:ring-2 focus:ring-opacity-50 appearance-none cursor-pointer w-28">
                                                  <option value="Ordered" <?php if($status=="Ordered") echo "selected"; ?>>Ordered</option>
                                                  <option value="Preparing" <?php if($status=="Preparing") echo "selected"; ?>>Preparing</option>
                                                  <option value="Done" <?php if($status=="Done") echo "selected"; ?>>Done</option>
                                                  <option value="Cancelled" <?php if($status=="Cancelled") echo "selected"; ?>>Cancelled</option>
                                            </select>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900 text-lg align-top text-center">
                                    <?php echo $orderQty; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-medium align-top">
                                    RM <?php echo number_format($orderTotal, 2); ?>
                                </td>
                                <td class="px-6 py-4 align-top hidden">
                                     <!-- Hidden Status Column for Old Filter compat (optional) or just rely on data-status -->
                                     <?php echo $overallStatus; ?>
                                </td>
                                <td class="px-6 py-4 align-top">
                                     <!-- Status Badge Display -->
                                     <?php if($overallStatus == 'Ordered'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                          Pending
                                        </span>
                                     <?php elseif($overallStatus == 'Preparing'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                          Preparing
                                        </span>
                                     <?php elseif($overallStatus == 'Done'): ?>
                                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                          Completed
                                        </span>
                                     <?php elseif($overallStatus == 'Cancelled'): ?>
                                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                          Cancelled
                                        </span>
                                     <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 align-top">
                                     <a href="order_update.php?storeID=<?php echo $storeID; ?>&orderID=<?php echo $orderID; ?>" class="text-blue-600 hover:text-blue-900 hover:underline flex items-center gap-1 font-medium text-xs bg-blue-50 px-3 py-2 rounded-lg border border-blue-100 hover:bg-blue-100 transition-colors w-fit">
                                        <i class="fa-solid fa-pen-to-square"></i> Manage
                                     </a>
                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No orders found.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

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
                // Determine success based on response - some implementations return JSON, others might be simple
                // Assuming existing logic was working or partially working.
                
                // Simple assumption: reload on any completion to reflect changes in UI/Totals/Badges
                location.reload();
            },
            error: function() {
                alert("Network error occurred.");
                location.reload();
            }
        });
    }
    </script>


  <script>
    // ? script for search in table 
    function searchFunction() {
      var input, filter, table, tr, td, i, txtValue;
      input = document.getElementById("myInput");
      filter = input.value.toUpperCase();
      table = document.getElementById("myTable");
      tr = table.getElementsByTagName("tr");
      for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[0]; // ID Column
        if (td) {
          txtValue = td.textContent || td.innerText;
          if (txtValue.toUpperCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
          } else {
            tr[i].style.display = "none";
          }
        }
      }
    }
  </script>

  <script>
    // ? script for search in table FOR order status
    function searchFunctionByStatus() {
      var input, filter, table, tr, i, statusValue;
      input = document.getElementById("statusInput");
      filter = input.value; // Exact match or empty
      
      table = document.getElementById("myTable");
      tr = table.getElementsByTagName("tr");
      
      for (i = 0; i < tr.length; i++) {
        // Skip header if any, generally tbody trs
        if (!tr[i].getAttribute("data-status")) continue;
        
        statusValue = tr[i].getAttribute("data-status");
        
        if (filter === "" || statusValue === filter) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  </script>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>