<?php
  include("../database/connect.php");
  include("../admin/validation.php");

  $id = $_GET['ref'];

  //$sql = "ALTER tracker TABLE `kahoodtracker_food` ADD CONSTRAINT `kahoodtracker_food_ibfk_1` FOREIGN KEY (`storeID`) REFERENCES `kahoodtracker_food` (`storeID`)";
  // https://stackoverflow.com/questions/1905470/cannot-delete-or-update-a-parent-row-a-foreign-key-constraint-fails

  //$sql = "SET FOREIGN_KEY_CHECKS=0";  // -- to disable them

  // ? this is due to kahoodtracker_food 's storeID was a parent to kahoodtracker_order's storeID
  $sql = "DELETE FROM kahoodtracker_food WHERE id='$id'";
  //$sql = "SET FOREIGN_KEY_CHECKS=1";  // -- to re-enable them

  if ($conn->query($sql) === TRUE)
  {
      //Query Executed and Order Saved
      $_SESSION['order'] = " 
      <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4' role='alert'>
        <span class='absolute top-0 bottom-0 right-0 px-4 py-3' onclick=\"javascript: this.parentElement.style.display='none';\">
            <i class='fa-solid fa-times'></i>
        </span> 
        <i class='fa-solid fa-trash mr-2'></i> The Food was successfully deleted from the database.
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
        <strong>Error :</strong> Something went wrong...
      </div>";
      header('location:profile_menu.php?Error');

  }

  $conn->close();
?>