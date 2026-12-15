<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'admin_core/admin_head.php'; 
  include("../database/connect.php");
  include("../admin/validation.php");?>

</head>

<body>
  <div class=""> <!--MANDATORY!-->
  <?php include 'admin_core/admin_header.php'; ?>

  <div class="topnav"> <!--MANDATORY! -->
    <?php include 'admin_core/admin_navbar.php'; ?>
  </div>
  
  <div class="card"> <!--MANDATORY! for checking the cashier is logged in from which account -->
    <?php include 'admin_core/admin_log.php'; ?>
  </div>

  <!--start edit website-->
  <div class="card">
    important stuff but can be removed
  </div>


  <div class="card">
      edit here

  
  </div>

  <!--end edit website-->
</div>
  <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>