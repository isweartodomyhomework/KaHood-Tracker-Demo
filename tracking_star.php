<?php
  include("database/connect.php");

  $id = $_GET['ref'];
  $giveStar = isset($_POST['star']) ? $_POST['star'] : 0;

  // ? gets store ID from the order table based on global id get from insert.php
  $sql="SELECT * FROM kahoodtracker_order WHERE id = '$id'";   
  $result = mysqli_query($conn,$sql);
  if(mysqli_num_rows($result) > 0){
  while($row=mysqli_fetch_assoc($result)){
    $storeID = $row['storeID']; // get store ID from the kahoodtracker_order table
  }}

  // ? insert given star to respective global order ID 
  $sql = "UPDATE kahoodtracker_order SET giveStar = '$giveStar' WHERE id='$id'";

  /* you stupid this is too complex asf
  // ? gets total of order for that store
  $sql3 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID";
  $result3 = $conn->query($sql3);    //Execute Query
  $totalOrder = mysqli_num_rows($result3);     //Count Rows

  // ATTEMPT TO GIBE TOTAL RATING FROM HERE
  $sql2 = "SELECT * FROM kahoodtracker_store WHERE storeID='$storeID'";
  $result2 = $conn->query($sql2);
  if ($result2->num_rows > 0) {
    while($row = $result2->fetch_assoc()) {
      $currentRate = $row['rating'];
    }
    }

  // ? calculate new star and current rating then round up
  $totalRating = round((($currentRate + $giveStar) / $totalOrder), 1) ;

  // ? puts he new rating into kahoodtracker_store db
  $sql4 = "SELECT * FROM kahoodtracker_store where storeID='$storeID'";
  $result4 = $conn->query($sql4);
  $res2 = mysqli_query($conn, $sql4);
  $sql4 = "UPDATE kahoodtracker_store SET rating = '$totalRating' WHERE storeID='$storeID'";

*/


  
  if (($conn->query($sql) == TRUE) && ($giveStar != 0)) {
    $_SESSION['tracking'] = "Successfully recorded your rating. Thank you!";
    header("location:tracking.php?ref=$id");
  } 
  else {
    $_SESSION['tracking'] = "Error: Zero star review will not be recorded.";
    $error = $conn->error;
    header("location:tracking.php?ref=$id");
  }
  $conn->close();
?>