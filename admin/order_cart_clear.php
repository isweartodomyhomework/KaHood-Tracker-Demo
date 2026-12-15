<?php
session_start();
unset($_SESSION['cart']);
header("Location: order_cart.php");
?>
