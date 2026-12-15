<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'dev_core/dev_head.php'; 
  include("../database/connect.php");
  include("dev_validation.php");?>
  
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <?php include 'dev_core/dev_navbar.php'; ?>
    
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        
        <?php
        if(isset($_SESSION['store'])) {
            // Echoed by footer toast logic usually, but if legacy code relies on inline:
            // The footer handles it now.
        }
        ?>

        <!-- Header & Search -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Store Management</h1>
                <p class="text-sm text-gray-500">View and update store details.</p>
            </div>
            <div class="relative w-full sm:w-80">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                     <i class="fa-solid fa-search text-gray-400"></i>
                </div>
                <input type="text" id="myInput" onkeyup="searchFunction()" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 shadow-sm" placeholder="Search Store Name...">
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
             <div class="overflow-x-auto">
                 <table class="w-full text-sm text-left text-gray-500" id="myTable">
                     <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                         <tr>
                             <th scope="col" class="px-6 py-3">Store ID</th>
                             <th scope="col" class="px-6 py-3">Store Name</th>
                             <th scope="col" class="px-6 py-3">Description</th>
                             <th scope="col" class="px-6 py-3">Status</th>
                             <th scope="col" class="px-6 py-3">Hours</th>
                             <th scope="col" class="px-6 py-3 text-right">Actions</th>
                         </tr>
                     </thead>
                     <tbody class="divide-y divide-gray-200">
                         <?php
                            $sql="SELECT * FROM kahoodtracker_store";
                            $result=mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result) > 0){
                                while($row=mysqli_fetch_assoc($result)){
                                    $storeID=$row['storeID'];
                                    $open_close = $row['open_close'];
                         ?>
                         <tr class="bg-white hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-mono font-medium text-gray-900">
                                #<?php echo $storeID; ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <?php echo $row['storeName']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <p class="truncate w-48" title="<?php echo $row['aboutStore']; ?>"><?php echo $row['aboutStore']; ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($open_close == "Open"): ?>
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-200">Open</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded border border-red-200">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-gray-600">
                                <?php echo $row['time_open'] . ' - ' . $row['time_close']; ?>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="dev_store_update.php?ref=<?php echo $row['storeID']; ?>" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                            </td>
                         </tr>
                         <?php 
                                }
                            } else {
                                echo '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No stores found.</td></tr>';
                            } 
                         ?>
                     </tbody>
                 </table>
             </div>
        </div>
    </main>

    <?php include 'dev_core/dev_footer.php'; ?>

    <script>
    function searchFunction() {
      var input, filter, table, tr, td, i, txtValue;
      input = document.getElementById("myInput");
      filter = input.value.toUpperCase();
      table = document.getElementById("myTable");
      tr = table.getElementsByTagName("tr");
      
      // Loop through all table rows, and hide those who don't match the search query
      // Start from 1 to skip the header row
      for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[1]; // Column 1 is Store Name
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