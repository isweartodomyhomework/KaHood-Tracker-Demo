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
  $sql2 = "SELECT * FROM kahoodtracker_order WHERE storeID = '$storeID' AND orderID LIKE '%".$_POST['food']."%'";

  $result2 = mysqli_query($conn, $sql2);
  if(mysqli_num_rows($result2) > 0){
  while ($row=mysqli_fetch_assoc($result2)) {
    $id = $row['id'];
    echo " <tr>

              <td>".$row['orderID']."</td>
              <td>".$row['food']."</td>
              <td>".$row['qty']."</td>
              <td>".$row['total']."</td>
              <td>".$row['status']."</td>
              <td>
              <a href='order_update?ref=".$row["id"]."' data-id='".$id." 'class='buttonAct'>📝Update</a>
              </td>

            </tr>";
  }
  }
  else{
  echo "<tr><td>0 result's found</td></tr>";
  }

?> 

  <?php
  }?> 