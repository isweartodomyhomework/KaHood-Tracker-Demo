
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
    
    <!-- Stats Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Developer Dashboard</h1>
            <p class="text-gray-500 mt-1">Manage and monitor all registered stores.</p>
        </div>
        
        <?php 
          $sql3 = "SELECT * FROM kahoodtracker_store";
          $result3 = $conn->query($sql3); 
          $totalStore = mysqli_num_rows($result3);
        ?>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center pr-8">
             <div class="p-3 bg-blue-50 text-blue-600 rounded-full mr-4">
                <i class="fa-solid fa-store text-xl"></i>
             </div>
             <div>
                 <p class="text-sm font-medium text-gray-500">Total Stores</p>
                 <p class="text-2xl font-bold text-gray-900"><?php echo $totalStore; ?></p>
             </div>
        </div>
    </div>

    <!-- Store List -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
        <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Registered Stores</h2>
            <a href="dev_new.php" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2 transition-colors">
                <i class="fa-solid fa-plus mr-1"></i> Add New
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th scope="col" class="px-6 py-3">Store Name</th>
                        <th scope="col" class="px-6 py-3">Description</th>
                        <th scope="col" class="px-6 py-3">Rating</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Hours</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php
                  $sql="SELECT * FROM kahoodtracker_store";
                  $result=mysqli_query($conn,$sql);

                  if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $storeID = $row['storeID'];
                    $storeName = $row['storeName'];
                    $aboutStore = $row['aboutStore'];
                    $open_close = $row['open_close'];
                    $time_open = $row['time_open'];
                    $time_close = $row['time_close'];
                  
                    // Calc Ratings
                    $sql0 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND NOT giveStar = '0'";
                    $result0 = $conn->query($sql0);    
                    $totalOrder = mysqli_num_rows($result0);     
                    
                    $sql1 = "SELECT SUM(giveStar) AS total_stars FROM kahoodtracker_order WHERE storeID = '$storeID'";
                    $res1 = mysqli_query($conn, $sql1);
                    $avgStar = "N/A";

                    if(mysqli_num_rows($res1) > 0){
                      while($r=mysqli_fetch_assoc($res1)){
                        $total_star = $r['total_stars'];
                        if ($total_star != "" && $totalOrder > 0){
                          $avgStar = round(($total_star / $totalOrder), 1);
                        }
                      }
                    }
                ?>
                    <tr class="bg-white hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            <?php echo $storeName; ?>
                        </td>
                        <td class="px-6 py-4">
                            <p class="truncate w-48" title="<?php echo $aboutStore; ?>"><?php echo $aboutStore; ?></p>
                        </td>
                        <td class="px-6 py-4">
                             <div class="flex items-center">
                                <?php if($avgStar != "N/A"): ?>
                                <svg class="w-4 h-4 text-yellow-300 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                    <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z"/>
                                </svg>
                                <span class="font-bold text-gray-900"><?php echo $avgStar; ?></span>
                                <span class="text-xs text-gray-500 ml-1">(<?php echo $totalOrder; ?>)</span>
                                <?php else: ?>
                                <span class="text-gray-400 text-xs italic">No ratings</span>
                                <?php endif; ?>
                             </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($open_close == "Open"): ?>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-200">Open</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded border border-red-200">Closed</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-xs font-mono text-gray-600">
                             <?php echo $time_open . ' - ' . $time_close; ?>
                        </td>
                    </tr>
                <?php 
                  }} else {
                      echo "<tr><td colspan='5' class='px-6 py-4 text-center text-gray-500'>No stores found.</td></tr>";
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