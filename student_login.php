<?php
session_start();
include("config.php");

$error = "";

if(isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check student login
    $sql = "SELECT * FROM students WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1) {

        $student = mysqli_fetch_assoc($result);

        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['full_name'];
        $_SESSION['student_email'] = $student['email'];

        header("Location: student_dashboard.php");
        exit();

    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Student Login</title>

<style>

body{
    font-family:Arial;
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url("images/hostel1.jpg");
    background-size:cover;
}

.login-box{
    width:380px;
    margin:90px auto;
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
    padding:12px;
    background:#002147;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:red;
}

.error{
    color:red;
    text-align:center;
    font-weight:bold;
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

<div class="login-box">

<h2>Student Login</h2>

<?php if($error != "") { ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

<a href="signup.php">Create New Account</a>

<a href="index.html">← Back to Home</a>

</div>

</body>
</html>