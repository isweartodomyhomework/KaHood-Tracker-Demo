<?php 


if(!isset($_SESSION["userName"])) {

    echo"<script>alert('Please login to access'); window.location='../admin/login.php'</script>";
    exit();

}

?>