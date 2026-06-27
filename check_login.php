<?php
session_start();

include("config.php");

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check admin credentials
    $sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];

        header("Location: dashboard.php");
        exit();

    } else {

        header("Location: login.php?error=1");
        exit();

    }

} else {

    header("Location: login.php");
    exit();

}
?>