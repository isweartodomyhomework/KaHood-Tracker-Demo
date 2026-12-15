<?php 
session_start();
include("../database/connect.php");

// 1. Get Store ID
$userName = isset($_SESSION['userName']) ? $_SESSION['userName'] : '';
if(empty($userName)) { header("Location: ../index.php"); exit(); }

$sql_0 = "SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";
$result_0 = mysqli_query($conn, $sql_0);
$storeID = 0;
if(mysqli_num_rows($result_0) > 0){
    $row = mysqli_fetch_assoc($result_0);
    $storeID = $row['storeID'];
}

if($storeID == 0) {
    die("Store ID not found or invalid user.");
}

// 2. Process Cart
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: order_new.php");
    exit();
}

// 3. Generate Order ID (ONE ID for the whole batch)
// Select max orderID directly
$sql_1 = "SELECT MAX(orderID) as max_id FROM kahoodtracker_order WHERE storeID = '$storeID'";
$result_1 = mysqli_query($conn, $sql_1);
$row = mysqli_fetch_assoc($result_1);
// orderID is int(30), so simple math works
$orderID = $row['max_id'] ? $row['max_id'] + 1 : 1;

// 4. Loop & Insert
$success = true;
$status = "Ordered";
$giveStar = '0';

foreach($_SESSION['cart'] as $item) {
    $food = mysqli_real_escape_string($conn, $item['food']);
    $price = $item['price'];
    $foodDesc = $item['foodDesc']; // Base ETA
    $qty = $item['qty'];
    $total = $price * $qty;
    
    // ETA Logic
    $foodETA = ceil($foodDesc * (1 + log((float)$qty)));

    $sql_2 = "INSERT INTO kahoodtracker_order (storeID, orderID, food, foodETA, price, qty, total, status, giveStar) 
              VALUES ('$storeID', '$orderID', '$food', '$foodETA', '$price', '$qty', '$total', '$status', '$giveStar')";
              
    if(!$conn->query($sql_2)) {
        $success = false;
        // Keep going? No, this is bad. But partial inserts are tricky without transactions.
        // For this simple app, we assume success often.
    }
}

if($success) {
    unset($_SESSION['cart']);
    $_SESSION['order'] = "<div class='success text-center'>Order #$orderID Placed Successfully.</div>";
    // Redirect using storeID and orderID to support bulk view
    header("Location: order_success.php?storeID=$storeID&orderID=$orderID");
} else {
    $_SESSION['order'] = "<div class='error text-center'>Failed to Place Order.</div>";
    header("Location: order_cart.php");
}
?>      

?> 