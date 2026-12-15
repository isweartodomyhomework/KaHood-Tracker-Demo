<?php

include("../database/connect.php");

session_start();

if (isset($_POST['submit'])) {
  $userName = $_POST['userName'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "select * from kahoodtracker_cashier where userName ='$userName' AND password='$password'");

  $rows = mysqli_num_rows($query);

  if ($rows == 1) {
    $row = mysqli_fetch_array($query);

    // this is the 3 line of code that are missing to fix issue
    session_start();
    $_SESSION['loggedin'] = true;
    $_SESSION['userName'] = $userName;  //most colleague have this part wrong from the tutorial_1

    // there was a missing ; here lol

    //$_SESSION['login'] = "<div class='successText'>Login Successful.</div>";
    $_SESSION['user'] = $username; //TO check whether the user is logged in or not and logout will unset it

    header("location: dashboard.php? Login Successfully");
  } else {

    $_SESSION['login'] = "<div class='errorText text-center'>Username or Password did not match.</div>";
    header("location: login.php?Access Denied");
  }

  $mysqli_close($conn);
}
