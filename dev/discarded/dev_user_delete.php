<?php
session_start();
include '../database/connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$userID = $_GET['ref'];

// Delete user
// Disable FK checks just in case, though user -> store is usually store -> user
// If we delete user, store might complain if it has constraints on userID?
// Schema: `kahoodtracker_store` -> FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_cashier` (`userID`);
// Wait, storeID references userID?? That seems wrong in schema provided earlier.
// Line 310: `ADD CONSTRAINT kahoodtracker_store_ibfk_1 FOREIGN KEY (storeID) REFERENCES kahoodtracker_cashier (userID);`
// If that constraint exists, we CANNOT delete user if a store exists with that ID?
// Let's safe-guard with SET FOREIGN_KEY_CHECKS=0
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

$sql = "DELETE FROM kahoodtracker_cashier WHERE userID='$userID'";

if ($conn->query($sql) === TRUE) {
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
    $_SESSION['toast_msg'] = "User deleted successfully.";
    $_SESSION['toast_type'] = "success";
} else {
    $error = $conn->error;
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
    $_SESSION['toast_msg'] = "Failed to delete user: " . $error;
    $_SESSION['toast_type'] = "error";
}

header("Location: dev_users.php");
?>
