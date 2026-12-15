<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • Search Order</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php';?>
  
  <!-- FOR AUTOFILL (Retaining functionality even if style changed, optional to keep) -->
  <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
  <script>
  $(document).ready(function() {
      // Styling the autofill dropdown is tricky with standard old JS. 
      // We will assume the php endpoint returns <li> elements. 
      // We can style #suggesstion-box ul li in <style> block or inline.
      $("#storeID_input").keyup(function() {
          $.ajax({
              type: "POST",
              url: "insert_autofill.php",
              data: 'keyword=' + $(this).val(),
              beforeSend: function() {
                  // Loader styling could be improved
                  // $("#storeID_input").css("background", "#FFF url(LoaderIcon.gif) no-repeat 165px");
              },
              success: function(data) {
                  $("#suggesstion-box").show();
                  $("#suggesstion-box").html(data);
                  // Apply Tailwind classes to results dynamically could be done here if needed
              }
          });
      });
  });
  function selectCountry(name, id) {
      $("#storeID_input").val(name);
      $("#storeID_hidden").val(id);
      $("#suggesstion-box").hide();
  }
  </script>
  <style>
      #suggesstion-box ul {
          background-color: white;
          border: 1px solid #e5e7eb;
          list-style: none;
          padding: 0;
          margin: 0;
          border-radius: 0.5rem;
          box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
          max-height: 200px;
          overflow-y: auto;
      }
      #suggesstion-box ul li {
          padding: 0.5rem 1rem;
          cursor: pointer;
          border-bottom: 1px solid #f3f4f6;
      }
      #suggesstion-box ul li:last-child {
          border-bottom: none;
      }
      #suggesstion-box ul li:hover {
          background-color: #f3f4f6;
      }
  </style>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen"> 
    
    <?php include 'core/navbar.php'; ?>

    <main class="flex-grow w-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        
        <div class="max-w-md w-full space-y-8 bg-white/95 backdrop-blur-md p-8 rounded-2xl shadow-2xl border border-white/20 transition-all hover:shadow-blue-500/20">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Track your Order
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Enter the store name and your order id
                </p>
                <?php 
                    if(isset($_SESSION['insert']))
                    {
                        echo '<div class="mt-4 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">' . $_SESSION['insert'] . '</div>';
                        unset($_SESSION['insert']);
                    }

                    if(isset($_SESSION['no-insert-message']))
                    {
                         echo '<div class="mt-4 p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">' . $_SESSION['no-insert-message'] . '</div>';
                        unset($_SESSION['no-insert-message']);
                    }
                ?>
            </div>

            <form class="mt-8 space-y-6" action="tracking.php" method="GET">
                <input type="hidden" name="remember" value="true">
                
                <div class="space-y-5">
                     <!-- Store ID / Name Field -->
                    <div class="relative text-left group">
                        <label for="storeID_input" class="block mb-2 text-xs font-bold uppercase text-gray-500 tracking-wider ml-1">Store Name</label>
                        <input type="hidden" name="storeID" id="storeID_hidden" required>
                        
                        <div class="flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-4 focus-within:ring-blue-100 focus-within:border-blue-500 hover:shadow-lg transition-all duration-300 transform group-hover:-translate-y-0.5">
                            <div class="pl-4 pr-4 py-4 text-gray-400 bg-gray-50 border-r border-gray-100 group-focus-within:text-blue-500 group-focus-within:bg-blue-50/30 transition-colors">
                                <i class="fa-solid fa-shop text-lg"></i>
                            </div>
                            <input id="storeID_input" type="text" autocomplete="off" required class="w-full py-4 px-4 bg-transparent border-none outline-none focus:ring-0 focus:border-none focus:outline-none ring-0 text-gray-700 placeholder-gray-400 font-medium appearance-none" placeholder="Search Restaurant (e.g. Abuya)" style="box-shadow:none !important; border:none !important; outline:none !important;">
                        </div>
                        <div id="suggesstion-box" class="absolute z-50 w-full mt-1"></div>
                    </div>
                    
                    <!-- Order ID Field -->
                    <div class="text-left group">
                        <label for="orderID" class="block mb-2 text-xs font-bold uppercase text-gray-500 tracking-wider ml-1">Order ID</label>
                        
                         <div class="flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden focus-within:ring-4 focus-within:ring-blue-100 focus-within:border-blue-500 hover:shadow-lg transition-all duration-300 transform group-hover:-translate-y-0.5">
                            <div class="pl-4 pr-5 py-4 text-gray-400 bg-gray-50 border-r border-gray-100 group-focus-within:text-blue-500 group-focus-within:bg-blue-50/30 transition-colors">
                                <i class="fa-solid fa-receipt text-lg"></i>
                            </div>
                            <input id="orderID" name="orderID" type="number" required class="w-full py-4 px-4 bg-transparent border-none outline-none focus:ring-0 focus:border-none focus:outline-none ring-0 text-gray-700 placeholder-gray-400 font-medium appearance-none" placeholder="Order ID (e.g. 5)" style="box-shadow:none !important; border:none !important; outline:none !important;">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-xl text-sm px-5 py-3.5 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        Track Order
                    </button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'core/footer.php'; ?>
</body>
</html>