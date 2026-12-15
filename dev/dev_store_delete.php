<?php
  include("../database/connect.php");
  include("dev_validation.php");

  $id = $_GET['ref'];

  //$sql = "ALTER tracker TABLE `kahoodtracker_food` ADD CONSTRAINT `kahoodtracker_food_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_food` (`storeID`)";
  // https://stackoverflow.com/questions/1905470/cannot-delete-or-update-a-parent-row-a-foreign-key-constraint-fails

  // Disable FK checks
  mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

  // Logic to delete store
  // Note: Using storeID as passed reference is likely storeID
  $sql = "DELETE FROM kahoodtracker_store WHERE storeID='$id'";

  if ($conn->query($sql) === TRUE)
  {
      // Also delete associated cashier manually since we disabled FK checks (and cascade won't run)
      $conn->query("DELETE FROM kahoodtracker_cashier WHERE storeID='$id'");
      
      mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

      $_SESSION['toast_msg'] = "The Store was successfully deleted.";
      $_SESSION['toast_type'] = "success";
      header('location:dev_store.php');
  }
  else
  {
      $err = $conn->error;
      mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

      $_SESSION['toast_msg'] = "Error deleting store: " . $err;
      $_SESSION['toast_type'] = "error";
      header('location:dev_store.php');
  }

  $conn->close();
?>