<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'dev_core/dev_head.php'; 
    include("../database/connect.php");
    include("dev_validation.php");

    $userID = $_GET['ref'];
    $sql = "SELECT c.*, s.storeName FROM kahoodtracker_cashier c 
            LEFT JOIN kahoodtracker_store s ON c.storeID = s.storeID 
            WHERE c.userID = '$userID'";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userName = $row['userName'];
        $password = $row['password'];
        $storeName = $row['storeName'];
        $storeID = $row['storeID'];
    } else {
        echo "User not found";
        exit();
    }
    ?>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <?php include 'dev_core/dev_navbar.php'; ?>
    
    <main class="flex-grow max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
         <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Edit User</h1>
            <p class="text-gray-500 mt-1">Manage credentials for <?php echo htmlspecialchars($userName); ?></p>
        </div>

        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200 p-8">
             <form method="POST" action="dev_user_edit_act.php?ref=<?php echo $userID; ?>" class="space-y-6">
                
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">Account Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Stores -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Associated Store</label>
                        <input type="text" value="<?php echo htmlspecialchars($storeName . " (ID: $storeID)"); ?>" readonly class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                        <p class="mt-1 text-xs text-gray-500">Store linking is managed via Manage Stores.</p>
                    </div>

                    <!-- User ID -->
                    <div>
                         <label class="block mb-2 text-sm font-medium text-gray-900">User ID</label>
                         <input type="text" value="<?php echo $userID; ?>" readonly class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Username -->
                    <div>
                        <label for="userName" class="block mb-2 text-sm font-medium text-gray-900">Username <span class="text-red-500">*</span></label>
                        <input type="text" id="userName" name="userName" value="<?php echo htmlspecialchars($userName); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password <span class="text-red-500">*</span></label>
                        <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t font-medium">
                     <a href="dev_user_delete.php?ref=<?php echo $userID; ?>" onclick="return confirm('Are you sure you want to delete this user?');" class="text-red-600 hover:text-red-800 hover:underline text-sm font-semibold">
                        <i class="fa-solid fa-trash mr-1"></i> Delete User
                    </a>

                    <div class="flex items-center space-x-4">
                        <a href="dev_users.php" class="text-gray-500 hover:text-gray-700 hover:underline">Cancel</a>
                        <button type="submit" name="update" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-lg transform active:scale-95 transition-transform">
                            <i class="fa-solid fa-save mr-1"></i> Update User
                        </button>
                    </div>
                </div>

             </form>
        </div>
    </main>

    <?php include 'dev_core/dev_footer.php'; ?>
</body>
</html>
