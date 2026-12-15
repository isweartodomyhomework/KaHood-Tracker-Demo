<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'dev_core/dev_head.php'; 
  include("../database/connect.php");
  include("dev_validation.php");?>


  <?php
  // Put this syntax in first line in update page to retrieve the data from all data page
    // if(isset($_GET['ref'])) {   // ! i just made it secure - 20 Nov
      
      $storeID = $_GET['ref'];
      $sql = "SELECT s.*, c.userName, c.password FROM kahoodtracker_store s 
              LEFT JOIN kahoodtracker_cashier c ON s.storeID = c.storeID 
              WHERE s.storeID = '$storeID'";
      $result = $conn->query($sql);
      
      $userName = "";
      $password = "";

      if ($result->num_rows > 0) {
          $row = $result->fetch_assoc();
          $storeID = $row['storeID'];
          $storeName = $row['storeName'];
          $aboutStore = $row['aboutStore'];
          $time_open = $row['time_open'];
          $time_close = $row['time_close'];
          $open_close = $row['open_close'];
          if(isset($row['userName'])) {
              $userName = $row['userName'];
              $password = $row['password'];
          }
      } else {
      }
      //$conn->close();
    /* }else{
      // go to this if ref = null
          //Failed to Save Order
          $_SESSION['order'] = " 
          <div class='idNotFound'>
            <span class='closebtn'  onclick=\"javascript: this.parentElement.style.display='none';\">&times;</span> 
            <strong>Error : </strong>Store ID was not selected.
          </div>";
          
      header("location:profile.php?&message=ID not found");
      } */
  ?>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <?php include 'dev_core/dev_navbar.php'; ?>
    
    <main class="flex-grow max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
         <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Update Store</h1>
            <p class="text-gray-500 mt-1">Edit details for <?php echo htmlspecialchars($storeName); ?></p>
        </div>

        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200 p-8">
             <form method="POST" action="dev_store_update_act.php?ref=<?php echo $storeID; ?>" class="space-y-6">
                
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">Store Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Store ID (Read Only) -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Store ID</label>
                        <input type="text" value="<?php echo $storeID; ?>" readonly class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                    </div>

                    <!-- Store Name -->
                    <div>
                        <label for="storeName" class="block mb-2 text-sm font-medium text-gray-900">Store Name <span class="text-red-500">*</span></label>
                        <input type="text" id="storeName" name="storeName" value="<?php echo htmlspecialchars($storeName); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    
                    <!-- Associated Cashier (Read Only) -->
                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900">Associated Cashier Account</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fa-solid fa-user-shield text-gray-400"></i>
                            </div>
                            <input type="text" value="<?php echo htmlspecialchars($userName); ?>" readonly class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full pl-10 p-2.5 cursor-not-allowed">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Linked user account for this store.</p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                     <label for="aboutStore" class="block mb-2 text-sm font-medium text-gray-900">Description <span class="text-red-500">*</span></label>
                     <textarea id="aboutStore" name="aboutStore" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required><?php echo htmlspecialchars($aboutStore); ?></textarea>
                </div>
                
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 pt-4">Operating Hours & Status</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                     <!-- Open Time -->
                     <div>
                        <label for="time_open" class="block mb-2 text-sm font-medium text-gray-900">Opening Time <span class="text-red-500">*</span></label>
                        <input type="time" id="time_open" name="time_open" value="<?php echo $time_open; ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>

                    <!-- Close Time -->
                     <div>
                        <label for="time_close" class="block mb-2 text-sm font-medium text-gray-900">Closing Time <span class="text-red-500">*</span></label>
                        <input type="time" id="time_close" name="time_close" value="<?php echo $time_close; ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>

                    <!-- Status -->
                    <div>
                         <label for="open_close" class="block mb-2 text-sm font-medium text-gray-900">Status <span class="text-red-500">*</span></label>
                         <select id="open_close" name="open_close" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="Open" <?php if($open_close=="Open") echo "selected"; ?>>🟢 Open</option>
                            <option value="Closed" <?php if($open_close=="Closed") echo "selected"; ?>>🔴 Closed</option>
                         </select>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t font-medium">
                    <a href="dev_store_delete.php?ref=<?php echo $storeID; ?>" onclick="return confirm('Are you sure you want to delete this store? This will also permanently delete the associated Cashier account.');" class="text-red-600 hover:text-red-800 hover:underline text-sm font-semibold">
                        <i class="fa-solid fa-trash mr-1"></i> Delete Store
                    </a>
                    
                    <div class="flex items-center space-x-4">
                        <a href="dev_store.php" class="text-gray-500 hover:text-gray-700 hover:underline">Cancel</a>
                        <button type="submit" name="update" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-lg transform active:scale-95 transition-transform">
                            <i class="fa-solid fa-save mr-1"></i> Update Store
                        </button>
                    </div>
                </div>

             </form>
        </div>
    </main>

    <?php include 'dev_core/dev_footer.php'; ?>
</body>
</html>