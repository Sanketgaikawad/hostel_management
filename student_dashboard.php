<?php
session_start();
include("config.php");

// Login check
if(!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Student data fetch
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Student Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f4f4;
}

/* HEADER */
.header{
    background:#002147;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:white;
    text-decoration:none;
    background:red;
    padding:8px 15px;
    border-radius:5px;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 10px rgba(0,0,0,.2);
    margin-bottom:20px;
}

.card h2{
    color:#002147;
}

/* INFO */
.info p{
    font-size:17px;
    margin:8px 0;
}

/* STATUS BOX */
.status{
    padding:10px;
    background:#e7f3ff;
    border-left:5px solid #002147;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="header">

<h2>Welcome, <?php echo $student['full_name']; ?> 👋</h2>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<!-- PERSONAL INFO -->
<div class="card">

<h2>Student Information</h2>

<div class="info">

<p><b>Name:</b> <?php echo $student['full_name']; ?></p>

<p><b>Email:</b> <?php echo $student['email']; ?></p>

<p><b>Mobile:</b> <?php echo $student['mobile']; ?></p>

<p><b>Status:</b> <?php echo $student['status']; ?></p>

</div>

</div>

<!-- APPLICATION STATUS -->
<div class="card">

<h2>Application Status</h2>

<div class="status">

<?php
if($student['status'] == "Approved") {
    echo "🎉 Congratulations! Your hostel seat is approved.";
}
elseif($student['status'] == "Rejected") {
    echo "❌ Sorry, your application was rejected.";
}
else {
    echo "⏳ Your application is still pending. Please wait for approval.";
}
?>

</div>

</div>

<!-- ROOM INFO (future use) -->
<div class="card">

<h2>Room Details</h2>

<p>
Room will be assigned by admin after approval.
</p>

</div>

</div>

</body>
</html>