<!DOCTYPE html>
<html lang="en">
<head>
<title>Admin Tracker • Profile</title>
<?php include 'admin_core/admin_head.php'; 
  include("../database/connect.php");
  include("../admin/validation.php");?>

<?php // gets store ID from the respective user logged in
    
    $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    //$count = 0;
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
  
    $storeID = $row['storeID']; 

}}?> 

</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>

    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 space-y-8">

              <?php
              $sql="SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";
              $result=mysqli_query($conn,$sql);
              if(mysqli_num_rows($result) > 0){
                while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $storeName = $row['storeName'];
                    $aboutStore = $row['aboutStore'];
                    $time_open = $row['time_open'];
                    $time_close = $row['time_close'];
                    $open_close = $row['open_close'];
                }
              }
             ?>

            <!-- Store Details Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">Your Store Details</h2>
                    <a href="profile_about_update.php" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">Update Details</a>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Store Info</h3>
                        <div class="space-y-3">
                             <div>
                                <span class="block text-gray-500 text-xs">Store Name</span>
                                <span class="text-lg font-semibold text-gray-900"><?php echo $storeName; ?></span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-xs">Unique Store ID</span>
                                <span class="text-lg font-mono text-gray-800 bg-gray-100 px-2 py-1 rounded inline-block">#<?php echo $storeID; ?></span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-xs">Status</span>
                                <?php 
                                    if($open_close=="Open") {
                                        echo '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Open</span>';
                                    } elseif($open_close=="Closed") {
                                        echo '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Closed</span>';
                                    } else {
                                        echo '<span class="text-gray-500">N/A</span>';
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Details</h3>
                        <div class="space-y-3">
                             <div>
                                <span class="block text-gray-500 text-xs">Operation Hours</span>
                                <span class="text-gray-900"><?php echo $time_open; ?> - <?php echo $time_close; ?></span>
                            </div>
                            <div>
                                <span class="block text-gray-500 text-xs">About</span>
                                <p class="text-gray-700 text-sm leading-relaxed"><?php echo $aboutStore; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">QR Code Payment</h2>
                    <a href="profile_qr_update.php" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">Update QR</a>
                </div>
                <div class="p-6 flex justify-center bg-gray-50">
                    <?php 
                        $sql = "SELECT * FROM kahoodtracker_store WHERE storeID = $storeID ";
                        $res = mysqli_query($conn, $sql);
                        if(mysqli_num_rows($res)>0) {
                            while($row=mysqli_fetch_assoc($res)) {
                                $image_name = $row['image_name'];
                                if($image_name=="") {
                                    echo "<div class='text-gray-400 italic'>Image not Available</div>";
                                } else {
                                    echo '<img src="images/'.$image_name.'" alt="QR Code" class="max-w-xs rounded-lg shadow-sm border">';
                                }
                            }
                        } else {
                             echo "<div class='text-red-500'>Category not Added.</div>";
                        }
                    ?>
                </div>
            </div>

             <!-- Menu Preview -->
             <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">Menu Preview</h2>
                     <a href="profile_menu.php" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">Manage Menu</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">No.</th>
                                <th class="px-6 py-3">Food Title</th>
                                <th class="px-6 py-3">ETA</th>
                                <th class="px-6 py-3">Price</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                           <?php 
                            $sql="SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID' LIMIT 5";
                            $result=mysqli_query($conn,$sql);
                            $count = 0;
                            if(mysqli_num_rows($result) > 0){
                                while($row=mysqli_fetch_assoc($result)){
                                $count++;
                           ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4"><?php echo $count; ?></td>
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo $row['food']; ?></td>
                                <td class="px-6 py-4"><?php echo $row['foodDesc']; ?> min</td>
                                <td class="px-6 py-4 font-semibold">RM <?php echo $row['price']; ?></td>
                            </tr>
                           <?php }} else { echo '<tr><td colspan="4" class="px-6 py-4 text-center">No menu items yet.</td></tr>'; } ?>
                        </tbody>
                    </table>
                     <?php if(mysqli_num_rows($result) >= 5) { ?>
                        <div class="p-4 text-center border-t">
                            <a href="profile_menu.php" class="text-blue-600 hover:underline">View all items</a>
                        </div>
                    <?php } ?>
                </div>
             </div>

        </div>
    </div>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>