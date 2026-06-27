<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hostel_management";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";
?>