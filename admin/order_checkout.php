<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Checkout</title>
    <?php include 'admin_core/admin_head.php'; 
      include("../database/connect.php");
      include("../admin/validation.php");
    ?>

    <?php
      // Retrieve data
      if(isset($_GET['ref'])) {
        $id = $_GET['ref'];
        
        $sql = "SELECT * FROM kahoodtracker_food WHERE id = '$id'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $food = $row['food'];
                $foodDesc = $row['foodDesc'];
                $price = $row['price'];
            }
        }
      } else {
        header("location:order_new.php?&message=ID not found");
      }
    ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 max-w-2xl mx-auto">
             <div class="mb-4">
                <a href="order_new.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Selection
                </a>
             </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Confirm Order</h2>
                    <p class="text-gray-500">Review the details below before creating the order.</p>
                </div>
                
                <form method="POST" action="order_checkout_act.php" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Food ID -->
                        <div>
                            <label for="id" class="block text-sm font-medium text-gray-700">Food ID</label>
                            <input type="text" name="id" id="id" value="<?php echo $id; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                        </div>

                        <!-- Selected Food -->
                        <div>
                            <label for="food" class="block text-sm font-medium text-gray-700">Food Name</label>
                            <input type="text" name="food" id="food" value="<?php echo $food; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700">Price (RM)</label>
                            <input type="text" name="price" id="price" value="<?php echo $price; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                        </div>

                         <!-- ETA -->
                        <div>
                            <label for="foodDesc" class="block text-sm font-medium text-gray-700">ETA (Mins per Qty)</label>
                            <input type="text" name="foodDesc" id="foodDesc" value="<?php echo $foodDesc; ?>" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-500 cursor-not-allowed">
                        </div>
                    </div>
                    
                    <!-- Quantity Input -->
                    <div>
                         <label for="qty" class="block text-sm font-medium text-gray-900">Quantity</label>
                         <input type="number" name="qty" id="qty" value="1" min="1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                         <p class="mt-1 text-sm text-gray-500">Total price will be calculated automatically.</p>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <a href="order_new.php" class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" name="submit" class="px-4 py-2 bg-blue-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Confirm Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>