<?php 

  include("../database/connect.php");
  include("../admin/validation.php");?>

  <?php // gets store ID from the respective user logged in
    
    $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    $count = 0;
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
      
      $storeID = $row['storeID']; 
    }}?>


<?php


//$sql = "ALTER tracker TABLE `kahoodtracker_food` ADD CONSTRAINT `kahoodtracker_food_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_food` (`storeID`)";
// https://stackoverflow.com/questions/1905470/cannot-delete-or-update-a-parent-row-a-foreign-key-constraint-fails

//$sql = "SET FOREIGN_KEY_CHECKS=0";  // -- to disable them

// ? this is due to kahoodtracker_food 's storeID was a parent to kahoodtracker_order's storeID
$sql = "DELETE FROM kahoodtracker_order WHERE storeID='$storeID'";
//$sql = "SET FOREIGN_KEY_CHECKS=1";  // -- to re-enable them

if ($conn->query($sql) == TRUE)
{
    //Query Executed and Order Saved
    $_SESSION['order'] = " 
    <div class='idFound'>
      <span class='closebtn'  onclick=\"javascript: this.parentElement.style.display='none';\">&times;</span> 
      <i class='fa-solid fa-trash'></i>   Your order table was successfully cleared.
    </div>";
    header('location:profile.php?Success!');
}
else
{
    //Failed to Save Order
    $_SESSION['order'] = " 
    <div class='idNotFound'>
      <span class='closebtn'  onclick=\"javascript: this.parentElement.style.display='none';\">&times;</span> 
      <strong>Error :</strong> Someting went wrong...
    </div>";
    header('location:profile.php?Error');

}

$conn->close();
?>