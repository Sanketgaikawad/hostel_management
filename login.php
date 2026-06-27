<?php
session_start();

if(isset($_SESSION['admin']))
{
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | SVPM'S Hostel Management System</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url("images/hostel1.jpg");
    background-size:cover;
    background-position:center;
}

.login-container{

width:400px;

margin:100px auto;

background:white;

padding:35px;

border-radius:10px;

box-shadow:0 10px 25px rgba(0,0,0,.4);

}

.login-container h2{

text-align:center;

color:#002147;

margin-bottom:25px;

}

.login-container input{

width:100%;

padding:12px;

margin:12px 0;

border:1px solid #ccc;

border-radius:5px;

font-size:16px;

}

.login-container button{

width:100%;

padding:12px;

background:#002147;

color:white;

font-size:18px;

border:none;

border-radius:5px;

cursor:pointer;

}

.login-container button:hover{

background:red;

}

.back{

text-align:center;

margin-top:20px;

}

.back a{

text-decoration:none;

color:#002147;

font-weight:bold;

}

.error{

color:red;

text-align:center;

margin-bottom:15px;

font-weight:bold;

}

</style>

</head>

<body>

<div class="login-container">

<h2>Admin Login</h2>

<?php

if(isset($_GET['error']))
{
echo "<div class='error'>Invalid Email or Password</div>";
}

?>

<form action="check_login.php" method="POST">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit">

Login

</button>

</form>

<div class="back">

<a href="index.html">

← Back to Home

</a>

</div>

</div>

</body>

</html>