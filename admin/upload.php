<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Upload Status</title>
    <?php include 'admin_core/admin_head.php'; 
    include("../database/connect.php");
    include("../admin/validation.php");
    ?>
</head>
<body class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php include 'admin_core/admin_navbar.php'; ?>

        <div class="mt-8 max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-md overflow-hidden p-8 text-center">
                <?php
                $statusMsg = '';
                $storeID = $_POST['storeID'];
                $targetDir = "images/";
                $fileName = basename($_FILES["file"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                if (isset($_POST["submit"]) && !empty($_FILES["file"]["name"])) {
                    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf', 'webp');
                    if (in_array($fileType, $allowTypes)) {
                        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
                            $insert = $conn->query("UPDATE `kahoodtracker_store` SET `image_name`='$fileName' WHERE storeID = $storeID ");
                            if ($insert) {
                                $statusMsg = "The file " . $fileName . " has been uploaded successfully.";
                                $statusClass = "text-green-600";
                                $icon = "fa-check-circle";
                            } else {
                                $statusMsg = "File upload failed, please try again.";
                                $statusClass = "text-red-600";
                                $icon = "fa-times-circle";
                            }
                        } else {
                            $statusMsg = "Sorry, there was an error uploading your file.";
                            $statusClass = "text-red-600";
                            $icon = "fa-times-circle";
                        }
                    } else {
                        $statusMsg = 'Sorry, only JPG, JPEG, PNG, GIF, WEBP & PDF files are allowed to upload.';
                        $statusClass = "text-red-600";
                        $icon = "fa-times-circle";
                    }
                } else {
                    $statusMsg = 'Please select a file to upload.';
                    $statusClass = "text-yellow-600";
                    $icon = "fa-exclamation-circle";
                }
                ?>

                <div class="mb-6">
                    <i class="fa-solid <?php echo $icon; ?> text-6xl <?php echo $statusClass; ?>"></i>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Upload Status</h2>
                <p class="text-lg <?php echo $statusClass; ?> mb-6"><?php echo $statusMsg; ?></p>

                <div class="bg-gray-50 rounded p-4 mb-6 text-left text-sm text-gray-500 font-mono">
                    <p>File Name: <?php echo $fileName; ?></p>
                    <p>File Type: <?php echo $fileType; ?></p>
                    <p>Target Path: <?php echo $targetFilePath; ?></p>
                </div>

                <a href="profile.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Back to Profile
                </a>
            </div>
        </div>
    </div>
    
    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>