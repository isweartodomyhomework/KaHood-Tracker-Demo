
<!-- THIS IS THE CODE TO DETERMINE THE STORE FROM RESPECTIVE LOGIN -->


<!-- fetch currently logged in user -->

<?php // gets store ID from the respective user logged in
    
    $userName =  $_SESSION['userName']; // get store ID from the kahoodtracker_cashier table
    $sql="SELECT storeID FROM kahoodtracker_cashier WHERE userName = '$userName'";   
    $result=mysqli_query($conn,$sql);
    //$count = 0;
    if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){

      $storeID =  $row['storeID']; // get store ID from the kahoodtracker_cashier table
      
    }}?>

  <!--#️⃣ Store ID : <?php //echo $row['storeID']; ?> <br>-->



    <!-- Fetch Store Name-->
    <?php // ? gets store name from store ID stated username
        $sql="SELECT * FROM kahoodtracker_store WHERE storeID = '$storeID'";   // edit here once you have the table ready
        $result=mysqli_query($conn,$sql);
        //$count = 0;
        if(mysqli_num_rows($result) > 0){
        while($row=mysqli_fetch_assoc($result)){
      
          $storeName =  $row['storeName'];

        }}?> 

        <!--🔖 Store Name : <?php // echo $row["storeName"];?>-->



    <!-- ONLY TO FETCH NAME OF STORE -->

<?php   // * this code has been optimized, is best to put these up top
?> 