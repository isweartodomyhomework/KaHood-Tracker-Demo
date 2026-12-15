<?php
  include("../database/connect.php");
  include("dev_validation.php");

  $id = $_GET['ref'];
  $storeName = $_POST['storeName'];
  $aboutStore = $_POST['aboutStore'];

  $time_open = $_POST['time_open'];
  $time_close = $_POST['time_close'];
  $open_close = $_POST['open_close'];
  
  $userName = isset($_POST['userName']) ? $_POST['userName'] : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';

  // Update Store
  $sql = "UPDATE kahoodtracker_store SET 
  storeName='$storeName', 
  aboutStore='$aboutStore',
  time_open='$time_open',
  time_close='$time_close',
  open_close='$open_close' WHERE storeID='$id'";

  if ($conn->query($sql) === TRUE) {
      // Update Cashier credentials
      if(!empty($userName) && !empty($password)) {
          $sql_cashier = "UPDATE kahoodtracker_cashier SET userName='$userName', password='$password' WHERE storeID='$id'";
          $conn->query($sql_cashier);
      }
    $_SESSION['toast_msg'] = "Store details updated successfully.";
    $_SESSION['toast_type'] = "success";
    header("location:dev_store.php");
  } 
  else {
    $error = $conn->error;
    $_SESSION['toast_msg'] = "Failed to update: " . $error;
    $_SESSION['toast_type'] = "error";
    header("location:dev_store_update.php?ref=" . $id);
  }
  $conn->close();
?>