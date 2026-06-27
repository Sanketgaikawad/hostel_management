<?php
include("config.php");

$message = "";

if(isset($_POST['register'])) {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password match check
    if($password != $confirm_password) {
        $message = "❌ Passwords do not match!";
    }
    else {

        // Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");

        if(mysqli_num_rows($check) > 0) {
            $message = "❌ Email already registered!";
        }
        else {

            // Insert into database
            $sql = "INSERT INTO students (full_name, email, mobile, password)
                    VALUES ('$full_name', '$email', '$mobile', '$password')";

            if(mysqli_query($conn, $sql)) {
                $message = "✅ Registration Successful! You can now login.";
            } else {
                $message = "❌ Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Signup</title>

<style>

body{
    font-family:Arial;
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url("images/hostel1.jpg");
    background-size:cover;
}

.form-box{
    width:400px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

h2{
    text-align:center;
    color:#002147;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:#002147;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:red;
}

.msg{
    text-align:center;
    font-weight:bold;
    margin-bottom:10px;
}

a{
    display:block;
    text-align:center;
    margin-top:10px;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="form-box">

<h2>Student Registration</h2>

<div class="msg"><?php echo $message; ?></div>

<form method="POST">

<input type="text" name="full_name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit" name="register">Register</button>

</form>

<a href="student_login.php">Already have account? Login</a>

</div>

</body>
</html>