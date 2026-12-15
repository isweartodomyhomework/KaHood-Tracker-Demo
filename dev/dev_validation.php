<?php 


if(!isset($_SESSION["admin"])) {

    echo"<script>alert('Please login to access or your session has timed out.'); window.location='login.php'</script>";
    exit();

}

?>