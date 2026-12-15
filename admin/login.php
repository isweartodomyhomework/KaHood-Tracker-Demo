
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Tracker • Login</title>
  <?php include 'admin_core/admin_head.php';?>
  <?php   include("../database/connect.php"); ?>
</head>

<body>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Admin Login
            </h2>
             <p class="mt-2 text-center text-sm text-gray-600">
                Sign in to manage your store
             </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <form class="space-y-6" action="login_act.php" method="post">
                    
                    <?php 
                        if(isset($_SESSION['login'])) {
                            echo '<div class="p-4 rounded-md bg-red-50 text-red-700 text-sm">' . $_SESSION['login'] . '</div>';
                            unset($_SESSION['login']);
                        }
                        if(isset($_SESSION['no-login-message'])) {
                             echo '<div class="p-4 rounded-md bg-red-50 text-red-700 text-sm">' . $_SESSION['no-login-message'] . '</div>';
                             unset($_SESSION['no-login-message']);
                        }
                    ?>
                    
                    <div>
                        <label for="userName" class="block text-sm font-medium text-gray-700"> Email address </label>
                        <div class="mt-1">
                            <input id="userName" name="userName" type="email" autocomplete="email" required placeholder="example@gmail.com" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700"> Password </label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password" required minlength="3" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <button type="submit" name="submit" id="login" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Log in
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include '../core/footer.php'; ?>
</body>
</html>