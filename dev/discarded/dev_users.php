<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'dev_core/dev_head.php'; 
    include("../database/connect.php");
    include("dev_validation.php"); 
    ?>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'dev_core/dev_navbar.php'; ?>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Manage Users
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    View and manage cashier accounts associated with stores.
                </p>
                <?php
                if(isset($_SESSION['toast_msg'])) {
                    $type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'info';
                    $color = ($type == 'error') ? 'red' : 'green';
                    echo '<div class="mt-4 p-4 text-sm text-'.$color.'-800 rounded-lg bg-'.$color.'-50 border border-'.$color.'-100" role="alert">'. $_SESSION['toast_msg'] .'</div>';
                    unset($_SESSION['toast_msg']);
                    unset($_SESSION['toast_type']);
                }
                ?>
            </div>
            <!-- <div class="mt-4 flex md:mt-0 md:ml-4">
                <a href="dev_user_new.php" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fa-solid fa-plus mr-2"></i> Add Custom User
                </a>
            </div> -->
        </div>

        <!-- Users Table -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Associated Store</th>
                             <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password (Encrypted?)</th> 
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        $sql = "SELECT c.userID, c.userName, c.password, s.storeName, s.storeID 
                                FROM kahoodtracker_cashier c 
                                LEFT JOIN kahoodtracker_store s ON c.storeID = s.storeID
                                ORDER BY c.userID ASC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $storeDisplay = $row['storeName'] ? $row['storeName'] : '<span class="text-red-500 italic">No Store Linked</span>';
                                ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        #<?php echo $row['userID']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                                 <i class="fa-solid fa-user"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo $row['userName']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <?php echo $storeDisplay; ?>
                                    </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 font-mono">
                                        ••••••
                                    </td> 
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="dev_user_edit.php?ref=<?php echo $row['userID']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                        <a href="dev_user_delete.php?ref=<?php echo $row['userID']; ?>" onclick="return confirm('Are you sure you want to delete this user? The associated store will not be deleted but will lose access.');" class="text-red-600 hover:text-red-900">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include 'dev_core/dev_footer.php'; ?>
</body>
</html>
