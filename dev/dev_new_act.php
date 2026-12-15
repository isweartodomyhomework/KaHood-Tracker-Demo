<?php
session_start();
include '../database/connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    // Escape inputs for security
    $storeID = mysqli_real_escape_string($conn, $_POST['storeID']);
    $storeName = mysqli_real_escape_string($conn, $_POST['storeName']);
    $userName = mysqli_real_escape_string($conn, $_POST['userName']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $aboutStore = mysqli_real_escape_string($conn, $_POST['aboutStore']);

    // Default values
    $open_close = "Closed";
    $time_open = "08:00";
    $time_close = "22:00";
    $image_name = "default.jpg"; // Should ideally be handled by an upload if exists

    // Disable FK checks due to circular dependency
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

    // 1. Insert into Store
    $sql_store = "INSERT INTO kahoodtracker_store (storeID, storeName, aboutStore, open_close, time_open, time_close, image_name) 
                  VALUES ('$storeID', '$storeName', '$aboutStore', '$open_close', '$time_open', '$time_close', '$image_name')";

    if (mysqli_query($conn, $sql_store)) {
        
        // 2. Insert into Cashier
        $sql_cashier = "INSERT INTO kahoodtracker_cashier (storeID, userName, password) 
                        VALUES ('$storeID', '$userName', '$password')";

        if (mysqli_query($conn, $sql_cashier)) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
            
            $_SESSION['toast_msg'] = "Store '$storeName' and cashier account created successfully!";
            $_SESSION['toast_type'] = "success";
            header("Location: dev_store.php");
            exit();
        } else {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
            
            // Rollback store if cashier fails? (Not implementing full rollback here but notifying user)
            $error = mysqli_error($conn);
            $_SESSION['toast_msg'] = "Store created but Cashier failed: $error";
            $_SESSION['toast_type'] = "error";
            header("Location: dev_store.php"); 
            // Or delete the store row to keep clean state
        }
    } else {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
        $error = mysqli_error($conn);
        // Check for duplicate entry on storeID
        if (strpos($error, 'Duplicate entry') !== false) {
             $_SESSION['toast_msg'] = "Error: Store ID $storeID already exists!";
        } else {
             $_SESSION['toast_msg'] = "Error Creating Store: $error";
        }
        $_SESSION['toast_type'] = "error";
        header("Location: dev_new.php"); // Redirect back to form on error
        exit();
    }
} else {
    header("Location: dev_store.php");
}
?>
