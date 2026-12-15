<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • Home</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php'; ?>
  
  <!-- jQuery for Autocomplete -->
  <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
  <script>
  $(document).ready(function() {
      $("#storeID_input_index").keyup(function() {
          $.ajax({
              type: "POST",
              url: "insert_autofill.php",
              data: 'keyword=' + $(this).val(),
              success: function(data) {
                  $("#suggesstion-box-index").show();
                  $("#suggesstion-box-index").html(data);
              }
          });
      });
  });
  // Renaming function to avoid global conflicts if any (though insert.php is separate)
  function selectCountry(name, id) {
      $("#storeID_input_index").val(name);
      $("#storeID_hidden_index").val(id);
      $("#suggesstion-box-index").hide();
  }
  </script>
  <style>
      #suggesstion-box-index ul {
          background-color: white;
          border: 1px solid #e5e7eb;
          list-style: none;
          padding: 0;
          margin: 0;
          border-radius: 0.5rem;
          box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
          max-height: 200px;
          overflow-y: auto;
          text-align: left; /* Ensure left alignment */
      }
      #suggesstion-box-index ul li {
          padding: 0.75rem 1rem;
          cursor: pointer;
          border-bottom: 1px solid #f3f4f6;
          color: #374151;
      }
      #suggesstion-box-index ul li:hover {
          background-color: #f3f4f6;
      }
  </style>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'core/navbar.php'; ?>

    <main class="flex-grow w-full">
        <!-- Hero Section -->
        <div class="relative w-full min-h-[600px] flex items-center justify-center overflow-hidden">
            <img src="https://1.bp.blogspot.com/-oegHBdnyImk/XVD5_1xeNyI/AAAAAAAAELA/Tb9NMZ_bpYoX_49q6-k6Nrq7DWGTowR9wCEwYBhgL/s1600/cafe%2BKHAR.jpg"
                 class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Cafe Background">
            
            <div class="relative z-10 container mx-auto px-4 flex flex-col justify-center items-center text-center py-20">
                <h1 class="mb-6 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl drop-shadow-lg">
                    Welcome to <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">KHAR Cafe</span><br> Food Tracking Service
                </h1>
                
                <!-- Tracking Form -->
                <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-white/20 mt-4 transition-all hover:shadow-blue-500/20">
                    <form action="tracking.php" method="GET" class="space-y-6">
                        <div class="text-center">
                            <h5 class="text-2xl font-bold text-gray-800 mb-2">Track Your Order</h5>
                            <p class="text-sm text-gray-500">Enter your details below to check status</p>
                        </div>
                        
                        <div class="space-y-5">
                            <!-- Store Search with Autocomplete -->
                        <div class="relative text-left group">
                            <label for="storeID_input_index" class="block mb-2 text-xs font-bold uppercase text-gray-500 tracking-wider ml-1">Store Name</label>
                            <input type="hidden" name="storeID" id="storeID_hidden_index" required>
                            
                            <div class="flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-4 focus-within:ring-blue-100 focus-within:border-blue-500 hover:shadow-lg transition-all duration-300 transform group-hover:-translate-y-0.5">
                                <div class="pl-4 pr-4 py-4 text-gray-400 bg-gray-50 border-r border-gray-100 group-focus-within:text-blue-500 group-focus-within:bg-blue-50/30 transition-colors">
                                    <i class="fa-solid fa-shop text-lg"></i>
                                </div>
                                <input type="text" id="storeID_input_index" class="w-full py-4 px-4 bg-transparent border-none outline-none focus:ring-0 focus:border-none focus:outline-none ring-0 text-gray-700 placeholder-gray-400 font-medium appearance-none" placeholder="Search Restaurant..." autocomplete="off" required style="box-shadow:none !important; border:none !important; outline:none !important;">
                            </div>
                            
                            <div id="suggesstion-box-index" class="absolute z-50 w-full mt-1"></div>
                        </div>

                        <!-- Order ID -->
                        <div class="text-left group">
                            <label for="orderID" class="block mb-2 text-xs font-bold uppercase text-gray-500 tracking-wider ml-1">Order ID</label>
                             
                            <div class="flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-4 focus-within:ring-blue-100 focus-within:border-blue-500 hover:shadow-lg transition-all duration-300 transform group-hover:-translate-y-0.5">
                                <div class="pl-4 pr-5 py-4 text-gray-400 bg-gray-50 border-r border-gray-100 group-focus-within:text-blue-500 group-focus-within:bg-blue-50/30 transition-colors">
                                    <i class="fa-solid fa-receipt text-lg"></i>
                                </div>
                                <input type="number" name="orderID" id="orderID" class="w-full py-4 px-4 bg-transparent border-none outline-none focus:ring-0 focus:border-none focus:outline-none ring-0 text-gray-700 placeholder-gray-400 font-medium appearance-none" placeholder="e.g. 5" required style="box-shadow:none !important; border:none !important; outline:none !important;">
                            </div>
                        </div>
                        </div>

                        <button type="submit" class="w-full text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-xl text-sm px-5 py-3.5 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                            Track Order
                        </button>
                        
                    </form>
                </div>
            </div>
             <!-- Overlay -->
             <div class="absolute inset-0 bg-gray-900/60 pointer-events-none z-0"></div>
        </div>

        <!-- Store Section -->
        <div class="max-w-screen-xl mx-auto p-4 mt-8">
            <section id="store" class="mb-6">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">KHAR Store List</h2>
                <p class="text-gray-500 dark:text-gray-400">Select a store to view its menu or details.</p>
            </section>
    
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                             <th scope="col" class="px-6 py-3">
                                Store ID
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Store Name
                            </th>
                             <th scope="col" class="px-6 py-3">
                                About the Store
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Rating
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Operation Hours
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM kahoodtracker_store";
                        $result = mysqli_query($conn, $sql);
    
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $storeID = $row['storeID'];
                                $storeName = $row['storeName'];
                                $aboutStore = $row['aboutStore'];
                                $open_close = $row['open_close'];
                                $time_open = $row['time_open'];
                                $time_close = $row['time_close'];
    
                                // Calculate Ratings
                                $sql0 = "SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND NOT giveStar = '0'";
                                $result0 = $conn->query($sql0);
                                $totalOrder = mysqli_num_rows($result0);
    
                                $sql1 = "SELECT SUM(giveStar) AS total_stars FROM kahoodtracker_order WHERE storeID = '$storeID'";
                                $res1 = mysqli_query($conn, $sql1);
                                $avgStar = "N/A";
                                
                                if (mysqli_num_rows($res1) > 0) {
                                    while ($r = mysqli_fetch_assoc($res1)) {
                                        $total_star = $r['total_stars'];
                                        if ($total_star != "" && $totalOrder > 0) {
                                            $avgStar = round(($total_star / $totalOrder), 1);
                                        }
                                    }
                                }
                        ?>
                        <tr class="bg-white border-b hover:bg-gray-50">
                             <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                               #<?php echo $storeID; ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <a href="store_menu.php?storeID=<?php echo $storeID; ?>" class="text-blue-600 hover:underline">
                                    <?php echo $storeName; ?>
                                </a>
                                <br>
                                 <p class="text-xs text-gray-500 mt-1"><?php echo substr($aboutStore, 0, 50) . '...'; ?></p>
                            </td>
                             <td class="px-6 py-4">
                                <p class="truncate w-48 text-gray-500" title="<?php echo htmlspecialchars($aboutStore); ?>">
                                    <?php echo $aboutStore; ?>
                                </p>
                            </td>
                             <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-yellow-300 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                        <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z"/>
                                    </svg>
                                    <span class="font-bold text-gray-900"><?php echo $avgStar; ?></span>
                                    <span class="text-gray-500 ml-1"> (<?php echo $totalOrder; ?>)</span>
                                </div>
                            </td>
                             <td class="px-6 py-4">
                                <?php if($open_close == "Open"): ?>
                                    <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Open</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php echo $time_open . ' - ' . $time_close; ?>
                            </td>
                        </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <?php include 'core/footer.php'; ?>
</body>
</html>