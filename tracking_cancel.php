<?php
include("database/connect.php");

if(isset($_GET['ref'])) {
    $id = $_GET['ref'];
    
    // Security check: Ensure order exists and is currently 'Ordered' before cancelling
    // This prevents cancelling already Done or Cancelled orders via URL manipulation
    $checkSql = "SELECT status FROM kahoodtracker_order WHERE id = '$id'";
    $checkResult = $conn->query($checkSql);
    
    if($checkResult && $checkResult->num_rows > 0) {
        $row = $checkResult->fetch_assoc();
        if($row['status'] == 'Ordered') {
            $sql = "UPDATE kahoodtracker_order SET status = 'Cancelled' WHERE id = '$id'";
            if ($conn->query($sql) === TRUE) {
                $_SESSION['tracking'] = "Order cancelled successfully.";
            } else {
                $_SESSION['tracking'] = "Error cancelling order.";
            }
        } else {
             $_SESSION['tracking'] = "Cannot cancel order. It may be completed or already cancelled.";
        }
    }
}

header("location:tracking.php?ref=$id");
$conn->close();
?>
