<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Update Store</title>
    <?php include 'admin_core/admin_head.php'; 
      include("../database/connect.php");
      include("../admin/validation.php");
    ?>
    <?php 
    // gets store ID from the respective user logged in
    $userName =  $_SESSION['userName']; 
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
        while($row=mysqli_fetch_assoc($result)){
             $storeID = $row['storeID']; 
        }
    }

    // Retrieve data
    $id = $storeID;
    $sql = "SELECT * FROM kahoodtracker_store WHERE storeID = '$id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $storeName = $row['storeName'];
            $aboutStore = $row['aboutStore'];
            $time_open = $row['time_open'];
            $time_close = $row['time_close'];
            $open_close = $row['open_close'];
        }
    }
    ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 max-w-2xl mx-auto">
             <div class="mb-4">
                <a href="profile.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Profile
                </a>
             </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Update Store Details</h2>
                    <p class="text-gray-500">Edit your store information.</p>
                </div>
                
                <form action="profile_about_update_act.php?ref=<?php echo $id; ?>" method="POST" class="p-6 space-y-6">
                    
                    <div>
                        <label for="storeID" class="block text-sm font-medium text-gray-700">Store ID</label>
                        <input type="text" name="storeID" id="storeID" value="<?php echo $storeID; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="storeName" class="block text-sm font-medium text-gray-700">Store Name <span class="text-red-500">*</span></label>
                        <input type="text" name="storeName" id="storeName" value="<?php echo $storeName; ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="aboutStore" class="block text-sm font-medium text-gray-700">About Store <span class="text-red-500">*</span></label>
                        <textarea name="aboutStore" id="aboutStore" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"><?php echo $aboutStore; ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="time_open" class="block text-sm font-medium text-gray-700">Open Time <span class="text-red-500">*</span></label>
                            <input type="time" name="time_open" id="time_open" value="<?php echo $time_open; ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="time_close" class="block text-sm font-medium text-gray-700">Closing Time <span class="text-red-500">*</span></label>
                            <input type="time" name="time_close" id="time_close" value="<?php echo $time_close; ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                         <div>
                            <label for="open_close" class="block text-sm font-medium text-gray-700">Store Status <span class="text-red-500">*</span></label>
                            <select name="open_close" id="open_close" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                <option value="Open" <?php if($open_close=="Open") echo "selected"; ?>>🟢 Open</option>
                                <option value="Closed" <?php if($open_close=="Closed") echo "selected"; ?>>🔴 Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                        <button type="submit" name="update" class="w-full sm:w-auto flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Update Details
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>