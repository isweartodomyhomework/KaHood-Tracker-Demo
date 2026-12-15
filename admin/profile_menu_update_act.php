<?php
  include("../database/connect.php");
  include("../admin/validation.php");

  $id = $_GET['ref'];
  //$storeID = $_POST['storeID'];
  
  $food = $_POST['food'];
  $foodDesc = $_POST['foodDesc'];
  $price = $_POST['price'];

  $sql = "SELECT * FROM kahoodtracker_food where id='$id'";
  $res = $conn->query($sql);

  $sql = "UPDATE kahoodtracker_food SET  
    food = '$food',
    foodDesc ='$foodDesc',
    price ='$price' WHERE id ='$id'";
  // ! gentle reminder that '' is very sensative, without it, you cant put varchar

  //Check whether the query executed successfully or not
  if($conn->query($sql))
  {
      //Query Executed and Order Saved
      $_SESSION['order'] = " 
      <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
             <i class='fa-solid fa-times'></i>
        </span> 
        <i class='fa-solid fa-check mr-2'></i> Food was successfully updated.
      </div>";
      header('location:profile_menu.php?Success!');
  }
  else
  {
      //Failed to Save Order

      $_SESSION['order'] = " 
      <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
             <i class='fa-solid fa-times'></i>
        </span> 
        <strong>Error :</strong> Fail to Add Food.
      </div>";
      header('location:profile_menu.php?Error');

  }
  $conn->close();
?>