<?php
session_start();

if (!isset($_POST['index']) || !isset($_POST['qty'])) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

$index = (int)$_POST['index'];
$qty = (int)$_POST['qty'];

if (!isset($_SESSION['cart'][$index])) {
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit();
}

if ($qty < 1) {
    // Optional: remove item if qty <= 0? Or just min 1.
    // Let's enforce min 1. To remove, use remove button.
    $qty = 1;
}

$_SESSION['cart'][$index]['qty'] = $qty;

// Recalculate totals
$itemTotal = $_SESSION['cart'][$index]['price'] * $qty;
$grandTotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $grandTotal += $item['price'] * $item['qty'];
}

echo json_encode([
    'success' => true, 
    'itemTotal' => number_format($itemTotal, 2),
    'grandTotal' => number_format($grandTotal, 2)
]);
?>
