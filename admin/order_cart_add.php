<?php
header('Content-Type: application/json');
// session_start(); // Config: Included in connect.php
include '../database/connect.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : null;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid Food ID']);
    exit();
}

// Fetch Food Details
$sql = "SELECT * FROM kahoodtracker_food WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    $item = [
        'id' => $row['id'],
        'food' => $row['food'],
        'price' => $row['price'],
        'foodDesc' => $row['foodDesc'], // This is ETA usually
        'qty' => $qty
    ];

    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if item already exists in cart, update qty
    $found = false;
    foreach ($_SESSION['cart'] as &$cartItem) {
        if ($cartItem['id'] == $id) {
            $cartItem['qty'] += $qty;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = $item;
    }

    $cartCount = 0;
    foreach($_SESSION['cart'] as $c) { $cartCount += $c['qty']; }

    echo json_encode(['success' => true, 'message' => 'Added to cart', 'cartCount' => $cartCount]);
} else {
    echo json_encode(['success' => false, 'message' => 'Food not found']);
}

