<!DOCTYPE html>
<html lang="en">
<head>
  <title>KHAR Food Tracker • About</title>
  <?php include 'core/head.php'; ?>
  <?php include 'database/connect.php'; ?>
</head>

<body class="bg-gray-50">
    <?php include 'core/navbar.php'; ?>

    <main class="max-w-screen-xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        <div class="space-y-8">
            <!-- About Section -->
            <div class="bg-white border border-gray-200 rounded-lg shadow p-8">
                <h2 class="mb-4 text-3xl font-bold tracking-tight text-gray-900">About KHAR Cafe Tracker</h2>
                <p class="mb-6 font-normal text-gray-700">
                    The team has come to the conclusion that we all share the same issues that have been ongoing regarding our nearby cafe, KHAR Cafe. 
                    The team decided to try to investigate and solve issues at the KHAR Cafe and overall improve the experience not just for the team, but all students of UPSI.
                </p>
                
                <hr class="h-px my-8 bg-gray-200 border-0">
                
                <h4 class="mb-6 text-2xl font-bold text-gray-900">Problems Identified</h4>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-red-700">Unknown Order</h6>
                        <ul class="list-disc list-inside text-gray-700 space-y-1">
                            <li>Student does not hear their nickname being called.</li>
                            <li>Possibility that the students’ nicknames are the same.</li>
                            <li>This will be an issue if the paper is lost.</li>
                        </ul>
                    </div>
                    
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-red-700">Inconsistent Turns</h6>
                        <p class="text-gray-700">
                            Students are angered to see other students who order after you get their order complete first. This may be an issue on the store owner's side regarding their flawed order management.
                        </p>
                    </div>

                    <div class="bg-red-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-red-700">Slow Pace</h6>
                        <p class="text-gray-700">
                            Students have to wait for a long time to get their order (Average 15-20 min).
                        </p>
                    </div>

                     <div class="bg-red-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-red-700">No Store Insight / Reviews</h6>
                        <p class="text-gray-700">
                            Students do not know if the shop is currently open or closed without going there. They also can't see basic menu items or prices.
                        </p>
                    </div>
                </div>

                <hr class="h-px my-8 bg-gray-200 border-0">

                <h4 class="mb-6 text-2xl font-bold text-gray-900">Our Objectives</h4>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-green-700">Digital Order System</h6>
                        <p class="text-gray-700">
                            To create a systematic order system to organize incoming food orders.
                        </p>
                    </div>

                    <div class="bg-green-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-green-700">Unique Identification</h6>
                        <p class="text-gray-700">
                            To create a unique ID for every order for easier tracking.
                        </p>
                    </div>

                    <div class="bg-green-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-green-700">Order Status Notifications</h6>
                        <p class="text-gray-700">
                           To implement a status update system (Ordered -> Done) viewable by students.
                        </p>
                    </div>

                    <div class="bg-green-50 p-6 rounded-lg">
                        <h6 class="mb-2 text-xl font-bold text-green-700">Rating System</h6>
                        <p class="text-gray-700">
                            To implement a rating system for students to give feedback.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'core/footer.php'; ?>
</body>
</html>
