<?php
// Toast Notification Logic (Minimal for Dev)
$toastMsg = '';
$toastType = 'info';
$showToast = false;

if (isset($_SESSION['toast_msg'])) {
    $toastMsg = $_SESSION['toast_msg'];
    $toastType = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'info';
    $showToast = true;
    unset($_SESSION['toast_msg']);
    unset($_SESSION['toast_type']);
} elseif (isset($_SESSION['store'])) { // Legacy session for store feedback
    $toastMsg = strip_tags($_SESSION['store']); 
    $toastType = 'info';
    $showToast = true;
    unset($_SESSION['store']);
}
?>

<?php if ($showToast): ?>
<div id="toast-notification" class="fixed top-5 right-5 z-50 transform transition-all duration-300 translate-y-0 opacity-100" role="alert">
    <div class="flex items-center w-full max-w-xs p-4 space-x-4 text-gray-500 bg-white divide-x divide-gray-200 rounded-lg shadow-lg dark:text-gray-400 dark:divide-gray-700 space-x dark:bg-gray-800 border-l-4 <?php echo ($toastType == 'error') ? 'border-red-500' : 'border-blue-500'; ?>">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 <?php echo ($toastType == 'error') ? 'text-red-500 bg-red-100' : 'text-blue-500 bg-blue-100'; ?> rounded-lg">
            <i class="fa-solid <?php echo ($toastType == 'error') ? 'fa-exclamation' : 'fa-info'; ?>"></i>
        </div>
        <div class="pl-4 text-sm font-normal text-gray-800"><?php echo $toastMsg; ?></div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700" onclick="document.getElementById('toast-notification').style.display='none'">
            <span class="sr-only">Close</span>
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
<script>
    setTimeout(function() {
        var toast = document.getElementById('toast-notification');
        if(toast) {
            toast.style.opacity = '0';
            setTimeout(function() { toast.style.display = 'none'; }, 300);
        }
    }, 4000);
</script>
<?php endif; ?>

<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center bg-gray-50 rounded-lg p-4">
            <div class="mb-4 md:mb-0 text-center md:text-left">
                <p class="text-sm text-gray-500">Logged in as</p>
                <p class="text-lg font-bold text-gray-900">
                    <i class="fa-solid fa-code mr-2 text-blue-600"></i> <?php echo isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Developer'; ?>
                </p>
            </div>
            
            <div class="text-right hidden md:block">
                <p class="text-sm text-gray-500">System Status</p>
                <p class="font-medium text-green-600"><i class="fa-solid fa-circle text-xs"></i> Active</p>
            </div>
        </div>
        <div class="mt-4 text-center text-xs text-gray-400">
            &copy; <?php echo date("Y"); ?> KHAR Food Tracker Developer Panel.
        </div>
    </div>
</footer>