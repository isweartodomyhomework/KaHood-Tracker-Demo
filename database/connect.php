<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "kahoodtracker";

// Creating connection
$conn = new mysqli($servername, $username, $password, $database);

// Checking connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

//echo "Connected";

?>