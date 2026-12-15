<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    include 'dev_core/dev_head.php'; 
    include("../database/connect.php");
    include("dev_validation.php");
    ?>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script>
    $(document).ready(function() {
        $("#search-box").keyup(function() {
            $.ajax({
                type: "POST",
                url: "dev_new_autofill.php",
                data: 'keyword=' + $(this).val(),
                success: function(data) {
                    $("#suggesstion-box").show();
                    $("#suggesstion-box").html(data);
                }
            });
        });
    });
    function selectCountry(val) {
        $("#search-box").val(val);
        $("#suggesstion-box").hide();
    }
    </script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <?php include 'dev_core/dev_navbar.php'; ?>
    
    <main class="flex-grow max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Add New Store</h1>
            <p class="text-gray-500 mt-1">Register a new store and create its cashier account.</p>
            <?php
            // Show errors/messages
            if(isset($_SESSION['toast_msg'])) {
                $type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'info';
                $color = ($type == 'error') ? 'red' : 'green';
                echo '<div class="mt-4 p-4 text-sm text-'.$color.'-800 rounded-lg bg-'.$color.'-50 border border-'.$color.'-100" role="alert">'. $_SESSION['toast_msg'] .'</div>';
                unset($_SESSION['toast_msg']);
                unset($_SESSION['toast_type']);
            }
            ?>
        </div>

        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200 p-8">
             <form method="POST" action="dev_new_act.php" class="space-y-6">
                
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">Store Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Store ID -->
                    <div class="relative">
                        <label for="search-box" class="block mb-2 text-sm font-medium text-gray-900">Store ID <span class="text-red-500">*</span></label>
                        <input type="number" id="search-box" name="storeID" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Enter unique ID (e.g. 101)" required>
                        <!-- Autocomplete dropdown -->
                        <div id="suggesstion-box" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg"></div>
                        <p class="mt-1 text-xs text-gray-500">Check if ID is available.</p>
                    </div>

                    <!-- Store Name -->
                    <div>
                        <label for="storeName" class="block mb-2 text-sm font-medium text-gray-900">Store Name <span class="text-red-500">*</span></label>
                        <input type="text" id="storeName" name="storeName" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Burger King" required>
                    </div>
                </div>

                <!-- Description -->
                <div>
                     <label for="aboutStore" class="block mb-2 text-sm font-medium text-gray-900">Description</label>
                     <textarea id="aboutStore" name="aboutStore" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Short description of the store..."></textarea>
                </div>

                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 pt-4">Cashier Account</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Username -->
                     <div>
                        <label for="userName" class="block mb-2 text-sm font-medium text-gray-900">Username <span class="text-red-500">*</span></label>
                        <input type="text" id="userName" name="userName" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. cashier101" required>
                    </div>

                    <!-- Password -->
                     <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password <span class="text-red-500">*</span></label>
                        <input type="text" id="password" name="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Default password" required>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t font-medium">
                    <a href="dev_store.php" class="text-gray-500 hover:text-gray-700 hover:underline">Cancel</a>
                    <button type="submit" name="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-lg transform active:scale-95 transition-transform">
                        <i class="fa-solid fa-plus mr-1"></i> Register Store
                    </button>
                </div>

             </form>
        </div>
    </main>

    <?php include 'dev_core/dev_footer.php'; ?>
</body>
</html>