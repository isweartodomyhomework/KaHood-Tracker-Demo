<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • New Food</title>
    <?php include 'admin_core/admin_head.php'; 
      include("../database/connect.php");
      include("../admin/validation.php");
    ?>
    <?php 
    // gets store ID from the respective user logged in
    $userName =  $_SESSION['userName']; 
    $sql="SELECT * FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
        while($row=mysqli_fetch_assoc($result)){
             $storeID =  $row['storeID'];
        }
    }
    ?> 
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 max-w-2xl mx-auto">
             <div class="mb-4">
                <a href="profile_menu.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Menu
                </a>
             </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Add New Menu Item</h2>
                    <p class="text-gray-500">Add a new food item to your store's menu.</p>
                </div>
                
                <form action="profile_menu_add_act.php" method="POST" class="p-6 space-y-6">
                    
                    <div>
                        <label for="storeID" class="block text-sm font-medium text-gray-700">Store ID</label>
                        <input type="text" name="storeID" id="storeID" value="<?php echo $storeID; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="food" class="block text-sm font-medium text-gray-700">Food Name <span class="text-red-500">*</span></label>
                        <input type="text" name="food" id="food" placeholder="e.g. Nasi Lemak" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                         <div>
                            <label for="price" class="block text-sm font-medium text-gray-700">Price (RM) <span class="text-red-500">*</span></label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                  <span class="text-gray-500 sm:text-sm">RM</span>
                                </div>
                                <input type="number" step="0.01" name="price" id="price" placeholder="0.00" required class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-12 sm:text-sm border-gray-300 rounded-md">
                            </div>
                        </div>

                         <div>
                            <label for="foodDesc" class="block text-sm font-medium text-gray-700">Est. Time (mins) <span class="text-red-500">*</span></label>
                            <input type="number" name="foodDesc" id="foodDesc" placeholder="e.g. 15" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <p class="mt-1 text-xs text-gray-500">How long to prepare?</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="profile_menu.php" class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" name="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Add Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>