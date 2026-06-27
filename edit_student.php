<?php
include("config.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {

$status = $_POST['status'];

mysqli_query($conn,"UPDATE students SET status='$status' WHERE id=$id");

header("Location: admin_dashboard.php");
}
?>

<form method="POST">
<h2>Update Status</h2>

<select name="status">
<option>Pending</option>
<option>Approved</option>
<option>Rejected</option>
</select>

<button name="update">Update</button>
</form>