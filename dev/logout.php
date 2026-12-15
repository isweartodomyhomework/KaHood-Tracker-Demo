<?php
  session_start();  //calls from session_check.php
  session_destroy();
  header("location: ../admin/login.php? bye bye!");
?>