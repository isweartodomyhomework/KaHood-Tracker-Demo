<!DOCTYPE html>
<html lang="en">
<head>
<title>Admin Tracker • New Order</title>
<?php include 'admin_core/admin_head.php'; 
  include("../database/connect.php");
  include("../admin/validation.php");?>

  <?php 
  // gets store ID from the respective user logged in

    $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    $count = 0;
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
      $storeID = $row['storeID']; 
    }
    }
  ?>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>
    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
             <div class="text-center mb-8 relative">
                <h1 class="text-2xl font-bold text-gray-800">New Order</h1>
                <p class="text-gray-500">Select food items to add to the cart.</p>
                <a href="order_cart.php" class="absolute top-0 right-0 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all transform hover:scale-105">
                     <i class="fa-solid fa-cart-shopping mr-2"></i> Cart 
                     <span id="cartBadge" class="ml-2 bg-white text-blue-600 py-0.5 px-2 rounded-full text-xs font-bold">
                        <?php 
                            $cCount = 0;
                            if(isset($_SESSION['cart'])) {
                                foreach($_SESSION['cart'] as $c) { $cCount += $c['qty']; }
                            }
                            echo $cCount;
                        ?>
                     </span>
                </a>
             </div>

             <!-- Search -->
             <div class="max-w-md mx-auto mb-6 relative">
                 <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </div>
                <input type="text" id="myInput" onkeyup="searchFunction()" class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 py-3 shadow-sm border" placeholder="Search for Food Name">
             </div>

             <!-- Table -->
             <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500" id="myTable">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                        <tr>
                            <th scope="col" class="px-6 py-3">Food ID</th>
                            <th scope="col" class="px-6 py-3">Food Name</th>
                            <th scope="col" class="px-6 py-3">ETA (Mins)</th>
                            <th scope="col" class="px-6 py-3">Price (RM)</th> 
                            <th scope="col" class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <?php
                        $sql="SELECT * FROM kahoodtracker_food WHERE storeID = $storeID";
                        $result=mysqli_query($conn,$sql);
                        if(mysqli_num_rows($result) > 0){
                        while($row=mysqli_fetch_assoc($result)){
                        $id=$row['id'];
                      ?>
                      <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">#<?php echo $row['id']; ?></td>
                        <td class="px-6 py-4 font-bold text-gray-800 text-lg"><?php echo $row['food']; ?></td>
                        <td class="px-6 py-4"><?php echo $row['foodDesc']; ?> min</td>
                        <td class="px-6 py-4 font-mono font-medium text-gray-900"><?php echo $row['price']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="addToCart(<?php echo $id; ?>, this)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all active:scale-95">
                                <i class="fa-solid fa-cart-plus mr-2"></i> Add
                            </button>
                        </td>
                      </tr>
                      <?php }} else { echo '<tr><td colspan="5" class="px-6 py-4 text-center">No food items found.</td></tr>'; } ?>
                    </tbody>
                </table>
             </div>
        </div>
    </div>

<script>
    function addToCart(id, btn) {
        // Visual Feedback
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';
        btn.disabled = true;

        $.ajax({
            url: 'order_cart_add.php',
            type: 'POST',
            data: { id: id, qty: 1 },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Update Badge
                    document.getElementById('cartBadge').innerText = response.cartCount;
                    
                    // Button Success State
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
                    btn.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                    btn.classList.add('bg-green-500', 'hover:bg-green-600');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalContent;
                        btn.disabled = false;
                        btn.classList.add('bg-orange-500', 'hover:bg-orange-600');
                        btn.classList.remove('bg-green-500', 'hover:bg-green-600');
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            },
            error: function() {
                alert('Network Error');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }
        });
    }
</script>


<script>  // ? script for search in table 
  function searchFunction() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[1]; //this array determines which col you want to focus on
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }       
    }
  }
</script>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>