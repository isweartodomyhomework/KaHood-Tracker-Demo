
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'dev_core/dev_head.php';?>
  <?php   include("../database/connect.php"); ?>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen">
  
  <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
      <div class="text-center mb-8">
          <h1 class="text-3xl font-extrabold text-blue-600">Admin Panel</h1>
          <p class="text-gray-500 mt-2">Sign in to manage your stores</p>
      </div>

      <?php 
        if(isset($_SESSION['toast_msg'])) {
            $type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'info';
            $color = ($type == 'error') ? 'red' : 'green';
            echo '<div class="mb-4 p-4 text-sm text-'.$color.'-800 rounded-lg bg-'.$color.'-50 border border-'.$color.'-100" role="alert">'. $_SESSION['toast_msg'] .'</div>';
            unset($_SESSION['toast_msg']);
            unset($_SESSION['toast_type']);
        }
        // Legacy support 
        if(isset($_SESSION['login'])) {
             echo '<div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100" role="alert">'. strip_tags($_SESSION['login']) .'</div>';
             unset($_SESSION['login']);
        }
      ?>

      <form action="login_act.php" method="post" class="space-y-6">
          <div>
              <label for="admin" class="block mb-2 text-sm font-medium text-gray-900">Username</label>
              <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                     <i class="fa-solid fa-user text-gray-400"></i>
                  </div>
                  <input type="text" name="admin" id="admin" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5" placeholder="admin" required>
              </div>
          </div>

          <div>
              <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
              <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                     <i class="fa-solid fa-lock text-gray-400"></i>
                  </div>
                  <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5" placeholder="••••••••" required>
              </div>
          </div>

          <button type="submit" name="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-lg transition-transform active:scale-95">
              Sign In
          </button>
      </form>
      
      <div class="mt-6 text-center">
          <a href="../index.php" class="text-sm text-gray-400 hover:text-gray-600 hover:underline">← Back to Tracker</a>
      </div>
  </div>

</body>
</html>