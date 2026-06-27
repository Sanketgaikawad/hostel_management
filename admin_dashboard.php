<?php
session_start();
include("config.php");

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// stats
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM students"));
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM students WHERE status='Pending'"));
$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM students WHERE status='Approved'"));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>

body{margin:0;font-family:Arial;background:#f4f4f4;}

.header{
    background:#002147;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.header a{
    color:white;
    background:red;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

.container{width:90%;margin:auto;margin-top:20px;}

.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 5px 10px rgba(0,0,0,.2);
}

.card h2{color:#002147;}

table{
    width:100%;
    background:white;
    margin-top:20px;
    border-collapse:collapse;
}

th{
    background:#002147;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

a.btn{
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:4px;
}

.edit{background:green;}
.delete{background:red;}

</style>

</head>

<body>

<div class="header">
<h2>Admin Dashboard</h2>
<a href="logout.php">Logout</a>
</div>

<div class="container">

<div class="cards">

<div class="card">
<h2><?php echo $total['c']; ?></h2>
<p>Total Students</p>
</div>

<div class="card">
<h2><?php echo $pending['c']; ?></h2>
<p>Pending</p>
</div>

<div class="card">
<h2><?php echo $approved['c']; ?></h2>
<p>Approved</p>
</div>

</div>

<h2>Students List</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)) {
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<a class="btn edit" href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn delete" href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>