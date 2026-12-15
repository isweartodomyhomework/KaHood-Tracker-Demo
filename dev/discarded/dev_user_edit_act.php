<?php
session_start();
include '../database/connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$userID = $_GET['ref'];
$userName = $_POST['userName'];
$password = $_POST['password'];

if (isset($_POST['update'])) {
    
    // Simple update
    $sql = "UPDATE kahoodtracker_cashier SET userName='$userName', password='$password' WHERE userID='$userID'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['toast_msg'] = "User details updated successfully.";
        $_SESSION['toast_type'] = "success";
        header("Location: dev_users.php");
    } else {
        $error = $conn->error;
        $_SESSION['toast_msg'] = "Failed to update user: " . $error;
        $_SESSION['toast_type'] = "error";
        header("Location: dev_user_edit.php?ref=$userID");
    }
} else {
    header("Location: dev_users.php");
}
?>
