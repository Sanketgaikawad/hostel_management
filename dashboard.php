<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("config.php");

// Total Students
$student = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$studentData = mysqli_fetch_assoc($student);

// Total Rooms
$room = mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms");
$roomData = mysqli_fetch_assoc($room);

// Pending Applications
$pending = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE status='Pending'");
$pendingData = mysqli_fetch_assoc($pending);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f4f4;
}

.header{
    background:#002147;
    color:white;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:white;
    text-decoration:none;
    background:red;
    padding:10px 20px;
    border-radius:5px;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.card{
    background:white;
    padding:30px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 5px 10px rgba(0,0,0,.2);
}

.card h2{
    color:#002147;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:30px;
}

table th{
    background:#002147;
    color:white;
    padding:12px;
}

table td{
    padding:10px;
    border:1px solid #ddd;
}

</style>

</head>

<body>

<div class="header">

<h2>Welcome <?php echo $_SESSION['admin']; ?></h2>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<div class="cards">

<div class="card">

<h2><?php echo $studentData['total']; ?></h2>

<p>Total Students</p>

</div>

<div class="card">

<h2><?php echo $roomData['total']; ?></h2>

<p>Total Rooms</p>

</div>

<div class="card">

<h2><?php echo $pendingData['total']; ?></h2>

<p>Pending Applications</p>

</div>

</div>

<h2 style="margin-top:40px;">Student List</h2>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Mobile</th>

<th>Email</th>

<th>Status</th>

</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>
</html>