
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
    //$count = 0;
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
  
    $storeID = $row['storeID']; 

}}?>
</head>

<body>
<div class="row"> <!--container-->
  <?php include 'admin_core/admin_navbar.php'; ?>

  <?php include 'admin_core/admin_header.php'; ?>
  
  

  <div class="card">
    <h1>Administrator Dashboard </h1>
    <div class="row">

      <div class="col-md-4 cardbox2">
        <?php // ? get total order
          $sql3 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID";
          $result3 = $conn->query($sql3);    //Execute Query
          $totalOrder = mysqli_num_rows($result3);     //Count Rows
        ?>
        <h1><?php echo $totalOrder; ?></h1>
        Total Orders 
      </div>

      <div class="col-md-1"></div>

      <div class="col-md-4 cardbox2">
      <?php 
          //Sql Query 
          $sql2 = "SELECT * FROM kahoodtracker_food WHERE storeID = '$storeID'";
          //Execute Query
          $res2 = mysqli_query($conn, $sql2);
          //Count Rows
          $count2 = mysqli_num_rows($res2);
          
      ?>

      <h1><?php echo $count2; ?></h1>
      Food Catalogue
  </div>

  <br><p></p><br>

  <div class="col-md-4 cardbox2">
    <?php // ? get total order but given star is NOT 0  
      $sql0 = "SELECT * FROM kahoodtracker_order WHERE storeID = $storeID AND NOT giveStar = '0'";
      $result0 = $conn->query($sql0);    //Execute Query
      $totalOrder = mysqli_num_rows($result0);     //Count Rows
    ?>

    <?php   // ? get total stars
      $sql1 = "SELECT SUM(giveStar) AS total_stars FROM kahoodtracker_order WHERE storeID = '$storeID'";
      //Execute Query
      $res1 = mysqli_query($conn, $sql1);
      //Count Rows
      if(mysqli_num_rows($res1) > 0){
        while($row=mysqli_fetch_assoc($res1)){
          $total_star = $row['total_stars'];
          
          if ($total_star != ""){
            $avgStar = round(($total_star / $totalOrder), 1);
          }else{
            $avgStar = "No Ratings Yet";
          }
        }}
    ?>

    <h1><?php echo $avgStar; ?> / 5 star </h1>
    Average User Rating from <b><?php echo $totalOrder; ?> reviews</b>.
  </div> 
  
  <!--
  <br><p></p><br> -->
  <div class="col-md-1"></div>

  <div class="col-4 cardbox2">
      
      <?php 
          //Creat SQL Query to Get Total Revenue Generated
          //Aggregate Function in SQL
          $sql4 = "SELECT SUM(total) AS Total FROM kahoodtracker_order WHERE storeID = '$storeID'";
          // ! for some reason status='Done' AND storeID = '$storeID' cannot work
          //Execute the Query
          $res4 = mysqli_query($conn, $sql4);

          //Get the VAlue
          $row4 = mysqli_fetch_assoc($res4);
          
          //GEt the Total REvenue
          $total_revenue = $row4['Total'];
    
      ?>

      <h1>RM<?php echo $total_revenue; ?></h1>
      Revenue Generated
  </div>

  </div>
</div>


  <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>