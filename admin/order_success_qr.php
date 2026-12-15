<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • QR code 🧾</title>
    <?php include 'admin_core/admin_head.php'; 
    include("../database/connect.php");
    include("../admin/validation.php");?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <?php include 'admin_core/admin_log.php'; // ! cannot be removed ?>

    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full"> 
        
        <div class="mt-8 text-center mb-8">
             <a href="javascript:history.back()" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <i class="fa-solid fa-arrow-left mr-2"></i> Go Back
            </a>
        </div>

        <div class="max-w-xl mx-auto bg-white rounded-lg shadow-md p-8 text-center">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Scan QR Code</h1>
            
            <?php 
                $sql = "SELECT * FROM kahoodtracker_store WHERE storeID = $storeID ";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                if($count>0)
                {
                    while($row=mysqli_fetch_assoc($res))
                    {
                        $image_name = $row['image_name'];
                        if($image_name=="")
                        {
                            echo "<div class='p-4 bg-red-50 text-red-700 rounded-md'>QR Image not available.</div>";
                        }
                        else
                        {
                            ?>
                             <div class="border-4 border-gray-100 rounded-lg p-4 inline-block">
                                <img src="images/<?php echo $image_name; ?>" alt="QR Code" class="max-w-full h-auto object-contain mx-auto" style="max-height: 500px;">
                             </div>
                            <?php
                        }
                    }
                }
                else
                {
                    echo "<div class='p-4 bg-red-50 text-red-700 rounded-md'>Category/Store not found.</div>";
                }
            ?>
            <div class="mt-8">
                <button onclick="history.back()" class="w-full sm:w-auto px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Done Scanning
                </button>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>