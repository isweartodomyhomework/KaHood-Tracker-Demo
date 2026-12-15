<?php
// Toast Notification Logic
$toastMsg = '';
$toastType = 'info';
$showToast = false;

if (isset($_SESSION['toast_msg'])) {
    $toastMsg = $_SESSION['toast_msg'];
    $toastType = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'info';
    $showToast = true;
    unset($_SESSION['toast_msg']);
    unset($_SESSION['toast_type']);
} elseif (isset($_SESSION['order'])) {
    // Legacy support: extract text from HTML or just show it
    $toastMsg = strip_tags($_SESSION['order']); // Simple strip items for cleaner toast
    $toastType = (strpos($_SESSION['order'], 'bg-red') !== false || strpos($_SESSION['order'], 'error') !== false) ? 'error' : 'success';
    $showToast = true;
    unset($_SESSION['order']);
}
?>

<?php if ($showToast): ?>
<div id="toast-notification" class="fixed top-5 right-5 z-50 transform transition-all duration-300 translate-y-0 opacity-100" role="alert">
    <div class="flex items-center w-full max-w-xs p-4 space-x-4 text-gray-500 bg-white divide-x divide-gray-200 rounded-lg shadow-lg dark:text-gray-400 dark:divide-gray-700 space-x dark:bg-gray-800 border-l-4 <?php echo ($toastType == 'error') ? 'border-red-500' : 'border-green-500'; ?>">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 <?php echo ($toastType == 'error') ? 'text-red-500 bg-red-100' : 'text-green-500 bg-green-100'; ?> rounded-lg">
            <i class="fa-solid <?php echo ($toastType == 'error') ? 'fa-exclamation' : 'fa-check'; ?>"></i>
        </div>
        <div class="pl-4 text-sm font-normal text-gray-800"><?php echo $toastMsg; ?></div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700" onclick="document.getElementById('toast-notification').style.display='none'">
            <span class="sr-only">Close</span>
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
<script>
    // Auto dismiss after 4 seconds
    setTimeout(function() {
        var toast = document.getElementById('toast-notification');
        if(toast) {
            toast.style.opacity = '0';
            setTimeout(function() { toast.style.display = 'none'; }, 300);
        }
    }, 4000);
</script>
<?php endif; ?>

<?php
// Retrieve fresh store info for the footer to ensure accuracy

if(isset($_SESSION['userName'])) {
    $userName = $_SESSION['userName'];
    $storeID = "N/A";
    $storeName = "N/A";

    // Get Store ID
    $sql_footer_user = "SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName' LIMIT 1";
    $result_footer_user = mysqli_query($conn, $sql_footer_user);
    if($result_footer_user && mysqli_num_rows($result_footer_user) > 0){
        $row_footer_user = mysqli_fetch_assoc($result_footer_user);
        $storeID = $row_footer_user['storeID'];

        // Get Store Name
        $sql_footer_store = "SELECT storeName FROM kahoodtracker_store WHERE storeID = '$storeID' LIMIT 1";
        $result_footer_store = mysqli_query($conn, $sql_footer_store);
        if($result_footer_store && mysqli_num_rows($result_footer_store) > 0){
            $row_footer_store = mysqli_fetch_assoc($result_footer_store);
            $storeName = $row_footer_store['storeName'];
        }
    }
}
?>

<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center bg-gray-50 rounded-lg p-4">
            <div class="mb-4 md:mb-0 text-center md:text-left">
                <p class="text-sm text-gray-500">Logged in as</p>
                <p class="text-lg font-bold text-gray-900">
                    <i class="fa-solid fa-user-circle mr-2 text-blue-600"></i> <?php echo isset($userName) ? $userName : 'Guest'; ?>
                </p>
            </div>
            
            <?php if(isset($storeName) && $storeName != "N/A"): ?>
            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm text-gray-500">Managing Store</p>
                    <p class="font-medium text-gray-900"><?php echo $storeName; ?></p>
                </div>
                <div class="bg-blue-100 p-2 rounded-full">
                    <span class="text-blue-800 font-bold text-sm px-2">ID: <?php echo $storeID; ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="mt-4 text-center text-xs text-gray-400">
            &copy; <?php echo date("Y"); ?> KHAR Food Tracker Admin Panel.
        </div>
    </div>
</footer>