<!DOCTYPE html>
<html lang="en">

<head>
  <title>Admin Tracker • Manage Menu</title>
  <?php include 'admin_core/admin_head.php';
  include("../database/connect.php");
  include("../admin/validation.php"); ?>

  <?php // gets store ID from the respective user logged in

  $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
  $sql = "SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";
  $result = mysqli_query($conn, $sql);
  $count = 0;
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $storeID =  $row['storeID'];
      // $_SESSION['user_id'] =  $row['userID'];
    }
  }
  ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>

    <div class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <div class="mt-8 bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">

                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Menu List Management</h2>
                        <p class="text-gray-500 text-sm">Add or edit your menu items.</p>
                    </div>
                    <a href="profile_menu_add.php" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Add New Item
                    </a>
                </div>
                
                 <!-- Search -->
                <div class="mt-4 relative max-w-sm">
                     <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    </div>
                    <input type="text" id="myInput" onkeyup="searchFunction()" class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm py-2 border" placeholder="Search for Food Name">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500" id="myTable">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                        <tr>
                            <th scope="col" class="px-6 py-3">No.</th>
                            <th scope="col" class="px-6 py-3">Food Title</th>
                            <th scope="col" class="px-6 py-3">ETA (Mins)</th>
                            <th scope="col" class="px-6 py-3">Price (RM)</th>
                            <th scope="col" class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <?php
                      $sql = "SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID'";
                      $result = mysqli_query($conn, $sql);
                      $count = 0;
                      if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                          $count++;
                          $id = $row['id'];
                      ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4"><?php echo $count; ?></td>
                             <td class="px-6 py-4 font-medium text-gray-900"><?php echo $row['food']; ?></td>
                             <td class="px-6 py-4"><?php echo $row['foodDesc']; ?> min</td>
                             <td class="px-6 py-4 font-bold text-gray-900"><?php echo $row['price']; ?></td>
                             <td class="px-6 py-4 flex gap-2">
                                <a href="profile_menu_update.php?ref=<?php echo $row["id"]; ?>" class="text-blue-600 hover:underline hover:text-blue-800">
                                    <i class="fa-solid fa-pen-to-square"></i> Update
                                </a>
                                 <a href="profile_menu_delete.php?ref=<?php echo $row['id']; ?>" onclick="javascript: return confirm('Are you sure? This action cannot be undone.');" class="text-red-600 hover:underline hover:text-red-800 ml-3">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                             </td>
                        </tr>
                      <?php }} else { echo '<tr><td colspan="5" class="px-6 py-4 text-center">No menu items found.</td></tr>'; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  <?php include 'admin_core/admin_footer.php'; ?>

  <script>
    // ? script for fade animation at alert feedback
    var close = document.getElementsByClassName("closebtn");
    var i;

    for (i = 0; i < close.length; i++) {
      close[i].onclick = function() {
        var div = this.parentElement;
        div.style.opacity = "0";
        setTimeout(function() {
          div.style.display = "none";
        }, 600);
      }
    }
  </script>

  <script>
    // ? script for search in table 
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
</body>

</html>