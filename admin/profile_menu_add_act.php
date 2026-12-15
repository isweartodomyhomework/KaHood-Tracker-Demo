<?php
  include("../database/connect.php");
  include("../admin/validation.php");
 // gets store ID from the respective user logged in
      
      $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
      $sql="SELECT * FROM kahoodtracker_cashier WHERE userName = '$userName'";   
      $result=mysqli_query($conn,$sql);
      $count = 0;
      if(mysqli_num_rows($result) > 0){
      while($row=mysqli_fetch_assoc($result)){

        $storeID =  $row['storeID'];
        
      }}
      
 //$storeID = $_POST['storeID'];
        $food = $_POST['food'];
        $foodDesc = $_POST['foodDesc'];
        $price = $_POST['price'];

          //Save the Order in Databaase
          //Create SQL to save the data
          //$sql2 = "SET FOREIGN_KEY_CHECKS = 0";  // -- to disable them
          $sql2 = "INSERT INTO kahoodtracker_food (storeID, food, foodDesc, price) VALUES ('$storeID', '$food', '$foodDesc', '$price')";
          // ! gentle reminder that '' is very sensative, without it, you cant put varchar

          //echo $sql2; die();

          //Execute the Query
          $res2 = mysqli_query($conn, $sql2);

        //Check whether the query executed successfully or not
        if($res2 === true)
        {
            //Query Executed and Order Saved
            $_SESSION['order'] = " 
            <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
              <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
                  <i class='fa-solid fa-times'></i>
              </span> 
              <i class='fa-solid fa-check mr-2'></i> Food was added successfully.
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