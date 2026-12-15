<?php
session_start();
if(isset($_GET['index']) && isset($_SESSION['cart'])) {
    $index = $_GET['index'];
    if(isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        // Re-index array to prevent holes
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}
header("Location: order_cart.php");
?>
