<?php
include("../admin/validation.php");
include("../database/connect.php");

// Create connection
//$conn = mysqli_connect("localhost", "root", "", "tracker");

$userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
$sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
$result=mysqli_query($conn,$sql);
//$count = 0;

while($row=mysqli_fetch_assoc($result)){

  $storeID =  $row['storeID'];
  $sql2 = "SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID' AND food LIKE '%".$_POST['food']."%'";

  $result2 = mysqli_query($conn, $sql2);
  if(mysqli_num_rows($result2) > 0){
  while ($row=mysqli_fetch_assoc($result2)) {
    $id = $row['id'];
    echo " <tr>
              <td>".$id."</td>
              <td>".$row['food']."</td>
              <td>".$row['foodDesc']."</td>
              <td>".$row['price']."</td>
              <td>
              <a href='order_checkout.php?ref=".$id."' data-id='".$id." 'class='buttonAct'>➡ Select</a>
              </td>

              <td>".$row['storeID']."</td> 
            </tr>";
  }
  }
  else{
  echo "<tr><td>0 result's found</td></tr>";
  }

?> 

  <?php
  }?> 