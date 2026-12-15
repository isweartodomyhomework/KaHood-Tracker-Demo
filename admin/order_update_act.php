<?php
  include("../database/connect.php");

  $id = $_GET['ref'];
  $status = $_POST['status'];

  $sql = "SELECT * FROM kahoodtracker_store where storeID='$id'";
  $result = $conn->query($sql);
  $sql = "UPDATE kahoodtracker_order SET status='$status' WHERE id='$id'";

  if ($conn->query($sql) === TRUE) {
    $_SESSION['order'] = " 
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
      <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
          <i class='fa-solid fa-times'></i>
      </span> 
      <i class='fa-solid fa-check mr-2'></i> Order was successfully updated.
    </div>";
    header("location:order_tracker.php?ref=$id&message=Record_updated_successfully");
  } 
  else {
    $error = $conn->error;
    $_SESSION['order'] = " 
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
      <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
           <i class='fa-solid fa-times'></i>
      </span> 
      <strong>Oh no :</strong> Fail to update order.
    </div>";
    header("location:order_update.php?ref=$id&message=Error_updating_record");
    }
  $conn->close();
?>