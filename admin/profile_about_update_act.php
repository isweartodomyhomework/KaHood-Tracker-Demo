<?php
  include("../database/connect.php");
  include("../admin/validation.php");

  $id = $_GET['ref'];
  $storeName = $_POST['storeName'];
  $aboutStore = $_POST['aboutStore'];

  $time_open = $_POST['time_open'];
  $time_close = $_POST['time_close'];
  $open_close = $_POST['open_close'];

  $sql = "SELECT * FROM kahoodtracker_store where storeID='$id'";
  $result = $conn->query($sql);
  $sql = "UPDATE kahoodtracker_store SET 
  storeName='$storeName', 
  aboutStore='$aboutStore',
  time_open='$time_open',
  time_close='$time_close',
  open_close='$open_close' WHERE storeID='$id'";

  if ($conn->query($sql) === TRUE) {
    $_SESSION['order'] = " 
    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
      <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
          <i class='fa-solid fa-times'></i>
      </span> 
      <i class='fa-solid fa-check mr-2'></i> Store details were successfully updated.
    </div>";

    header("location:profile.php?ref&Record updated successfully");
  } 
  else {
    $_SESSION['order'] = " 
    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
      <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
           <i class='fa-solid fa-times'></i>
      </span> 
      <strong>Error :</strong> Fail to update Store details.
    </div>";

    $error = $conn->error;
    header("location:profile_about_update.php?Error updating record");
    }
  $conn->close();
?>