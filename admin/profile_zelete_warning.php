<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'admin_core/admin_head.php'; 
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

      $sql = "SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";
      $result = $conn->query($sql);
      
      if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
      $storeID = $row['storeID'];
      $storeName = $row['storeName'];
      }
      } else {
      } ?>

</head>

<body>
<div class=""> <!--container-->
  <?php include 'admin_core/admin_navbar.php'; ?>

  <?php include 'admin_core/admin_header.php'; ?>
</div>
  <!--start edit website-->  

<form class = "page" action="profile_zelete_table.php" method="POST">
<div class="row">

    <div class="card">
      <h2><b> Warning : Do you wish to proceed the following action? </b></h2><br>

      <h1><b> Clear Order Table for <?php echo $storeName ; ?></b></h1><br>
      <div class="col-md-1">
        <input class="button_blue" style="width:100%" type="button" name="cancel" value="Cancel"
        onclick="window.location='profile.php'" >
      </div> <br>
      <div class="col-md-2">
      <!-- <input class="buttonAdd" type="submit" value="Yes" name="submit" id="id"><br> -->
      <?php echo ""."<a onClick=\"javascript: return confirm('Are you sure? This action cannot be undone!');\"  href='profile_zelete_table.php' class='buttonAdd' style='background-color:red;text-decoration: none;'>Yes, I am sure</a>"."<br>"; ?>
      </div><br>
    </div>

</div>
</form>

  <!--end edit website-->
</div>
  <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>