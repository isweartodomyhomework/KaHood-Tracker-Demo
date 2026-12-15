<?php

include("../database/connect.php");

  session_start();
  
  if(isset($_POST['submit'])) {
    $admin = $_POST['admin'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "select * from kahoodtracker_admin where admin ='$admin' AND password='$password'");

    $rows = mysqli_num_rows($query);

    if ($rows == 1){
      $row=mysqli_fetch_array($query); 

      // Session already started at top
      $_SESSION['loggedin'] = true;
      $_SESSION['admin'] = $admin; 
      
      $_SESSION['toast_msg'] = "Login Successful!";
      $_SESSION['toast_type'] = "success";

      header("location: dashboard.php");
    }
    else{
      
      $_SESSION['toast_msg'] = "Username or Password did not match.";
      $_SESSION['toast_type'] = "error";
      header ("location: login.php");

    }

    $mysqli_close($conn);
  }
?>