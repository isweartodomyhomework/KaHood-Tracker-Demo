<?php
  include("core/connect.php");

  // !! NOT BEING USED YET
  
  if(isset($_POST['submit'])) {
    $storeName = $_POST['storeName'];
    $orderID = $_POST['orderID'];

    // temporarily
    $query = mysqli_query($conn, "select * from kahoodtracker_store where storeName ='$storeName' AND orderID='$orderID'");

    $rows = mysqli_num_rows($query);

    if ($rows == 1){
      $row=mysqli_fetch_array($query); 

      // this is the 3 line of code that are missing to fix issue
        //session_start();
        //$_SESSION['loggedin'] = true;
       // $_SESSION['userName'] = $userName;  //most colleague have this part wrong from the tutorial_1
        
      // there was a missing ; here lol
      header("location: tracking.php? Order Fetched!");
    }
    else{
      header ("location: ../insert.php?Order Failed to Fetch");
    }

    $mysqli_close($conn);
  }
?>