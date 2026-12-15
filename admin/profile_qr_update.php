<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Update QR</title>
    <?php include 'admin_core/admin_head.php'; 
      include("../database/connect.php");
      include("../admin/validation.php");
    ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <?php include 'admin_core/admin_log.php'; ?>

        <div class="mt-8 max-w-2xl mx-auto">
             <div class="mb-4">
                <a href="profile.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Profile
                </a>
             </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Update QR Code payment</h2>
                    <p class="text-gray-500">Update your store's DuitNow/QR Pay code.</p>
                </div>
                
                <form action="upload.php" method="post" enctype="multipart/form-data" class="p-6 space-y-6">
                    <input type="hidden" name="storeID" value="<?php echo $storeID; ?>">

                    <!-- Current QR Display -->
                    <div class="text-center">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Current QR Code</h3>
                        <?php 
                            $sql = "SELECT * FROM kahoodtracker_store WHERE storeID = $storeID ";
                            $res = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($res) > 0)
                            {
                                while($row=mysqli_fetch_assoc($res))
                                {
                                    $image_name = $row['image_name'];
                                    if($image_name=="")
                                    {
                                        echo "<div class='p-4 bg-gray-100 rounded-lg text-gray-500'>No QR Image Set</div>";
                                    }
                                    else
                                    {
                                        ?>
                                         <div class="inline-block border-4 border-gray-100 rounded-lg p-2">
                                            <img src="images/<?php echo $image_name; ?>" alt="QR Code" class="max-w-[200px] h-auto mx-auto rounded">
                                         </div>
                                        <?php
                                    }
                                }
                            }
                        ?>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload New QR Code</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload a file</span>
                                    <input id="file" name="file" type="file" class="sr-only" required>
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="rounded-md bg-yellow-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fa-solid fa-triangle-exclamation text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Recommendation</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>Please ensure your chosen image is a <b>1:1 ratio</b> (Square) for best display.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="profile.php" class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" name="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Update QR
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>