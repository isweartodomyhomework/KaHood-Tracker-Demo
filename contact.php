<!DOCTYPE html>
<html lang="en">
<head>
<title>KHAR Food Tracker • Contact</title>
<?php include 'core/head.php'; ?>
<?php include 'database/connect.php';?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'core/navbar.php'; ?>

    <main class="flex-grow max-w-screen-xl mx-auto py-12 px-4 sm:px-6 lg:px-8 w-full">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">Contact Us</h1>
            <p class="max-w-xl mt-5 mx-auto text-xl text-gray-500">Get in touch with our team for support or inquiries.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Contact Card 1 -->
            <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-xl transition-shadow duration-300">
                <div class="px-4 py-5 sm:p-6 text-center">
                    <div class="text-6xl mb-4">💾</div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">NAUFAL HAFIZ</h3>
                    <div class="mt-4 text-sm text-gray-500 space-y-2">
                        <p><i class="fa-solid fa-phone mr-2"></i> +60137785600</p>
                        <p><i class="fa-solid fa-envelope mr-2"></i> e028589@siswa.upsi.edu.my</p>
                        <p><i class="fa-solid fa-clock mr-2"></i> 9 pm - 12 am</p>
                    </div>
                </div>
            </div>

            <!-- Contact Card 2 -->
            <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-xl transition-shadow duration-300">
                <div class="px-4 py-5 sm:p-6 text-center">
                    <div class="text-6xl mb-4">💿</div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">TAUFIQ</h3>
                     <div class="mt-4 text-sm text-gray-500 space-y-2">
                        <p><i class="fa-solid fa-phone mr-2"></i> +60149832055</p>
                        <p><i class="fa-solid fa-envelope mr-2"></i> e029164@siswa.upsi.edu.my</p>
                        <p><i class="fa-solid fa-clock mr-2"></i> 11 am - 6 pm</p>
                    </div>
                </div>
            </div>

            <!-- Contact Card 3 -->
            <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-xl transition-shadow duration-300">
                <div class="px-4 py-5 sm:p-6 text-center">
                    <div class="text-6xl mb-4">💿</div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">HAYA</h3>
                     <div class="mt-4 text-sm text-gray-500 space-y-2">
                        <p><i class="fa-solid fa-phone mr-2"></i> +60164368372</p>
                        <p><i class="fa-solid fa-envelope mr-2"></i> e029166@siswa.upsi.edu.my</p>
                        <p><i class="fa-solid fa-clock mr-2"></i> 11 pm - 3 am</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'core/footer.php'; ?>
</body>
</html>